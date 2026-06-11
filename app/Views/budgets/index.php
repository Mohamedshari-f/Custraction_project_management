<?php $pageTitle = 'Budgets'; ?>
<div class="page-header"><h1>Budget Management</h1><p class="text-muted mb-0">Allocate and track project budgets</p></div>
<div class="card card-erp mb-3"><div class="card-body">
<form method="GET" class="row g-2 align-items-end">
<div class="col-md-6"><label class="form-label">Select Project</label>
<select name="project_id" class="form-select" onchange="this.form.submit()">
<option value="">— Choose project —</option>
<?php foreach ($projects as $p): ?><option value="<?= $p['id'] ?>" <?= ($projectId ?? 0) == $p['id'] ? 'selected' : '' ?>><?= e($p['project_name']) ?></option><?php endforeach; ?>
</select></div></form></div></div>
<?php if ($budgetData): ?>
<div class="row g-3 mb-4">
<div class="col-md-3"><div class="card card-erp"><div class="card-body"><small class="text-muted">Total Allocated</small><div class="fs-5 fw-bold"><?= format_currency((float)$budgetData['total_allocated']) ?></div></div></div></div>
<div class="col-md-3"><div class="card card-erp"><div class="card-body"><small class="text-muted">Total Spent</small><div class="fs-5 fw-bold text-danger"><?= format_currency((float)$budgetData['total_spent']) ?></div></div></div></div>
<div class="col-md-3"><div class="card card-erp"><div class="card-body"><small class="text-muted">Remaining</small><div class="fs-5 fw-bold text-success"><?= format_currency((float)$budgetData['total_remaining']) ?></div></div></div></div>
<div class="col-md-3"><div class="card card-erp"><div class="card-body"><small class="text-muted">Utilization</small><div class="fs-5 fw-bold"><?= (float)$budgetData['overall_utilization'] ?>%</div></div></div></div>
</div>
<div class="row g-3">
<div class="col-lg-8"><div class="card card-erp"><div class="card-header bg-transparent"><h6 class="mb-0">Budget by Category</h6></div><div class="table-responsive">
<table class="table table-erp datatable mb-0"><thead><tr><th>Category</th><th>Allocated</th><th>Spent</th><th>Remaining</th><th>Utilization</th><?php if (can('budgets.manage')): ?><th>Actions</th><?php endif; ?></tr></thead><tbody>
<?php foreach ($budgetData['categories'] as $cat): ?>
<tr><td><?= e(ucfirst($cat['category'])) ?></td><td><?= format_currency((float)$cat['allocated_amount']) ?></td><td><?= format_currency((float)$cat['spent_amount']) ?></td><td><?= format_currency((float)$cat['remaining']) ?></td>
<td><div class="progress progress-thin" style="min-width:80px"><div class="progress-bar <?= $cat['utilization']>=90?'bg-danger':($cat['utilization']>=70?'bg-warning':'bg-success') ?>" style="width:<?= min(100,$cat['utilization']) ?>%"></div></div> <?= $cat['utilization'] ?>%</td>
<?php if (can('budgets.manage')): ?><td><button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#adjustModal<?= $cat['id'] ?>"><i class="bi bi-sliders"></i></button></td><?php endif; ?></tr>
<?php endforeach; ?></tbody></table></div></div></div>
<?php if (can('budgets.manage')): ?>
<div class="col-lg-4"><div class="card card-erp"><div class="card-header bg-transparent"><h6 class="mb-0">Allocate Budget</h6></div><div class="card-body">
<form action="<?= base_url('budgets/allocate') ?>" method="POST"><?= csrf_field() ?>
<input type="hidden" name="project_id" value="<?= (int)$projectId ?>">
<div class="mb-3"><label class="form-label">Category</label><select name="category" class="form-select"><?php foreach ($categories as $c): ?><option value="<?= $c ?>"><?= ucfirst($c) ?></option><?php endforeach; ?></select></div>
<div class="mb-3"><label class="form-label">Amount</label><input type="number" step="0.01" name="amount" class="form-control" required></div>
<button type="submit" class="btn btn-primary w-100">Allocate</button></form></div></div></div>
<?php endif; ?>
</div>
<?php if (!empty($adjustments)): ?>
<div class="card card-erp mt-3"><div class="card-header bg-transparent"><h6 class="mb-0">Recent Adjustments</h6></div><div class="table-responsive">
<table class="table table-erp mb-0"><thead><tr><th>Date</th><th>Category</th><th>Type</th><th>Amount</th><th>Reason</th><th>By</th></tr></thead><tbody>
<?php foreach ($adjustments as $a): ?><tr><td><?= format_date($a['created_at']) ?></td><td><?= e(ucfirst($a['category'])) ?></td><td><span class="badge bg-<?= $a['adjustment_type']==='increase'?'success':'danger' ?>"><?= e($a['adjustment_type']) ?></span></td><td><?= format_currency((float)$a['amount']) ?></td><td><?= e($a['reason']) ?></td><td><?= e($a['adjusted_by_name'] ?? '-') ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<?php endif; ?>
<?php foreach ($budgetData['categories'] as $cat): if (!can('budgets.manage')) break; ?>
<div class="modal fade" id="adjustModal<?= $cat['id'] ?>" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
<form action="<?= base_url('budgets/adjust') ?>" method="POST"><?= csrf_field() ?>
<input type="hidden" name="budget_id" value="<?= $cat['id'] ?>"><input type="hidden" name="project_id" value="<?= (int)$projectId ?>">
<div class="modal-header"><h5 class="modal-title">Adjust <?= e(ucfirst($cat['category'])) ?> Budget</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
<div class="modal-body">
<div class="mb-3"><label class="form-label">Type</label><select name="adjustment_type" class="form-select"><option value="increase">Increase</option><option value="decrease">Decrease</option></select></div>
<div class="mb-3"><label class="form-label">Amount</label><input type="number" step="0.01" name="amount" class="form-control" required></div>
<div class="mb-3"><label class="form-label">Reason</label><textarea name="reason" class="form-control" required></textarea></div>
</div><div class="modal-footer"><button type="submit" class="btn btn-primary">Apply Adjustment</button></div>
</form></div></div></div>
<?php endforeach; ?>
<?php else: ?><div class="alert alert-info">Select a project to view and manage its budget.</div><?php endif; ?>