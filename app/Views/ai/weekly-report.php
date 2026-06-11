<?php $pageTitle = 'AI Weekly Report'; ?>
<div class="page-header d-flex justify-content-between align-items-center">
<div><h1>Weekly Report</h1><p class="text-muted mb-0"><?= e($project['project_name'] ?? '') ?></p></div>
<a href="<?= base_url('ai') ?>" class="btn btn-outline-secondary">Back</a></div>
<?php if (!empty($result['error'])): ?><div class="alert alert-danger"><?= e($result['error']) ?></div>
<?php else: ?>
<div class="card card-erp mb-3"><div class="card-header bg-transparent"><h6 class="mb-0">Executive Summary</h6></div><div class="card-body"><?= nl2br(e($result['summary']??'')) ?></div></div>
<div class="row g-3">
<div class="col-md-6"><div class="card card-erp"><div class="card-header bg-transparent"><h6 class="mb-0">Highlights</h6></div><ul class="list-group list-group-flush"><?php foreach ($result['highlights']??[] as $h): ?><li class="list-group-item"><?= e($h) ?></li><?php endforeach; ?></ul></div></div>
<div class="col-md-6"><div class="card card-erp"><div class="card-header bg-transparent"><h6 class="mb-0">Action Items</h6></div><ul class="list-group list-group-flush"><?php foreach ($result['action_items']??[] as $a): ?><li class="list-group-item"><i class="bi bi-arrow-right-circle me-2"></i><?= e($a) ?></li><?php endforeach; ?></ul></div></div>
</div>
<?php endif; ?>