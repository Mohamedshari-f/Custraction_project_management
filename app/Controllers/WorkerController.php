<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\AuditLog;
use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Models\ProjectModel;
use App\Models\WorkerModel;

class WorkerController extends Controller
{
    private WorkerModel $workers;
    private ProjectModel $projects;

    private array $positions = ['engineer', 'mason', 'carpenter', 'electrician', 'plumber', 'painter', 'supervisor'];

    public function __construct()
    {
        $this->workers = new WorkerModel();
        $this->projects = new ProjectModel();
    }

    public function index(): void
    {
        $this->requirePermission('workers.view');

        $search = trim($_GET['search'] ?? '');
        $projectId = (int) ($_GET['project_id'] ?? 0);

        if ($search) {
            $items = $this->workers->search($search);
        } elseif ($projectId) {
            $items = $this->workers->getByProject($projectId);
        } else {
            $page = max(1, (int) ($_GET['page'] ?? 1));
            $pagination = $this->workers->paginate($page, 15, 'is_active = 1', [], 'full_name ASC');
            $items = $pagination['items'];
        }

        $this->view('workers/index', [
            'workers' => $items,
            'pagination' => $pagination ?? null,
            'search' => $search,
            'projectId' => $projectId,
            'projects' => $this->projects->getActive(),
        ]);
    }

    public function create(): void
    {
        $this->requirePermission('workers.manage');

        $this->view('workers/create', [
            'projects' => $this->projects->getActive(),
            'positions' => $this->positions,
        ]);
    }

    public function store(): void
    {
        $this->requirePermission('workers.manage');
        $this->validateCsrf();

        $data = $this->extractWorkerData();
        $errors = $this->validateWorker($data);

        if ($errors) {
            $this->setOld($data);
            flash('errors', $errors);
            $this->redirect('workers/create');
        }

        $id = $this->workers->create($data);

        Database::insert('worker_history', [
            'worker_id' => $id,
            'event_type' => 'hired',
            'description' => 'Worker hired',
            'recorded_by' => Auth::id(),
        ]);

        AuditLog::log(Auth::id(), 'create', "Created worker: {$data['full_name']}", 'workers', $id, null, $data);

        flash('success', 'Worker created successfully.');
        $this->redirect('workers');
    }

    public function show(int $id): void
    {
        $this->requirePermission('workers.view');

        $worker = Database::fetch(
            'SELECT w.*, p.project_name FROM workers w
             LEFT JOIN projects p ON w.project_id = p.id WHERE w.id = ?',
            [$id]
        );

        if (!$worker) {
            flash('error', 'Worker not found.');
            $this->redirect('workers');
        }

        $history = Database::fetchAll(
            'SELECT wh.*, u.name AS recorded_by_name
             FROM worker_history wh
             LEFT JOIN users u ON wh.recorded_by = u.id
             WHERE wh.worker_id = ?
             ORDER BY wh.created_at DESC',
            [$id]
        );

        $attendance = Database::fetchAll(
            'SELECT * FROM attendance WHERE worker_id = ?
             ORDER BY attendance_date DESC LIMIT 30',
            [$id]
        );

        $this->view('workers/show', [
            'worker' => $worker,
            'history' => $history,
            'attendance' => $attendance,
        ]);
    }

    public function edit(int $id): void
    {
        $this->requirePermission('workers.manage');

        $worker = $this->workers->find($id);
        if (!$worker) {
            flash('error', 'Worker not found.');
            $this->redirect('workers');
        }

        $this->view('workers/edit', [
            'worker' => $worker,
            'projects' => $this->projects->getActive(),
            'positions' => $this->positions,
        ]);
    }

    public function update(int $id): void
    {
        $this->requirePermission('workers.manage');
        $this->validateCsrf();

        $worker = $this->workers->find($id);
        if (!$worker) {
            flash('error', 'Worker not found.');
            $this->redirect('workers');
        }

        $data = $this->extractWorkerData();
        $errors = $this->validateWorker($data, $id);

        if ($errors) {
            $this->setOld($data);
            flash('errors', $errors);
            $this->redirect("workers/{$id}/edit");
        }

        $this->workers->update($id, $data);

        if ((int) ($worker['project_id'] ?? 0) !== (int) ($data['project_id'] ?? 0)) {
            Database::insert('worker_history', [
                'worker_id' => $id,
                'event_type' => 'transfer',
                'description' => 'Project assignment changed',
                'recorded_by' => Auth::id(),
            ]);
        }

        AuditLog::log(Auth::id(), 'update', "Updated worker: {$data['full_name']}", 'workers', $id, $worker, $data);

        flash('success', 'Worker updated successfully.');
        $this->redirect("workers/{$id}");
    }

    public function delete(int $id): void
    {
        $this->requirePermission('workers.manage');
        $this->validateCsrf();

        $worker = $this->workers->find($id);
        if (!$worker) {
            flash('error', 'Worker not found.');
            $this->redirect('workers');
        }

        $this->workers->update($id, ['is_active' => 0]);

        Database::insert('worker_history', [
            'worker_id' => $id,
            'event_type' => 'deactivated',
            'description' => 'Worker deactivated',
            'recorded_by' => Auth::id(),
        ]);

        AuditLog::log(Auth::id(), 'delete', "Deactivated worker: {$worker['full_name']}", 'workers', $id, $worker);

        flash('success', 'Worker deactivated successfully.');
        $this->redirect('workers');
    }

    private function extractWorkerData(): array
    {
        return [
            'employee_id' => trim($_POST['employee_id'] ?? ''),
            'full_name' => trim($_POST['full_name'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'address' => trim($_POST['address'] ?? ''),
            'position' => $_POST['position'] ?? '',
            'department' => trim($_POST['department'] ?? ''),
            'salary' => (float) ($_POST['salary'] ?? 0),
            'hire_date' => $_POST['hire_date'] ?? '',
            'project_id' => !empty($_POST['project_id']) ? (int) $_POST['project_id'] : null,
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];
    }

    private function validateWorker(array $data, ?int $excludeId = null): array
    {
        $errors = $this->validate(
            [
                'employee_id' => $data['employee_id'],
                'full_name' => $data['full_name'],
                'position' => $data['position'],
                'hire_date' => $data['hire_date'],
            ],
            [
                'employee_id' => 'required',
                'full_name' => 'required|min:2',
                'position' => 'required',
                'hire_date' => 'required',
            ]
        );

        if (!in_array($data['position'], $this->positions, true)) {
            $errors['position'] = 'Invalid position selected.';
        }

        $existing = $this->workers->findByEmployeeId($data['employee_id']);
        if ($existing && (!$excludeId || (int) $existing['id'] !== $excludeId)) {
            $errors['employee_id'] = 'Employee ID already exists.';
        }

        return $errors;
    }
}
