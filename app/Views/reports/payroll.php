<?php $pageTitle = 'Payroll Report'; ?>
<div class="page-header d-flex justify-content-between align-items-center">
<div><h1>Payroll Report — <?= date('F Y', mktime(0,0,0,$month,1,$year)) ?></h1></div>
<a href="<?= base_url('reports') ?>" class="btn btn-outline-secondary btn-sm">Back</a></div>
<div class="card card-erp"><div class="table-responsive">
<table class="table table-erp datatable mb-0"><thead><tr><th>Employee</th><th>Basic</th><th>Overtime</th><th>Bonuses</th><th>Deductions</th><th>Net</th><th>Status</th></tr></thead><tbody>
<?php foreach ($records as $r): ?><tr><td><?= e($r['full_name']) ?></td><td><?= format_currency((float)$r['basic_salary']) ?></td><td><?= format_currency((float)$r['overtime']) ?></td><td><?= format_currency((float)$r['bonuses']) ?></td><td><?= format_currency((float)$r['deductions']) ?></td><td><?= format_currency((float)$r['net_salary']) ?></td><td><?= e($r['status']) ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>