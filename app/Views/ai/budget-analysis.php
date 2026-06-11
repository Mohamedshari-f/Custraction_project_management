<?php $pageTitle = 'AI Budget Analysis'; ?>
<div class="page-header d-flex justify-content-between align-items-center">
<div><h1>Budget Analysis</h1><p class="text-muted mb-0"><?= e($project['project_name'] ?? '') ?></p></div>
<a href="<?= base_url('ai') ?>" class="btn btn-outline-secondary">Back</a></div>
<?php if (!empty($result['error'])): ?><div class="alert alert-danger"><?= e($result['error']) ?></div>
<?php else: ?>
<div class="row g-3 mb-4">
<div class="col-md-4"><div class="card card-erp"><div class="card-body"><small class="text-muted">Budget Utilization</small><div class="fs-4 fw-bold"><?= (float)($result['budget_utilization']??0) ?>%</div></div></div></div>
<div class="col-md-4"><div class="card card-erp"><div class="card-body"><small class="text-muted">Progress</small><div class="fs-4 fw-bold"><?= (float)($result['progress']??0) ?>%</div></div></div></div>
<div class="col-md-4"><div class="card card-erp"><div class="card-body"><small class="text-muted">Risk Level</small><div><span class="badge bg-<?= match($result['risk_level']??'low'){'high'=>'danger','medium'=>'warning',default=>'success'} ?> fs-6"><?= e(ucfirst($result['risk_level']??'low')) ?></span></div></div></div></div>
</div>
<div class="card card-erp mb-3"><div class="card-header bg-transparent"><h6 class="mb-0">Analysis</h6></div><ul class="list-group list-group-flush"><?php foreach ($result['analysis']??[] as $a): ?><li class="list-group-item"><?= e($a) ?></li><?php endforeach; ?></ul></div>
<div class="card card-erp"><div class="card-header bg-transparent"><h6 class="mb-0">Recommendations</h6></div><ul class="list-group list-group-flush"><?php foreach ($result['recommendations']??[] as $r): ?><li class="list-group-item"><i class="bi bi-lightbulb text-warning me-2"></i><?= e($r) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>