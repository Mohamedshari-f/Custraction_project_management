<?php $pageTitle = 'New Daily Report'; ?>
<div class="page-header"><h1>Submit Daily Report</h1></div>
<div class="card card-erp"><div class="card-body">
<form action="<?= base_url('daily-reports') ?>" method="POST" enctype="multipart/form-data"><?= csrf_field() ?>
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Project *</label><select name="project_id" class="form-select" required><option value="">Select</option><?php foreach ($projects as $p): ?><option value="<?= $p['id'] ?>" <?= old('project_id')==$p['id']?'selected':'' ?>><?= e($p['project_name']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-3"><label class="form-label">Report Date *</label><input type="date" name="report_date" class="form-control" value="<?= e(old('report_date', date('Y-m-d'))) ?>" required></div>
<div class="col-md-3"><label class="form-label">Workers Present</label><input type="number" name="workers_present" class="form-control" value="<?= e(old('workers_present','0')) ?>"></div>
<div class="col-md-4"><label class="form-label">Weather</label><input type="text" name="weather" class="form-control" value="<?= e(old('weather')) ?>" placeholder="Sunny, Rainy..."></div>
<div class="col-12"><label class="form-label">Work Done *</label><textarea name="work_done" class="form-control" rows="4" required><?= e(old('work_done')) ?></textarea></div>
<div class="col-md-6"><label class="form-label">Issues</label><textarea name="issues" class="form-control" rows="3"><?= e(old('issues')) ?></textarea></div>
<div class="col-md-6"><label class="form-label">Materials Used</label><textarea name="materials_used" class="form-control" rows="3"><?= e(old('materials_used')) ?></textarea></div>
<div class="col-12"><label class="form-label">Photos</label><input type="file" name="photos[]" class="form-control" multiple accept="image/*"></div>
</div>
<div class="mt-4"><button type="submit" class="btn btn-primary">Submit Report</button><a href="<?= base_url('daily-reports') ?>" class="btn btn-outline-secondary ms-2">Cancel</a></div>
</form></div></div>