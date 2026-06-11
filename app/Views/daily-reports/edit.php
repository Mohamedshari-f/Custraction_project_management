<?php $pageTitle = 'Edit Daily Report'; ?>
<div class="page-header"><h1>Edit Daily Report</h1></div>
<div class="card card-erp"><div class="card-body">
<form action="<?= base_url('daily-reports/'.$report['id']) ?>" method="POST" enctype="multipart/form-data"><?= csrf_field() ?>
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Project *</label><select name="project_id" class="form-select" required><?php foreach ($projects as $p): ?><option value="<?= $p['id'] ?>" <?= (old('project_id',$report['project_id'])==$p['id'])?'selected':'' ?>><?= e($p['project_name']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-3"><label class="form-label">Report Date *</label><input type="date" name="report_date" class="form-control" value="<?= e(old('report_date',$report['report_date'])) ?>" required></div>
<div class="col-md-3"><label class="form-label">Workers Present</label><input type="number" name="workers_present" class="form-control" value="<?= e(old('workers_present',$report['workers_present'])) ?>"></div>
<div class="col-md-4"><label class="form-label">Weather</label><input type="text" name="weather" class="form-control" value="<?= e(old('weather',$report['weather']??'')) ?>"></div>
<div class="col-12"><label class="form-label">Work Done *</label><textarea name="work_done" class="form-control" rows="4" required><?= e(old('work_done',$report['work_done'])) ?></textarea></div>
<div class="col-md-6"><label class="form-label">Issues</label><textarea name="issues" class="form-control" rows="3"><?= e(old('issues',$report['issues']??'')) ?></textarea></div>
<div class="col-md-6"><label class="form-label">Materials Used</label><textarea name="materials_used" class="form-control" rows="3"><?= e(old('materials_used',$report['materials_used']??'')) ?></textarea></div>
<div class="col-12"><label class="form-label">Add Photos</label><input type="file" name="photos[]" class="form-control" multiple accept="image/*"></div>
</div>
<div class="mt-4"><button type="submit" class="btn btn-primary">Update Report</button><a href="<?= base_url('daily-reports/'.$report['id']) ?>" class="btn btn-outline-secondary ms-2">Cancel</a></div>
</form></div></div>
