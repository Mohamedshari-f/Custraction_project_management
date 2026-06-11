<?php $pageTitle = 'New Material Request'; ?>
<div class="page-header"><h1>New Material Request</h1></div>
<div class="card card-erp"><div class="card-body">
<form action="<?= base_url('material-requests') ?>" method="POST"><?= csrf_field() ?>
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Project *</label><select name="project_id" class="form-select" required><option value="">Select project</option><?php foreach ($projects as $p): ?><option value="<?= $p['id'] ?>" <?= old('project_id')==$p['id']?'selected':'' ?>><?= e($p['project_name']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-6"><label class="form-label">Material *</label><select name="material_id" class="form-select" required><option value="">Select material</option><?php foreach ($materials as $m): ?><option value="<?= $m['id'] ?>" <?= old('material_id')==$m['id']?'selected':'' ?>><?= e($m['material_name']) ?> (<?= e($m['quantity']??0) ?> <?= e($m['unit']) ?>)</option><?php endforeach; ?></select></div>
<div class="col-md-4"><label class="form-label">Quantity *</label><input type="number" step="0.01" name="quantity" class="form-control" value="<?= e(old('quantity')) ?>" required></div>
<div class="col-md-4"><label class="form-label">Request Date</label><input type="date" name="request_date" class="form-control" value="<?= e(old('request_date', date('Y-m-d'))) ?>"></div>
<div class="col-12"><label class="form-label">Purpose *</label><textarea name="purpose" class="form-control" rows="3" required><?= e(old('purpose')) ?></textarea></div>
</div>
<div class="mt-4"><button type="submit" class="btn btn-primary">Submit Request</button><a href="<?= base_url('material-requests') ?>" class="btn btn-outline-secondary ms-2">Cancel</a></div>
</form></div></div>