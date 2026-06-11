<?php $pageTitle = 'Stock History — ' . $material['material_name']; ?>
<div class="page-header d-flex justify-content-between align-items-center">
<div><h1><?= e($material['material_name']) ?></h1><p class="text-muted mb-0">Current stock: <strong><?= e($material['quantity'] ?? '0') ?> <?= e($material['unit']) ?></strong></p></div>
<a href="<?= base_url('inventory') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a></div>
<div class="card card-erp"><div class="table-responsive">
<table class="table table-erp datatable mb-0"><thead><tr><th>Date</th><th>Type</th><th>Quantity</th><th>Balance</th><th>Notes</th><th>By</th></tr></thead><tbody>
<?php foreach ($history as $h): ?><tr><td><?= format_date($h['created_at'], 'M d, Y H:i') ?></td>
<td><span class="badge bg-<?= in_array($h['transaction_type'],['stock_in','issue_return'])?'success':'danger' ?>"><?= e(str_replace('_',' ',$h['transaction_type'])) ?></span></td>
<td><?= e($h['quantity']) ?></td><td><?= e($h['balance_after'] ?? '-') ?></td><td><?= e($h['notes'] ?? '-') ?></td><td><?= e($h['performed_by_name'] ?? '-') ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>