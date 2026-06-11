<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\AuditLog;
use App\Core\Auth;
use App\Core\Controller;
use App\Models\DailyReportModel;
use App\Models\ProjectModel;
use App\Services\ExportService;

class DailyReportController extends Controller
{
    private DailyReportModel $reports;
    private ProjectModel $projects;

    public function __construct()
    {
        $this->reports = new DailyReportModel();
        $this->projects = new ProjectModel();
    }

    public function index(): void
    {
        $this->requirePermission('daily-reports.view');

        $projectId = (int) ($_GET['project_id'] ?? 0);
        $search = trim($_GET['search'] ?? '');

        if ($search) {
            $items = \App\Core\Database::fetchAll(
                'SELECT dr.*, p.project_name, u.name AS submitted_by_name
                 FROM daily_reports dr
                 JOIN projects p ON dr.project_id = p.id
                 JOIN users u ON dr.submitted_by = u.id
                 WHERE dr.work_done LIKE ? OR dr.issues LIKE ? OR dr.weather LIKE ?
                 ORDER BY dr.report_date DESC',
                ["%{$search}%", "%{$search}%", "%{$search}%"]
            );
        } elseif ($projectId) {
            $items = $this->reports->getByProject($projectId);
        } else {
            $page = max(1, (int) ($_GET['page'] ?? 1));
            $pagination = $this->reports->paginate($page, 15, '1=1', [], 'report_date DESC');
            $items = $pagination['items'];
        }

        $this->view('daily-reports/index', [
            'reports' => $items,
            'pagination' => $pagination ?? null,
            'projects' => $this->projects->getActive(),
            'projectId' => $projectId,
            'search' => $search,
        ]);
    }

    public function create(): void
    {
        $this->requirePermission('daily-reports.manage');

        $this->view('daily-reports/create', [
            'projects' => $this->projects->getActive(),
        ]);
    }

    public function store(): void
    {
        $this->requirePermission('daily-reports.manage');
        $this->validateCsrf();

        $data = $this->extractReportData();
        $errors = $this->validateReport($data);

        if ($errors) {
            $this->setOld($data);
            flash('errors', $errors);
            $this->redirect('daily-reports/create');
        }

        $data['submitted_by'] = Auth::id();
        $data['photos'] = $this->handlePhotos();
        $id = $this->reports->create($data);

        AuditLog::log(Auth::id(), 'create', 'Created daily report', 'daily_reports', $id, null, $data);

        flash('success', 'Daily report submitted successfully.');
        $this->redirect('daily-reports');
    }

    public function show(int $id): void
    {
        $this->requirePermission('daily-reports.view');

        $report = \App\Core\Database::fetch(
            'SELECT dr.*, p.project_name, u.name AS submitted_by_name
             FROM daily_reports dr
             JOIN projects p ON dr.project_id = p.id
             JOIN users u ON dr.submitted_by = u.id
             WHERE dr.id = ?',
            [$id]
        );

        if (!$report) {
            flash('error', 'Report not found.');
            $this->redirect('daily-reports');
        }

        if ($report['photos']) {
            $report['photos'] = json_decode($report['photos'], true) ?: [];
        }

        $this->view('daily-reports/show', ['report' => $report]);
    }

    public function edit(int $id): void
    {
        $this->requirePermission('daily-reports.manage');

        $report = $this->reports->find($id);
        if (!$report) {
            flash('error', 'Report not found.');
            $this->redirect('daily-reports');
        }

        $this->view('daily-reports/edit', [
            'report' => $report,
            'projects' => $this->projects->getActive(),
        ]);
    }

    public function update(int $id): void
    {
        $this->requirePermission('daily-reports.manage');
        $this->validateCsrf();

        $report = $this->reports->find($id);
        if (!$report) {
            flash('error', 'Report not found.');
            $this->redirect('daily-reports');
        }

        $data = $this->extractReportData();
        $errors = $this->validateReport($data);

        if ($errors) {
            $this->setOld($data);
            flash('errors', $errors);
            $this->redirect("daily-reports/{$id}/edit");
        }

        $newPhotos = $this->handlePhotos();
        if ($newPhotos) {
            $existing = $report['photos'] ? json_decode($report['photos'], true) : [];
            $data['photos'] = json_encode(array_merge($existing ?: [], $newPhotos));
        }

        $this->reports->update($id, $data);
        AuditLog::log(Auth::id(), 'update', 'Updated daily report', 'daily_reports', $id, $report, $data);

        flash('success', 'Daily report updated successfully.');
        $this->redirect("daily-reports/{$id}");
    }

    public function delete(int $id): void
    {
        $this->requirePermission('daily-reports.manage');
        $this->validateCsrf();

        $report = $this->reports->find($id);
        if (!$report) {
            flash('error', 'Report not found.');
            $this->redirect('daily-reports');
        }

        $this->reports->delete($id);
        AuditLog::log(Auth::id(), 'delete', 'Deleted daily report', 'daily_reports', $id, $report);

        flash('success', 'Daily report deleted successfully.');
        $this->redirect('daily-reports');
    }

    public function search(): void
    {
        $this->requirePermission('daily-reports.view');

        $term = trim($_GET['q'] ?? '');
        if ($term === '') {
            $this->redirect('daily-reports');
        }

        $this->redirect('daily-reports?search=' . urlencode($term));
    }

    public function exportPdf(int $id): void
    {
        $this->requirePermission('daily-reports.view');

        $report = \App\Core\Database::fetch(
            'SELECT dr.*, p.project_name, u.name AS submitted_by_name
             FROM daily_reports dr
             JOIN projects p ON dr.project_id = p.id
             JOIN users u ON dr.submitted_by = u.id
             WHERE dr.id = ?',
            [$id]
        );

        if (!$report) {
            flash('error', 'Report not found.');
            $this->redirect('daily-reports');
        }

        $html = '<h1>Daily Site Report</h1>';
        $html .= '<p><strong>Project:</strong> ' . e($report['project_name']) . '</p>';
        $html .= '<p><strong>Date:</strong> ' . format_date($report['report_date']) . '</p>';
        $html .= '<p><strong>Submitted by:</strong> ' . e($report['submitted_by_name']) . '</p>';
        $html .= '<p><strong>Weather:</strong> ' . e($report['weather'] ?? '-') . '</p>';
        $html .= '<p><strong>Workers Present:</strong> ' . (int) $report['workers_present'] . '</p>';
        $html .= '<h3>Work Done</h3><p>' . nl2br(e($report['work_done'])) . '</p>';
        $html .= '<h3>Issues</h3><p>' . nl2br(e($report['issues'] ?? '-')) . '</p>';
        $html .= '<h3>Materials Used</h3><p>' . nl2br(e($report['materials_used'] ?? '-')) . '</p>';

        ExportService::toPdf($html, 'daily_report_' . $id . '.pdf');
    }

    private function extractReportData(): array
    {
        return [
            'project_id' => (int) ($_POST['project_id'] ?? 0),
            'report_date' => $_POST['report_date'] ?? date('Y-m-d'),
            'work_done' => trim($_POST['work_done'] ?? ''),
            'issues' => trim($_POST['issues'] ?? ''),
            'weather' => trim($_POST['weather'] ?? ''),
            'materials_used' => trim($_POST['materials_used'] ?? ''),
            'workers_present' => (int) ($_POST['workers_present'] ?? 0),
        ];
    }

    private function validateReport(array $data): array
    {
        $errors = $this->validate(
            ['work_done' => $data['work_done'], 'report_date' => $data['report_date']],
            ['work_done' => 'required', 'report_date' => 'required']
        );

        if ($data['project_id'] <= 0) {
            $errors['project_id'] = 'Project is required.';
        }

        return $errors;
    }

    private function handlePhotos(): ?string
    {
        if (empty($_FILES['photos']['name'][0])) {
            return null;
        }

        $paths = [];
        $files = $_FILES['photos'];
        $count = count($files['name']);

        for ($i = 0; $i < $count; $i++) {
            $file = [
                'name' => $files['name'][$i],
                'type' => $files['type'][$i],
                'tmp_name' => $files['tmp_name'][$i],
                'error' => $files['error'][$i],
                'size' => $files['size'][$i],
            ];
            $path = $this->uploadFile($file, 'daily-reports', ['jpg', 'jpeg', 'png', 'gif']);
            if ($path) {
                $paths[] = $path;
            }
        }

        return $paths ? json_encode($paths) : null;
    }
}
