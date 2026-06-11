<?php $pageTitle = 'Budget — ' . $project['project_name']; ?>
<div class="page-header d-flex justify-content-between align-items-center"><div><h1><?= e($project['project_name']) ?></h1><p class="text-muted mb-0">Budget Summary</p></div>
<a href="<?= base_url('budgets?project_id='.$project['id']) ?>" class="btn btn-outline-primary">Manage Budget</a></div>
<div class="row g-3 mb-4">
<div class="col-md-3"><div class="card card-erp"><div class="card-body"><small class="text-muted">Allocated</small><div class="fs-5 fw-bold"><?= format_currency((float)$summary['total_allocated']) ?></div></div></div></div>
<div class="col-md-3"><div class="card card-erp"><div class="card-body"><small class="text-muted">Spent</small><div class="fs-5 fw-bold"><?= format_currency((float)$summary['total_spent']) ?></div></div></div></div>
<div class="col-md-3"><div class="card card-erp"><div class="card-body"><small class="text-muted">Remaining</small><div class="fs-5 fw-bold"><?= format_currency((float)$summary['total_remaining']) ?></div></div></div></div>
<div class="col-md-3"><div class="card card-erp"><div class="card-body"><small class="text-muted">Utilization</small><div class="fs-5 fw-bold"><?= (float)$summary['overall_utilization'] ?>%</div></div></div></div>
</div>
<div class="card card-erp"><div class="table-responsive">
<table class="table table-erp datatable mb-0"><thead><tr><th>Category</th><th>Allocated</th><th>Spent</th><th>Remaining</th><th>Utilization</th></tr></thead><tbody>
<?php foreach ($summary['categories'] as $cat): ?><tr><td><?= e(ucfirst($cat['category'])) ?></td><td><?= format_currency((float)$cat['allocated_amount']) ?></td><td><?= format_currency((float)$cat['spent_amount']) ?></td><td><?= format_currency((float)$cat['remaining']) ?></td><td><?= $cat['utilization'] ?>%</td></tr><?php endforeach; ?>
</tbody></table></div></div>