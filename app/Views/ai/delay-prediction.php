<?php $pageTitle = 'AI Delay Prediction'; ?>
<div class="page-header d-flex justify-content-between align-items-center">
<div><h1>Delay Prediction</h1><p class="text-muted mb-0"><?= e($project['project_name'] ?? '') ?></p></div>
<a href="<?= base_url('ai') ?>" class="btn btn-outline-secondary">Back</a></div>
<?php if (!empty($result['error'])): ?><div class="alert alert-danger"><?= e($result['error']) ?></div>
<?php else: ?>
<div class="row g-3 mb-4">
<div class="col-md-4"><div class="card card-erp"><div class="card-body"><small class="text-muted">Delay Probability</small><div class="fs-4 fw-bold"><?= (float)($result['delay_probability']??0) ?>%</div></div></div></div>
<div class="col-md-4"><div class="card card-erp"><div class="card-body"><small class="text-muted">Estimated Delay</small><div class="fs-5 fw-bold"><?= (int)($result['estimated_delay_days']??0) ?> days</div></div></div></div>
<div class="col-md-4"><div class="card card-erp"><div class="card-body"><small class="text-muted">Risk Level</small><div><span class="badge bg-<?= match($result['risk_level']??'low'){'high'=>'danger','medium'=>'warning',default=>'success'} ?>"><?= e(ucfirst($result['risk_level']??'low')) ?></span></div></div></div></div>
</div>
<div class="card card-erp mb-3"><div class="card-header bg-transparent"><h6 class="mb-0">Factors</h6></div><ul class="list-group list-group-flush"><?php foreach ($result['factors']??[] as $f): ?><li class="list-group-item"><?= e($f) ?></li><?php endforeach; ?></ul></div>
<div class="card card-erp"><div class="card-header bg-transparent"><h6 class="mb-0">Mitigation Suggestions</h6></div><ul class="list-group list-group-flush"><?php foreach ($result['suggestions']??[] as $s): ?><li class="list-group-item"><i class="bi bi-check2-circle text-success me-2"></i><?= e($s) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>