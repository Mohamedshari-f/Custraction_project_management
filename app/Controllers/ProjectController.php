<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\AuditLog;
use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Models\ProjectModel;

class ProjectController extends Controller
{
    private ProjectModel $projects;

    public function __construct()
    {
        $this->projects = new ProjectModel();
    }

    public function index(): void
    {
        $this->requirePermission('projects.view');

        $status = $_GET['status'] ?? '';
        $search = trim($_GET['search'] ?? '');

        if ($search) {
            $items = $this->projects->search($search);
        } elseif ($status) {
            $items = $this->projects->getByStatus($status);
        } else {
            $page = max(1, (int) ($_GET['page'] ?? 1));
            $pagination = $this->projects->paginate($page, 15, '1=1', [], 'created_at DESC');
            $items = $pagination['items'];
        }

        $this->view('projects/index', [
            'projects' => $items,
            'pagination' => $pagination ?? null,
            'status' => $status,
            'search' => $search,
        ]);
    }

    public function create(): void
    {
        $this->requirePermission('projects.manage');
        $this->view('projects/create');
    }

    public function store(): void
    {
        $this->requirePermission('projects.manage');
        $this->validateCsrf();

        $data = $this->extractProjectData();
        $errors = $this->validateProject($data);

        if ($errors) {
            $this->setOld($data);
            flash('errors', $errors);
            $this->redirect('projects/create');
        }

        $data['created_by'] = Auth::id();
        $id = $this->projects->create($data);

        AuditLog::log(Auth::id(), 'create', "Created project: {$data['project_name']}", 'projects', $id, null, $data);

        flash('success', 'Project created successfully.');
        $this->redirect('projects');
    }

    public function show(int $id): void
    {
        $this->requirePermission('projects.view');

        $project = $this->projects->getWithStats($id);
        if (!$project) {
            flash('error', 'Project not found.');
            $this->redirect('projects');
        }

        $milestones = Database::fetchAll(
            'SELECT * FROM project_milestones WHERE project_id = ? ORDER BY due_date ASC',
            [$id]
        );

        $timeline = Database::fetchAll(
            'SELECT * FROM progress_tracking WHERE project_id = ?
             ORDER BY FIELD(phase, "foundation","structure","roofing","electrical","plumbing","finishing")',
            [$id]
        );

        $documents = Database::fetchAll(
            'SELECT pd.*, u.name AS uploaded_by_name
             FROM project_documents pd
             LEFT JOIN users u ON pd.uploaded_by = u.id
             WHERE pd.project_id = ?
             ORDER BY pd.created_at DESC',
            [$id]
        );

        $this->view('projects/show', [
            'project' => $project,
            'milestones' => $milestones,
            'timeline' => $timeline,
            'documents' => $documents,
        ]);
    }

    public function edit(int $id): void
    {
        $this->requirePermission('projects.manage');

        $project = $this->projects->find($id);
        if (!$project) {
            flash('error', 'Project not found.');
            $this->redirect('projects');
        }

        $this->view('projects/edit', ['project' => $project]);
    }

    public function update(int $id): void
    {
        $this->requirePermission('projects.manage');
        $this->validateCsrf();

        $project = $this->projects->find($id);
        if (!$project) {
            flash('error', 'Project not found.');
            $this->redirect('projects');
        }

        $data = $this->extractProjectData();
        $errors = $this->validateProject($data, $id);

        if ($errors) {
            $this->setOld($data);
            flash('errors', $errors);
            $this->redirect("projects/{$id}/edit");
        }

        $this->projects->update($id, $data);
        AuditLog::log(Auth::id(), 'update', "Updated project: {$data['project_name']}", 'projects', $id, $project, $data);

        flash('success', 'Project updated successfully.');
        $this->redirect("projects/{$id}");
    }

    public function delete(int $id): void
    {
        $this->requirePermission('projects.manage');
        $this->validateCsrf();

        $project = $this->projects->find($id);
        if (!$project) {
            flash('error', 'Project not found.');
            $this->redirect('projects');
        }

        $this->projects->delete($id);
        AuditLog::log(Auth::id(), 'delete', "Deleted project: {$project['project_name']}", 'projects', $id, $project);

        flash('success', 'Project deleted successfully.');
        $this->redirect('projects');
    }

    private function extractProjectData(): array
    {
        return [
            'project_name' => trim($_POST['project_name'] ?? ''),
            'project_code' => trim($_POST['project_code'] ?? ''),
            'client_name' => trim($_POST['client_name'] ?? ''),
            'location' => trim($_POST['location'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'budget' => (float) ($_POST['budget'] ?? 0),
            'start_date' => $_POST['start_date'] ?? '',
            'end_date' => $_POST['end_date'] ?? '',
            'status' => $_POST['status'] ?? 'planning',
            'progress_percentage' => (float) ($_POST['progress_percentage'] ?? 0),
        ];
    }

    private function validateProject(array $data, ?int $excludeId = null): array
    {
        $errors = $this->validate(
            [
                'project_name' => $data['project_name'],
                'project_code' => $data['project_code'],
                'client_name' => $data['client_name'],
                'location' => $data['location'],
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
            ],
            [
                'project_name' => 'required|min:2',
                'project_code' => 'required|min:2',
                'client_name' => 'required',
                'location' => 'required',
                'start_date' => 'required',
                'end_date' => 'required',
            ]
        );

        if ($data['budget'] < 0) {
            $errors['budget'] = 'Budget must be a positive number.';
        }

        $existing = Database::fetch('SELECT id FROM projects WHERE project_code = ?', [$data['project_code']]);
        if ($existing && (!$excludeId || (int) $existing['id'] !== $excludeId)) {
            $errors['project_code'] = 'Project code already exists.';
        }

        return $errors;
    }
}
