<?php $pageTitle = 'Expense Report'; ?>
<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
<div><h1>Expense Report</h1></div>
<div class="btn-group"><?php if (can('reports.export')): ?><a href="<?= base_url('reports/expense?start_date='.$startDate.'&end_date='.$endDate.'&project_id='.($projectId??'').'&format=excel') ?>" class="btn btn-outline-success btn-sm">Export</a><?php endif; ?>
<a href="<?= base_url('reports') ?>" class="btn btn-outline-secondary btn-sm">Back</a></div></div>
<div class="card card-erp mb-3"><div class="card-body"><form method="GET" class="row g-2">
<div class="col-md-3"><label class="form-label">Start</label><input type="date" name="start_date" class="form-control" value="<?= e($startDate) ?>"></div>
<div class="col-md-3"><label class="form-label">End</label><input type="date" name="end_date" class="form-control" value="<?= e($endDate) ?>"></div>
<div class="col-md-4"><label class="form-label">Project</label><select name="project_id" class="form-select"><option value="">All</option><?php foreach ($projects as $p): ?><option value="<?= $p['id'] ?>" <?= ($projectId??'')==$p['id']?'selected':'' ?>><?= e($p['project_name']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-2"><label class="form-label">&nbsp;</label><button class="btn btn-primary w-100">Filter</button></div></form></div></div>
<div class="card card-erp"><div class="table-responsive">
<table class="table table-erp datatable mb-0"><thead><tr><th>Date</th><th>Project</th><th>Title</th><th>Category</th><th>Amount</th></tr></thead><tbody>
<?php foreach ($expenses as $e): ?><tr><td><?= format_date($e['expense_date']) ?></td><td><?= e($e['project_name']) ?></td><td><?= e($e['expense_title']) ?></td><td><?= e(str_replace('_',' ',$e['category'])) ?></td><td><?= format_currency((float)$e['amount']) ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>