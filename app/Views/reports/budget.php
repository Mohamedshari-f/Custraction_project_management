<?php $pageTitle = 'Budget Report'; ?>
<div class="page-header d-flex justify-content-between align-items-center">
<div><h1>Budget Report</h1><p class="text-muted mb-0"><?= e($project['project_name']) ?></p></div>
<div class="btn-group"><?php if (can('reports.export')): ?>
<a href="<?= base_url('reports/budget?project_id='.$project['id'].'&format=excel') ?>" class="btn btn-outline-success btn-sm">Excel</a>
<a href="<?= base_url('reports/budget?project_id='.$project['id'].'&format=pdf') ?>" class="btn btn-outline-danger btn-sm">PDF</a>
<?php endif; ?><a href="<?= base_url('reports') ?>" class="btn btn-outline-secondary btn-sm">Back</a></div></div>
<div class="card card-erp"><div class="table-responsive">
<table class="table table-erp datatable mb-0"><thead><tr><th>Category</th><th>Allocated</th><th>Spent</th><th>Remaining</th><th>Utilization</th></tr></thead><tbody>
<?php foreach ($summary['categories'] as $cat): ?><tr><td><?= e(ucfirst($cat['category'])) ?></td><td><?= format_currency((float)$cat['allocated_amount']) ?></td><td><?= format_currency((float)$cat['spent_amount']) ?></td><td><?= format_currency((float)$cat['remaining']) ?></td><td><?= $cat['utilization'] ?>%</td></tr><?php endforeach; ?>
</tbody></table></div></div>