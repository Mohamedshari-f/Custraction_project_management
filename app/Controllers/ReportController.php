<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Models\AttendanceModel;
use App\Models\ExpenseModel;
use App\Models\PayrollModel;
use App\Models\ProjectModel;
use App\Services\BudgetService;
use App\Services\ExportService;
use App\Services\InventoryService;

class ReportController extends Controller
{
    private ProjectModel $projects;
    private ExpenseModel $expenses;
    private AttendanceModel $attendance;
    private PayrollModel $payroll;

    public function __construct()
    {
        $this->projects = new ProjectModel();
        $this->expenses = new ExpenseModel();
        $this->attendance = new AttendanceModel();
        $this->payroll = new PayrollModel();
    }

    public function index(): void
    {
        $this->requirePermission('reports.view');

        $this->view('reports/index', [
            'projects' => $this->projects->all('project_name ASC'),
        ]);
    }

    public function budget(): void
    {
        $this->requirePermission('reports.view');

        $projectId = (int) ($_GET['project_id'] ?? 0);
        $format = $_GET['format'] ?? 'view';

        if (!$projectId) {
            flash('error', 'Please select a project.');
            $this->redirect('reports');
        }

        $project = $this->projects->find($projectId);
        $summary = BudgetService::getProjectSummary($projectId);

        if ($format === 'view') {
            $this->view('reports/budget', ['project' => $project, 'summary' => $summary]);
            return;
        }

        $this->requireExportPermission();

        $headers = ['Category', 'Allocated', 'Spent', 'Remaining', 'Utilization %'];
        $rows = [];
        foreach ($summary['categories'] as $cat) {
            $rows[] = [
                ucfirst($cat['category']),
                format_currency((float) $cat['allocated_amount']),
                format_currency((float) $cat['spent_amount']),
                format_currency((float) $cat['remaining']),
                $cat['utilization'] . '%',
            ];
        }

        $this->exportReport($format, $headers, $rows, "Budget Report - {$project['project_name']}", 'budget_' . $projectId);
    }

    public function expense(): void
    {
        $this->requirePermission('reports.view');

        $projectId = !empty($_GET['project_id']) ? (int) $_GET['project_id'] : null;
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? date('Y-m-d');
        $format = $_GET['format'] ?? 'view';

        $items = $this->expenses->getByDateRange($startDate, $endDate, $projectId);

        if ($format === 'view') {
            $this->view('reports/expense', [
                'expenses' => $items,
                'startDate' => $startDate,
                'endDate' => $endDate,
                'projectId' => $projectId,
                'projects' => $this->projects->all('project_name ASC'),
            ]);
            return;
        }

        $this->requireExportPermission();

        $headers = ['Date', 'Project', 'Title', 'Category', 'Amount'];
        $rows = [];
        foreach ($items as $e) {
            $rows[] = [
                format_date($e['expense_date']),
                $e['project_name'],
                $e['expense_title'],
                str_replace('_', ' ', $e['category']),
                format_currency((float) $e['amount']),
            ];
        }

        $this->exportReport($format, $headers, $rows, 'Expense Report', 'expenses_' . date('Ymd'));
    }

    public function inventory(): void
    {
        $this->requirePermission('reports.view');

        $format = $_GET['format'] ?? 'view';
        $valuation = InventoryService::getStockValuation();
        $total = InventoryService::getTotalValuation();

        if ($format === 'view') {
            $this->view('reports/inventory', ['valuation' => $valuation, 'total' => $total]);
            return;
        }

        $this->requireExportPermission();

        $headers = ['Material', 'Category', 'Unit', 'Qty', 'Unit Cost', 'Total Value', 'Status'];
        $rows = [];
        foreach ($valuation as $v) {
            $rows[] = [
                $v['material_name'],
                $v['category'],
                $v['unit'],
                $v['quantity'],
                format_currency((float) $v['unit_cost']),
                format_currency((float) $v['total_value']),
                $v['stock_status'],
            ];
        }

        $this->exportReport($format, $headers, $rows, 'Inventory Valuation Report', 'inventory_' . date('Ymd'));
    }

    public function attendance(): void
    {
        $this->requirePermission('reports.view');

        $month = (int) ($_GET['month'] ?? date('n'));
        $year = (int) ($_GET['year'] ?? date('Y'));
        $projectId = !empty($_GET['project_id']) ? (int) $_GET['project_id'] : null;
        $format = $_GET['format'] ?? 'view';

        $report = $this->attendance->getMonthlyReport($year, $month, $projectId);
        $summary = $this->attendance->getSummary($year, $month, $projectId);

        if ($format === 'view') {
            $this->view('reports/attendance', [
                'report' => $report,
                'summary' => $summary,
                'month' => $month,
                'year' => $year,
                'projectId' => $projectId,
                'projects' => $this->projects->getActive(),
            ]);
            return;
        }

        $this->requireExportPermission();

        $headers = ['Employee ID', 'Name', 'Position', 'Present', 'Absent', 'Late', 'Half Day'];
        $rows = [];
        foreach ($report as $r) {
            $rows[] = [
                $r['employee_id'],
                $r['full_name'],
                $r['position'],
                $r['present_days'],
                $r['absent_days'],
                $r['late_days'],
                $r['half_days'],
            ];
        }

        $this->exportReport($format, $headers, $rows, "Attendance Report - {$month}/{$year}", "attendance_{$year}_{$month}");
    }

    public function payroll(): void
    {
        $this->requirePermission('reports.view');

        $month = (int) ($_GET['month'] ?? date('n'));
        $year = (int) ($_GET['year'] ?? date('Y'));
        $format = $_GET['format'] ?? 'view';

        $records = $this->payroll->getByPeriod($month, $year);
        $summary = $this->payroll->getPeriodSummary($month, $year);

        if ($format === 'view') {
            $this->view('reports/payroll', [
                'records' => $records,
                'summary' => $summary,
                'month' => $month,
                'year' => $year,
            ]);
            return;
        }

        $this->requireExportPermission();

        $headers = ['Employee ID', 'Name', 'Basic', 'Overtime', 'Bonuses', 'Deductions', 'Net', 'Status'];
        $rows = [];
        foreach ($records as $r) {
            $rows[] = [
                $r['employee_id'],
                $r['full_name'],
                format_currency((float) $r['basic_salary']),
                format_currency((float) $r['overtime']),
                format_currency((float) $r['bonuses']),
                format_currency((float) $r['deductions']),
                format_currency((float) $r['net_salary']),
                $r['status'],
            ];
        }

        $this->exportReport($format, $headers, $rows, "Payroll Report - {$month}/{$year}", "payroll_{$year}_{$month}");
    }

    public function progress(): void
    {
        $this->requirePermission('reports.view');

        $projectId = (int) ($_GET['project_id'] ?? 0);
        $format = $_GET['format'] ?? 'view';

        if (!$projectId) {
            flash('error', 'Please select a project.');
            $this->redirect('reports');
        }

        $project = $this->projects->find($projectId);
        $phases = Database::fetchAll(
            'SELECT * FROM progress_tracking WHERE project_id = ?
             ORDER BY FIELD(phase, "foundation","structure","roofing","electrical","plumbing","finishing")',
            [$projectId]
        );

        if ($format === 'view') {
            $this->view('reports/progress', ['project' => $project, 'phases' => $phases]);
            return;
        }

        $this->requireExportPermission();

        $headers = ['Phase', 'Planned %', 'Actual %', 'Variance', 'Start', 'End'];
        $rows = [];
        foreach ($phases as $p) {
            $variance = (float) $p['actual_progress'] - (float) $p['planned_progress'];
            $rows[] = [
                ucfirst(str_replace('_', ' ', $p['phase'])),
                $p['planned_progress'] . '%',
                $p['actual_progress'] . '%',
                ($variance >= 0 ? '+' : '') . round($variance, 1) . '%',
                format_date($p['start_date']),
                format_date($p['end_date']),
            ];
        }

        $this->exportReport($format, $headers, $rows, "Progress Report - {$project['project_name']}", 'progress_' . $projectId);
    }

    private function exportReport(string $format, array $headers, array $rows, string $title, string $filename): void
    {
        if ($format === 'pdf') {
            $html = ExportService::renderTable($headers, $rows, $title);
            ExportService::toPdf($html, $filename . '.pdf');
        }

        ExportService::toExcel($headers, $rows, $filename . '.xlsx');
    }
    private function requireExportPermission(): void
    {
        if (!can('reports.export')) {
            http_response_code(403);
            $this->view('errors/403', [], 'layouts/main');
            exit;
        }
    }
}
