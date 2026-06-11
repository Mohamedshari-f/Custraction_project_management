<?php $pageTitle = 'AI Material Forecast'; ?>
<div class="page-header d-flex justify-content-between align-items-center">
<div><h1>Material Forecast</h1><p class="text-muted mb-0"><?= e($material['material_name'] ?? '') ?></p></div>
<a href="<?= base_url('ai') ?>" class="btn btn-outline-secondary">Back</a></div>
<?php if (!empty($result['error'])): ?><div class="alert alert-danger"><?= e($result['error']) ?></div>
<?php else: ?>
<div class="row g-3 mb-4">
<div class="col-md-3"><div class="card card-erp"><div class="card-body"><small class="text-muted">Current Stock</small><div class="fs-5 fw-bold"><?= e($result['current_stock']??0) ?> <?= e($material['unit']??'') ?></div></div></div></div>
<div class="col-md-3"><div class="card card-erp"><div class="card-body"><small class="text-muted">Daily Consumption</small><div class="fs-5 fw-bold"><?= e($result['daily_consumption']??0) ?></div></div></div></div>
<div class="col-md-3"><div class="card card-erp"><div class="card-body"><small class="text-muted">Days Remaining</small><div class="fs-5 fw-bold"><?= e($result['days_remaining']??'N/A') ?></div></div></div></div>
<div class="col-md-3"><div class="card card-erp"><div class="card-body"><small class="text-muted">Reorder Needed</small><div><span class="badge bg-<?= !empty($result['reorder_needed'])?'danger':'success' ?>"><?= !empty($result['reorder_needed'])?'Yes':'No' ?></span></div></div></div></div>
</div>
<div class="card card-erp"><div class="card-body"><p><?= e($result['forecast_summary']??'') ?></p>
<?php if (!empty($result['recommendations'])): ?><h6>Recommendations</h6><ul><?php foreach ($result['recommendations'] as $r): ?><li><?= e($r) ?></li><?php endforeach; ?></ul><?php endif; ?>
</div></div>
<?php endif; ?>