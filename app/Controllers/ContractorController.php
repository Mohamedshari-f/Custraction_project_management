<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\AuditLog;
use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Models\ContractorModel;
use App\Models\ProjectModel;

class ContractorController extends Controller
{
    private ContractorModel $contractors;
    private ProjectModel $projects;

    private array $contractTypes = ['electrical', 'plumbing', 'painting', 'hvac', 'finishing'];
    private array $statuses = ['active', 'completed', 'terminated'];

    public function __construct()
    {
        $this->contractors = new ContractorModel();
        $this->projects = new ProjectModel();
    }

    public function index(): void
    {
        $this->requirePermission('contractors.view');

        $status = $_GET['status'] ?? '';
        $projectId = (int) ($_GET['project_id'] ?? 0);

        if ($projectId) {
            $items = $this->contractors->getByProject($projectId);
        } elseif ($status === 'active') {
            $items = $this->contractors->getActive();
        } else {
            $page = max(1, (int) ($_GET['page'] ?? 1));
            $where = $status ? 'status = ?' : '1=1';
            $params = $status ? [$status] : [];
            $pagination = $this->contractors->paginate($page, 15, $where, $params, 'contractor_name ASC');
            $items = $pagination['items'];
        }

        $this->view('contractors/index', [
            'contractors' => $items,
            'pagination' => $pagination ?? null,
            'status' => $status,
            'projectId' => $projectId,
            'projects' => $this->projects->getActive(),
        ]);
    }

    public function create(): void
    {
        $this->requirePermission('contractors.manage');

        $this->view('contractors/create', [
            'projects' => $this->projects->getActive(),
            'contractTypes' => $this->contractTypes,
        ]);
    }

    public function store(): void
    {
        $this->requirePermission('contractors.manage');
        $this->validateCsrf();

        $data = $this->extractContractorData();
        $errors = $this->validateContractor($data);

        if ($errors) {
            $this->setOld($data);
            flash('errors', $errors);
            $this->redirect('contractors/create');
        }

        $id = $this->contractors->create($data);
        AuditLog::log(Auth::id(), 'create', "Created contractor: {$data['contractor_name']}", 'contractors', $id, null, $data);

        flash('success', 'Contractor created successfully.');
        $this->redirect('contractors');
    }

    public function show(int $id): void
    {
        $this->requirePermission('contractors.view');

        $contractor = $this->contractors->getWithPayments($id);
        if (!$contractor) {
            flash('error', 'Contractor not found.');
            $this->redirect('contractors');
        }

        $project = $contractor['project_id']
            ? $this->projects->find((int) $contractor['project_id'])
            : null;

        $this->view('contractors/show', [
            'contractor' => $contractor,
            'project' => $project,
        ]);
    }

    public function edit(int $id): void
    {
        $this->requirePermission('contractors.manage');

        $contractor = $this->contractors->find($id);
        if (!$contractor) {
            flash('error', 'Contractor not found.');
            $this->redirect('contractors');
        }

        $this->view('contractors/edit', [
            'contractor' => $contractor,
            'projects' => $this->projects->getActive(),
            'contractTypes' => $this->contractTypes,
            'statuses' => $this->statuses,
        ]);
    }

    public function update(int $id): void
    {
        $this->requirePermission('contractors.manage');
        $this->validateCsrf();

        $contractor = $this->contractors->find($id);
        if (!$contractor) {
            flash('error', 'Contractor not found.');
            $this->redirect('contractors');
        }

        $data = $this->extractContractorData();
        $errors = $this->validateContractor($data);

        if ($errors) {
            $this->setOld($data);
            flash('errors', $errors);
            $this->redirect("contractors/{$id}/edit");
        }

        $this->contractors->update($id, $data);
        AuditLog::log(Auth::id(), 'update', "Updated contractor: {$data['contractor_name']}", 'contractors', $id, $contractor, $data);

        flash('success', 'Contractor updated successfully.');
        $this->redirect("contractors/{$id}");
    }

    public function delete(int $id): void
    {
        $this->requirePermission('contractors.manage');
        $this->validateCsrf();

        $contractor = $this->contractors->find($id);
        if (!$contractor) {
            flash('error', 'Contractor not found.');
            $this->redirect('contractors');
        }

        $this->contractors->delete($id);
        AuditLog::log(Auth::id(), 'delete', "Deleted contractor: {$contractor['contractor_name']}", 'contractors', $id, $contractor);

        flash('success', 'Contractor deleted successfully.');
        $this->redirect('contractors');
    }

    public function payments(int $id): void
    {
        $this->requirePermission('contractors.manage');
        $this->validateCsrf();

        $contractor = $this->contractors->find($id);
        if (!$contractor) {
            flash('error', 'Contractor not found.');
            $this->redirect('contractors');
        }

        $amount = (float) ($_POST['amount'] ?? 0);
        if ($amount <= 0) {
            flash('error', 'Invalid payment amount.');
            $this->redirect("contractors/{$id}");
        }

        Database::insert('contractor_payments', [
            'contractor_id' => $id,
            'amount' => $amount,
            'payment_date' => $_POST['payment_date'] ?? date('Y-m-d'),
            'payment_method' => trim($_POST['payment_method'] ?? ''),
            'reference_no' => trim($_POST['reference_no'] ?? ''),
            'notes' => trim($_POST['notes'] ?? ''),
            'recorded_by' => Auth::id(),
        ]);

        Database::query(
            'UPDATE contractors SET paid_amount = paid_amount + ? WHERE id = ?',
            [$amount, $id]
        );

        AuditLog::log(Auth::id(), 'payment', "Recorded payment: " . format_currency($amount), 'contractors', $id);

        flash('success', 'Payment recorded successfully.');
        $this->redirect("contractors/{$id}");
    }

    public function progress(int $id): void
    {
        $this->requirePermission('contractors.manage');
        $this->validateCsrf();

        $contractor = $this->contractors->find($id);
        if (!$contractor) {
            flash('error', 'Contractor not found.');
            $this->redirect('contractors');
        }

        $progress = min(100, max(0, (float) ($_POST['progress'] ?? 0)));
        $status = $_POST['status'] ?? $contractor['status'];

        $this->contractors->update($id, [
            'progress' => $progress,
            'status' => $status,
        ]);

        AuditLog::log(Auth::id(), 'update', "Updated contractor progress to {$progress}%", 'contractors', $id);

        flash('success', 'Contractor progress updated.');
        $this->redirect("contractors/{$id}");
    }

    private function extractContractorData(): array
    {
        return [
            'contractor_name' => trim($_POST['contractor_name'] ?? ''),
            'contact_person' => trim($_POST['contact_person'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'project_id' => !empty($_POST['project_id']) ? (int) $_POST['project_id'] : null,
            'contract_type' => $_POST['contract_type'] ?? '',
            'contract_amount' => (float) ($_POST['contract_amount'] ?? 0),
            'start_date' => $_POST['start_date'] ?? '',
            'end_date' => $_POST['end_date'] ?? '',
            'progress' => (float) ($_POST['progress'] ?? 0),
            'status' => $_POST['status'] ?? 'active',
            'notes' => trim($_POST['notes'] ?? ''),
        ];
    }

    private function validateContractor(array $data): array
    {
        $errors = $this->validate(
            [
                'contractor_name' => $data['contractor_name'],
                'contract_type' => $data['contract_type'],
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
            ],
            [
                'contractor_name' => 'required',
                'contract_type' => 'required',
                'start_date' => 'required',
                'end_date' => 'required',
            ]
        );

        if (!in_array($data['contract_type'], $this->contractTypes, true)) {
            $errors['contract_type'] = 'Invalid contract type.';
        }

        if ($data['contract_amount'] <= 0) {
            $errors['contract_amount'] = 'Contract amount must be greater than zero.';
        }

        return $errors;
    }
}
