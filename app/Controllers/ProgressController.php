<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\AuditLog;
use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Models\ProgressModel;
use App\Models\ProjectModel;

class ProgressController extends Controller
{
    private ProgressModel $progress;
    private ProjectModel $projects;

    private array $phases = ['foundation', 'structure', 'roofing', 'electrical', 'plumbing', 'finishing'];

    public function __construct()
    {
        $this->progress = new ProgressModel();
        $this->projects = new ProjectModel();
    }

    public function index(): void
    {
        $this->requirePermission('progress.view');

        $projectId = (int) ($_GET['project_id'] ?? 0);
        $projects = $this->projects->getActive();
        $summary = null;
        $phases = [];

        if ($projectId) {
            $phases = $this->progress->getByProject($projectId);
            $summary = $this->progress->getProjectSummary($projectId);
        }

        $this->view('progress/index', [
            'projects' => $projects,
            'projectId' => $projectId,
            'phases' => $phases,
            'summary' => $summary,
            'phaseList' => $this->phases,
        ]);
    }

    public function update(): void
    {
        $this->requirePermission('progress.manage');
        $this->validateCsrf();

        $projectId = (int) ($_POST['project_id'] ?? 0);
        $phase = $_POST['phase'] ?? '';
        $actualProgress = min(100, max(0, (float) ($_POST['actual_progress'] ?? 0)));
        $plannedProgress = min(100, max(0, (float) ($_POST['planned_progress'] ?? 0)));

        if (!$projectId || !in_array($phase, $this->phases, true)) {
            flash('error', 'Invalid progress data.');
            $this->redirect('progress?project_id=' . $projectId);
        }

        $existing = $this->progress->getByProjectAndPhase($projectId, $phase);

        $data = [
            'project_id' => $projectId,
            'phase' => $phase,
            'planned_progress' => $plannedProgress,
            'actual_progress' => $actualProgress,
            'start_date' => $_POST['start_date'] ?? null,
            'end_date' => $_POST['end_date'] ?? null,
            'notes' => trim($_POST['notes'] ?? ''),
            'updated_by' => Auth::id(),
        ];

        if ($existing) {
            $this->progress->update((int) $existing['id'], $data);
            AuditLog::log(Auth::id(), 'update', "Updated {$phase} progress", 'progress', (int) $existing['id']);
        } else {
            $id = $this->progress->create($data);
            AuditLog::log(Auth::id(), 'create', "Created {$phase} progress tracking", 'progress', $id);
        }

        $this->recalculateProjectProgress($projectId);

        flash('success', 'Progress updated successfully.');
        $this->redirect('progress?project_id=' . $projectId);
    }

    public function timeline(int $projectId): void
    {
        $this->requirePermission('progress.view');

        $project = $this->projects->find($projectId);
        if (!$project) {
            flash('error', 'Project not found.');
            $this->redirect('progress');
        }

        $phases = $this->progress->getByProject($projectId);
        $milestones = Database::fetchAll(
            'SELECT * FROM project_milestones WHERE project_id = ? ORDER BY due_date ASC',
            [$projectId]
        );
        $summary = $this->progress->getProjectSummary($projectId);

        $this->view('progress/timeline', [
            'project' => $project,
            'phases' => $phases,
            'milestones' => $milestones,
            'summary' => $summary,
        ]);
    }

    private function recalculateProjectProgress(int $projectId): void
    {
        $summary = $this->progress->getProjectSummary($projectId);
        $this->projects->update($projectId, [
            'progress_percentage' => $summary['average_actual'],
        ]);
    }
}
