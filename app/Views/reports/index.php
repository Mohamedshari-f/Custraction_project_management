<?php $pageTitle = 'Reports'; ?>
<div class="page-header"><h1>Reports Center</h1><p class="text-muted mb-0">Generate and export operational reports</p></div>
<div class="row g-3">
<?php
$reports = [
    ['Budget Report', 'Analyze project budget utilization', 'wallet2', 'reports/budget', 'primary'],
    ['Expense Report', 'Track expenses by date range', 'receipt', 'reports/expense', 'danger'],
    ['Inventory Report', 'Stock valuation and status', 'box-seam', 'reports/inventory', 'success'],
    ['Attendance Report', 'Monthly attendance summary', 'calendar-check', 'reports/attendance', 'info'],
    ['Payroll Report', 'Payroll period summary', 'cash-stack', 'reports/payroll', 'warning'],
    ['Progress Report', 'Project phase progress', 'graph-up', 'reports/progress', 'secondary'],
];
foreach ($reports as [$title, $desc, $icon, $url, $color]):
?>
<div class="col-md-6 col-lg-4"><div class="card card-erp h-100"><div class="card-body">
<div class="d-flex align-items-start gap-3"><div class="stat-icon bg-<?= $color ?> bg-opacity-10 text-<?= $color ?>"><i class="bi bi-<?= $icon ?>"></i></div>
<div><h6><?= $title ?></h6><p class="text-muted small mb-3"><?= $desc ?></p><a href="<?= base_url($url) ?>" class="btn btn-sm btn-outline-<?= $color ?>">Open Report</a></div></div>
</div></div></div>
<?php endforeach; ?>
</div>