<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\AuditLog;
use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Models\MaterialModel;
use App\Models\MaterialRequestModel;
use App\Models\ProjectModel;
use App\Services\InventoryService;
use App\Services\NotificationService;

class MaterialRequestController extends Controller
{
    private MaterialRequestModel $requests;
    private ProjectModel $projects;
    private MaterialModel $materials;

    public function __construct()
    {
        $this->requests = new MaterialRequestModel();
        $this->projects = new ProjectModel();
        $this->materials = new MaterialModel();
    }

    public function index(): void
    {
        $this->requireAnyPermission(['material-requests.create', 'material-requests.approve', 'material-requests.issue']);

        $status = $_GET['status'] ?? '';
        $projectId = (int) ($_GET['project_id'] ?? 0);

        if ($status) {
            $items = $this->requests->getByStatus($status);
        } elseif ($projectId) {
            $items = $this->requests->getByProject($projectId);
        } else {
            $page = max(1, (int) ($_GET['page'] ?? 1));
            $pagination = $this->requests->paginate($page, 15, '1=1', [], 'request_date DESC');
            $items = $pagination['items'];
        }

        $this->view('material-requests/index', [
            'requests' => $items,
            'pagination' => $pagination ?? null,
            'status' => $status,
            'projectId' => $projectId,
            'projects' => $this->projects->getActive(),
        ]);
    }

    public function create(): void
    {
        $this->requirePermission('material-requests.create');

        $this->view('material-requests/create', [
            'projects' => $this->projects->getActive(),
            'materials' => $this->materials->getWithInventory(),
        ]);
    }

    public function show(int $id): void
    {
        $this->requireAnyPermission(['material-requests.create', 'material-requests.approve', 'material-requests.issue']);

        $request = $this->requests->getWithDetails($id);
        if (!$request) {
            flash('error', 'Request not found.');
            $this->redirect('material-requests');
        }

        $logs = Database::fetchAll(
            'SELECT l.*, u.name as performer_name
             FROM material_request_logs l
             LEFT JOIN users u ON l.performed_by = u.id
             WHERE l.request_id = ?
             ORDER BY l.created_at ASC',
            [$id]
        );

        $this->view('material-requests/show', [
            'request' => $request,
            'logs' => $logs,
        ]);
    }

    public function store(): void
    {
        $this->requirePermission('material-requests.create');
        $this->validateCsrf();

        $data = [
            'project_id' => (int) ($_POST['project_id'] ?? 0),
            'material_id' => (int) ($_POST['material_id'] ?? 0),
            'requested_by' => Auth::id(),
            'quantity' => (float) ($_POST['quantity'] ?? 0),
            'purpose' => trim($_POST['purpose'] ?? ''),
            'request_date' => $_POST['request_date'] ?? date('Y-m-d'),
            'status' => 'pending',
        ];

        $errors = $this->validate(
            ['purpose' => $data['purpose'], 'quantity' => (string) $data['quantity']],
            ['purpose' => 'required', 'quantity' => 'required|numeric']
        );

        if ($data['project_id'] <= 0 || $data['material_id'] <= 0 || $data['quantity'] <= 0) {
            $errors['general'] = 'Project, material, and quantity are required.';
        }

        if ($errors) {
            $this->setOld($data);
            flash('errors', $errors);
            $this->redirect('material-requests/create');
        }

        $id = $this->requests->create($data);

        Database::insert('material_request_logs', [
            'request_id' => $id,
            'action' => 'created',
            'performed_by' => Auth::id(),
            'notes' => 'Request submitted',
        ]);

        AuditLog::log(Auth::id(), 'create', 'Created material request', 'material_requests', $id, null, $data);
        NotificationService::notifyAll('general', 'New Material Request', 'A new material request requires approval.', base_url('material-requests'));

        flash('success', 'Material request submitted successfully.');
        $this->redirect('material-requests');
    }

    public function approve(int $id): void
    {
        $this->requirePermission('material-requests.approve');
        $this->validateCsrf();

        $request = $this->requests->find($id);
        if (!$request || $request['status'] !== 'pending') {
            flash('error', 'Request not found or cannot be approved.');
            $this->redirect('material-requests');
        }

        $this->requests->update($id, [
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => date('Y-m-d H:i:s'),
        ]);

        Database::insert('material_request_logs', [
            'request_id' => $id,
            'action' => 'approved',
            'performed_by' => Auth::id(),
            'notes' => trim($_POST['notes'] ?? 'Approved'),
        ]);

        AuditLog::log(Auth::id(), 'approve', 'Approved material request', 'material_requests', $id);

        flash('success', 'Material request approved.');
        $this->redirect('material-requests');
    }

    public function reject(int $id): void
    {
        $this->requirePermission('material-requests.approve');
        $this->validateCsrf();

        $request = $this->requests->find($id);
        if (!$request || $request['status'] !== 'pending') {
            flash('error', 'Request not found or cannot be rejected.');
            $this->redirect('material-requests');
        }

        $reason = trim($_POST['rejection_reason'] ?? '');
        if ($reason === '') {
            flash('error', 'Rejection reason is required.');
            $this->redirect('material-requests');
        }

        $this->requests->update($id, [
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'approved_at' => date('Y-m-d H:i:s'),
            'rejection_reason' => $reason,
        ]);

        Database::insert('material_request_logs', [
            'request_id' => $id,
            'action' => 'rejected',
            'performed_by' => Auth::id(),
            'notes' => $reason,
        ]);

        AuditLog::log(Auth::id(), 'reject', 'Rejected material request', 'material_requests', $id, null, ['reason' => $reason]);

        flash('success', 'Material request rejected.');
        $this->redirect('material-requests');
    }

    public function issue(int $id): void
    {
        $this->requirePermission('material-requests.issue');
        $this->validateCsrf();

        $request = $this->requests->getWithDetails($id);
        if (!$request || $request['status'] !== 'approved') {
            flash('error', 'Request not found or not approved for issuance.');
            $this->redirect('material-requests');
        }

        if (!InventoryService::issueMaterial((int) $request['material_id'], (float) $request['quantity'], $id, (int) Auth::id())) {
            flash('error', 'Insufficient stock to issue this request.');
            $this->redirect('material-requests');
        }

        $this->requests->update($id, [
            'status' => 'issued',
            'issued_by' => Auth::id(),
            'issued_at' => date('Y-m-d H:i:s'),
        ]);

        Database::insert('material_request_logs', [
            'request_id' => $id,
            'action' => 'issued',
            'performed_by' => Auth::id(),
            'notes' => 'Materials issued from inventory',
        ]);

        AuditLog::log(Auth::id(), 'issue', 'Issued materials for request', 'material_requests', $id);

        flash('success', 'Materials issued successfully.');
        $this->redirect('material-requests');
    }
}
