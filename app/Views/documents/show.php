<?php $pageTitle = $document['title'] ?? 'Document'; ?>
<div class="page-header d-flex justify-content-between align-items-center">
<div><h1><?= e($document['title']) ?></h1><span class="badge bg-secondary"><?= e($document['category']) ?></span></div>
<div class="btn-group">
<a href="<?= base_url('documents/'.$document['id'].'/download') ?>" class="btn btn-primary"><i class="bi bi-download me-1"></i>Download</a>
<a href="<?= base_url('documents') ?>" class="btn btn-outline-secondary">Back</a>
</div></div>
<div class="card card-erp"><div class="card-body">
<div class="row g-3 mb-3">
<div class="col-md-4"><strong>Project:</strong> <?= e($document['project_name'] ?? 'General') ?></div>
<div class="col-md-4"><strong>File:</strong> <?= e($document['file_name'] ?? '-') ?></div>
<div class="col-md-4"><strong>Uploaded:</strong> <?= format_date($document['created_at']) ?></div>
</div>
<?php if (!empty($document['description'])): ?><h6>Description</h6><p><?= nl2br(e($document['description'])) ?></p><?php endif; ?>
</div></div>
