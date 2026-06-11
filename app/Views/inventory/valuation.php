<?php $pageTitle = 'Inventory Valuation'; ?>
<div class="page-header d-flex justify-content-between align-items-center">
<div><h1>Inventory Valuation</h1><p class="text-muted mb-0">Total value: <?= format_currency((float)$total) ?></p></div>
<a href="<?= base_url('inventory') ?>" class="btn btn-outline-secondary">Back to Inventory</a></div>
<div class="card card-erp"><div class="table-responsive">
<table class="table table-erp datatable mb-0"><thead><tr><th>Material</th><th>Category</th><th>Unit</th><th>Qty</th><th>Unit Cost</th><th>Total Value</th><th>Status</th></tr></thead><tbody>
<?php foreach ($valuation as $v): ?><tr><td><?= e($v['material_name']) ?></td><td><?= e($v['category']) ?></td><td><?= e($v['unit']) ?></td><td><?= e($v['quantity']) ?></td><td><?= format_currency((float)$v['unit_cost']) ?></td><td><?= format_currency((float)$v['total_value']) ?></td><td><span class="badge bg-secondary"><?= e($v['stock_status']) ?></span></td></tr><?php endforeach; ?>
</tbody></table></div></div>
