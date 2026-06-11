<?php $pageTitle = 'Inventory'; ?>
<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
<div><h1>Inventory</h1><p class="text-muted mb-0">Total value: <?= format_currency((float)$totalValue) ?></p></div>
<div class="btn-group"><?php if (can('inventory.manage')): ?><a href="<?= base_url('inventory/materials/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Material</a><?php endif; ?>
<a href="<?= base_url('reports/inventory') ?>" class="btn btn-outline-secondary">Valuation Report</a></div></div>
<?php if (!empty($lowStock)): ?><div class="alert alert-warning"><i class="bi bi-exclamation-triangle me-2"></i><strong><?= count($lowStock) ?></strong> item(s) below reorder level.</div><?php endif; ?>
<div class="card card-erp mb-3"><div class="card-body"><form method="GET" class="row g-2"><div class="col-md-8"><input type="text" name="search" class="form-control" placeholder="Search materials..." value="<?= e($search ?? '') ?>"></div><div class="col-md-2"><button class="btn btn-outline-primary w-100">Search</button></div></form></div></div>
<div class="card card-erp"><div class="table-responsive">
<table class="table table-hover table-erp datatable mb-0"><thead><tr><th>Material</th><th>Category</th><th>Unit</th><th>Qty</th><th>Unit Cost</th><th>Value</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($materials as $m): $val = (float)($m['quantity']??0)*(float)($m['unit_cost']??0); $st = $m['stock_status']??'available'; ?>
<tr><td><?= e($m['material_name']) ?></td><td><?= e($m['category']) ?></td><td><?= e($m['unit']) ?></td><td><?= e($m['quantity'] ?? '0') ?></td><td><?= format_currency((float)($m['unit_cost']??0)) ?></td><td><?= format_currency($val) ?></td>
<td><span class="badge bg-<?= match($st){'available'=>'success','low_stock'=>'warning','out_of_stock'=>'danger',default=>'secondary'} ?>"><?= e(str_replace('_',' ',$st)) ?></span></td>
<td><div class="btn-group btn-group-sm">
<a href="<?= base_url('inventory/history/'.$m['id']) ?>" class="btn btn-outline-primary" title="History"><i class="bi bi-clock-history"></i></a>
<?php if (can('inventory.manage')): ?><a href="<?= base_url('inventory/materials/'.$m['id'].'/edit') ?>" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i></a><?php endif; ?>
</div></td></tr><?php endforeach; ?>
</tbody></table></div></div>