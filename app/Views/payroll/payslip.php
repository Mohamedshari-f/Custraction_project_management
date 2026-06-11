<?php $pageTitle = 'Payslip'; ?>
<div class="page-header d-flex justify-content-between align-items-center no-print">
<h1>Payslip</h1><button onclick="window.print()" class="btn btn-outline-primary"><i class="bi bi-printer me-1"></i>Print</button></div>
<div class="card card-erp"><div class="card-body p-4">
<div class="text-center mb-4"><h4><?= e(config('app.name')) ?></h4><p class="text-muted mb-0">Payslip for <?= date('F Y', mktime(0,0,0,$record['month'],1,$record['year'])) ?></p></div>
<div class="row mb-4"><div class="col-md-6"><strong>Employee:</strong> <?= e($record['full_name']) ?><br><strong>ID:</strong> <?= e($record['employee_id']) ?><br><strong>Position:</strong> <?= e($record['position']) ?></div>
<div class="col-md-6 text-md-end"><strong>Department:</strong> <?= e($record['department']??'-') ?><br><strong>Status:</strong> <?= e(ucfirst($record['status'])) ?></div></div>
<table class="table table-bordered"><tbody>
<tr><td>Basic Salary</td><td class="text-end"><?= format_currency((float)$record['basic_salary']) ?></td></tr>
<tr><td>Overtime</td><td class="text-end"><?= format_currency((float)$record['overtime']) ?></td></tr>
<tr><td>Bonuses</td><td class="text-end"><?= format_currency((float)$record['bonuses']) ?></td></tr>
<tr><td>Deductions</td><td class="text-end text-danger">-<?= format_currency((float)$record['deductions']) ?></td></tr>
<tr class="table-primary fw-bold"><td>Net Salary</td><td class="text-end"><?= format_currency((float)$record['net_salary']) ?></td></tr>
</tbody></table></div></div>