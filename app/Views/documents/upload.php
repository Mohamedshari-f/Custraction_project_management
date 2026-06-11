<?php $pageTitle = 'Upload Document'; ?>
<div class="page-header"><h1>Upload Document</h1></div>
<div class="card card-erp"><div class="card-body">
<form action="<?= base_url('documents/upload') ?>" method="POST" enctype="multipart/form-data"><?= csrf_field() ?>
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Title *</label><input type="text" name="title" class="form-control" value="<?= e(old('title')) ?>" required></div>
<div class="col-md-6"><label class="form-label">Project</label><select name="project_id" class="form-select"><option value="">General</option><?php foreach ($projects as $p): ?><option value="<?= $p['id'] ?>" <?= old('project_id')==$p['id']?'selected':'' ?>><?= e($p['project_name']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-6"><label class="form-label">Category *</label><select name="category" class="form-select" required><?php foreach ($categories as $c): ?><option value="<?= $c ?>" <?= old('category')===$c?'selected':'' ?>><?= ucfirst($c) ?></option><?php endforeach; ?></select></div>
<div class="col-md-6"><label class="form-label">File *</label><input type="file" name="document" class="form-control" required></div>
<div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"><?= e(old('description')) ?></textarea></div>
</div>
<div class="mt-4"><button type="submit" class="btn btn-primary"><i class="bi bi-upload me-1"></i>Upload</button><a href="<?= base_url('documents') ?>" class="btn btn-outline-secondary ms-2">Cancel</a></div>
</form></div></div>