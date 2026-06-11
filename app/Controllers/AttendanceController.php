<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\AuditLog;
use App\Core\Auth;
use App\Core\Controller;
use App\Models\AttendanceModel;
use App\Models\ProjectModel;
use App\Models\WorkerModel;

class AttendanceController extends Controller
{
    private AttendanceModel $attendance;
    private WorkerModel $workers;
    private ProjectModel $projects;

    private array $statuses = ['present', 'absent', 'late', 'half_day'];

    public function __construct()
    {
        $this->attendance = new AttendanceModel();
        $this->workers = new WorkerModel();
        $this->projects = new ProjectModel();
    }

    public function index(): void
    {
        $this->requirePermission('attendance.view');

        $date = $_GET['date'] ?? date('Y-m-d');
        $projectId = !empty($_GET['project_id']) ? (int) $_GET['project_id'] : null;

        $records = $this->attendance->getByDate($date, $projectId);
        $workers = $this->workers->getActive();

        $this->view('attendance/index', [
            'records' => $records,
            'workers' => $workers,
            'projects' => $this->projects->getActive(),
            'date' => $date,
            'projectId' => $projectId,
            'statuses' => $this->statuses,
        ]);
    }

    public function store(): void
    {
        $this->requirePermission('attendance.manage');
        $this->validateCsrf();

        $workerId = (int) ($_POST['worker_id'] ?? 0);
        $date = $_POST['attendance_date'] ?? date('Y-m-d');
        $status = $_POST['status'] ?? '';
        $projectId = !empty($_POST['project_id']) ? (int) $_POST['project_id'] : null;

        if (!$workerId || !in_array($status, $this->statuses, true)) {
            flash('error', 'Invalid attendance data.');
            $this->redirect('attendance?date=' . $date);
        }

        $data = [
            'worker_id' => $workerId,
            'project_id' => $projectId,
            'attendance_date' => $date,
            'status' => $status,
            'check_in' => $_POST['check_in'] ?? null,
            'check_out' => $_POST['check_out'] ?? null,
            'notes' => trim($_POST['notes'] ?? ''),
            'recorded_by' => Auth::id(),
        ];

        $existing = $this->attendance->getByWorkerAndDate($workerId, $date);
        if ($existing) {
            $this->attendance->update((int) $existing['id'], $data);
            AuditLog::log(Auth::id(), 'update', 'Updated attendance record', 'attendance', (int) $existing['id']);
        } else {
            $id = $this->attendance->create($data);
            AuditLog::log(Auth::id(), 'create', 'Recorded attendance', 'attendance', $id, null, $data);
        }

        flash('success', 'Attendance recorded successfully.');
        $this->redirect('attendance?date=' . $date);
    }

    public function history(int $workerId): void
    {
        $this->requirePermission('attendance.view');

        $worker = $this->workers->find($workerId);
        if (!$worker) {
            flash('error', 'Worker not found.');
            $this->redirect('attendance');
        }

        $month = (int) ($_GET['month'] ?? date('n'));
        $year = (int) ($_GET['year'] ?? date('Y'));

        $records = \App\Core\Database::fetchAll(
            'SELECT a.*, p.project_name FROM attendance a
             LEFT JOIN projects p ON a.project_id = p.id
             WHERE a.worker_id = ? AND YEAR(a.attendance_date) = ? AND MONTH(a.attendance_date) = ?
             ORDER BY a.attendance_date DESC',
            [$workerId, $year, $month]
        );

        $this->view('attendance/history', [
            'worker' => $worker,
            'records' => $records,
            'month' => $month,
            'year' => $year,
        ]);
    }

    public function monthlyReport(): void
    {
        $this->requirePermission('attendance.view');

        $month = (int) ($_GET['month'] ?? date('n'));
        $year = (int) ($_GET['year'] ?? date('Y'));
        $projectId = !empty($_GET['project_id']) ? (int) $_GET['project_id'] : null;

        $report = $this->attendance->getMonthlyReport($year, $month, $projectId);
        $summary = $this->attendance->getSummary($year, $month, $projectId);

        $this->view('attendance/monthly-report', [
            'report' => $report,
            'summary' => $summary,
            'month' => $month,
            'year' => $year,
            'projectId' => $projectId,
            'projects' => $this->projects->getActive(),
        ]);
    }
}
