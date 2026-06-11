<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\AuditLog;
use App\Core\Auth;
use App\Core\Controller;
use App\Models\PayrollModel;
use App\Models\WorkerModel;
use App\Services\ExportService;

class PayrollController extends Controller
{
    private PayrollModel $payroll;
    private WorkerModel $workers;

    public function __construct()
    {
        $this->payroll = new PayrollModel();
        $this->workers = new WorkerModel();
    }

    public function index(): void
    {
        $this->requirePermission('payroll.view');

        $month = (int) ($_GET['month'] ?? date('n'));
        $year = (int) ($_GET['year'] ?? date('Y'));

        $records = $this->payroll->getByPeriod($month, $year);
        $summary = $this->payroll->getPeriodSummary($month, $year);

        $this->view('payroll/index', [
            'records' => $records,
            'summary' => $summary,
            'month' => $month,
            'year' => $year,
        ]);
    }

    public function generate(): void
    {
        $this->requirePermission('payroll.manage');
        $this->validateCsrf();

        $month = (int) ($_POST['month'] ?? date('n'));
        $year = (int) ($_POST['year'] ?? date('Y'));

        $workers = $this->workers->getActive();
        $generated = 0;

        foreach ($workers as $worker) {
            if ($this->payroll->findByWorkerPeriod((int) $worker['id'], $month, $year)) {
                continue;
            }

            $basicSalary = (float) $worker['salary'];
            $overtime = (float) ($_POST['overtime_' . $worker['id']] ?? 0);
            $bonuses = (float) ($_POST['bonuses_' . $worker['id']] ?? 0);
            $deductions = (float) ($_POST['deductions_' . $worker['id']] ?? 0);
            $netSalary = $basicSalary + $overtime + $bonuses - $deductions;

            $this->payroll->create([
                'worker_id' => $worker['id'],
                'month' => $month,
                'year' => $year,
                'basic_salary' => $basicSalary,
                'overtime' => $overtime,
                'bonuses' => $bonuses,
                'deductions' => $deductions,
                'net_salary' => $netSalary,
                'status' => 'draft',
            ]);
            $generated++;
        }

        AuditLog::log(Auth::id(), 'generate', "Generated payroll for {$month}/{$year}: {$generated} records", 'payroll');

        flash('success', "Payroll generated for {$generated} workers.");
        $this->redirect("payroll?month={$month}&year={$year}");
    }

    public function process(int $id): void
    {
        $this->requirePermission('payroll.manage');
        $this->validateCsrf();

        $record = $this->payroll->find($id);
        if (!$record) {
            flash('error', 'Payroll record not found.');
            $this->redirect('payroll');
        }

        $this->payroll->update($id, [
            'status' => 'processed',
            'processed_by' => Auth::id(),
            'processed_at' => date('Y-m-d H:i:s'),
            'notes' => trim($_POST['notes'] ?? $record['notes'] ?? ''),
        ]);

        AuditLog::log(Auth::id(), 'process', 'Processed payroll record', 'payroll', $id);

        flash('success', 'Payroll processed successfully.');
        $this->redirect("payroll?month={$record['month']}&year={$record['year']}");
    }

    public function payslip(int $id): void
    {
        $this->requirePermission('payroll.view');

        $record = \App\Core\Database::fetch(
            'SELECT pr.*, w.full_name, w.employee_id, w.position, w.department
             FROM payroll pr JOIN workers w ON pr.worker_id = w.id WHERE pr.id = ?',
            [$id]
        );

        if (!$record) {
            flash('error', 'Payroll record not found.');
            $this->redirect('payroll');
        }

        $this->view('payroll/payslip', ['record' => $record]);
    }

    public function export(): void
    {
        $this->requirePermission('payroll.view');

        $month = (int) ($_GET['month'] ?? date('n'));
        $year = (int) ($_GET['year'] ?? date('Y'));
        $format = $_GET['format'] ?? 'excel';

        $records = $this->payroll->getByPeriod($month, $year);

        $headers = ['Employee ID', 'Name', 'Position', 'Basic', 'Overtime', 'Bonuses', 'Deductions', 'Net', 'Status'];
        $rows = [];
        foreach ($records as $r) {
            $rows[] = [
                $r['employee_id'],
                $r['full_name'],
                $r['position'],
                format_currency((float) $r['basic_salary']),
                format_currency((float) $r['overtime']),
                format_currency((float) $r['bonuses']),
                format_currency((float) $r['deductions']),
                format_currency((float) $r['net_salary']),
                $r['status'],
            ];
        }

        if ($format === 'pdf') {
            $html = ExportService::renderTable($headers, $rows, "Payroll Report - {$month}/{$year}");
            ExportService::toPdf($html, "payroll_{$year}_{$month}.pdf");
        }

        ExportService::toExcel($headers, $rows, "payroll_{$year}_{$month}.xlsx");
    }
}
