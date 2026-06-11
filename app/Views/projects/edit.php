<?php $pageTitle = 'Edit Project'; ?>
<div class="page-header"><h1>Edit Project</h1></div>
<div class="card card-erp"><div class="card-body">
<form action="<?= base_url('projects/'.$project['id']) ?>" method="POST">
<?= csrf_field() ?>
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Project Name *</label><input type="text" name="project_name" class="form-control" value="<?= e(old('project_name', $project['project_name'])) ?>" required></div>
<div class="col-md-6"><label class="form-label">Project Code *</label><input type="text" name="project_code" class="form-control" value="<?= e(old('project_code', $project['project_code'])) ?>" required></div>
<div class="col-md-6"><label class="form-label">Client Name *</label><input type="text" name="client_name" class="form-control" value="<?= e(old('client_name', $project['client_name'])) ?>" required></div>
<div class="col-md-6"><label class="form-label">Location *</label><input type="text" name="location" class="form-control" value="<?= e(old('location', $project['location'])) ?>" required></div>
<div class="col-md-4"><label class="form-label">Budget</label><input type="number" step="0.01" name="budget" class="form-control" value="<?= e(old('budget', $project['budget'])) ?>"></div>
<div class="col-md-4"><label class="form-label">Start Date *</label><input type="date" name="start_date" class="form-control" value="<?= e(old('start_date', $project['start_date'])) ?>" required></div>
<div class="col-md-4"><label class="form-label">End Date *</label><input type="date" name="end_date" class="form-control" value="<?= e(old('end_date', $project['end_date'])) ?>" required></div>
<div class="col-md-4"><label class="form-label">Status</label><select name="status" class="form-select"><?php foreach (['planning','active','on_hold','completed','cancelled'] as $s): ?><option value="<?= $s ?>" <?= (old('status',$project['status'])===$s)?'selected':'' ?>><?= ucfirst(str_replace('_',' ',$s)) ?></option><?php endforeach; ?></select></div>
<div class="col-md-4"><label class="form-label">Progress %</label><input type="number" step="0.1" min="0" max="100" name="progress_percentage" class="form-control" value="<?= e(old('progress_percentage', $project['progress_percentage'])) ?>"></div>
<div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3"><?= e(old('description', $project['description'] ?? '')) ?></textarea></div>
</div>
<div class="mt-4"><button type="submit" class="btn btn-primary">Update Project</button><a href="<?= base_url('projects/'.$project['id']) ?>" class="btn btn-outline-secondary ms-2">Cancel</a></div>
</form></div></div>