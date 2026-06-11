<?php $pageTitle = 'Edit Worker'; ?>
<div class="page-header"><h1>Edit Worker</h1></div>
<div class="card card-erp"><div class="card-body">
<form action="<?= base_url('workers/'.$worker['id']) ?>" method="POST"><?= csrf_field() ?>
<div class="row g-3">
<div class="col-md-4"><label class="form-label">Employee ID *</label><input type="text" name="employee_id" class="form-control" value="<?= e(old('employee_id',$worker['employee_id'])) ?>" required></div>
<div class="col-md-8"><label class="form-label">Full Name *</label><input type="text" name="full_name" class="form-control" value="<?= e(old('full_name',$worker['full_name'])) ?>" required></div>
<div class="col-md-4"><label class="form-label">Position *</label><select name="position" class="form-select"><?php foreach ($positions as $pos): ?><option value="<?= $pos ?>" <?= (old('position',$worker['position'])===$pos)?'selected':'' ?>><?= ucfirst($pos) ?></option><?php endforeach; ?></select></div>
<div class="col-md-4"><label class="form-label">Department</label><input type="text" name="department" class="form-control" value="<?= e(old('department',$worker['department']??'')) ?>"></div>
<div class="col-md-4"><label class="form-label">Salary</label><input type="number" step="0.01" name="salary" class="form-control" value="<?= e(old('salary',$worker['salary'])) ?>"></div>
<div class="col-md-4"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="<?= e(old('phone',$worker['phone']??'')) ?>"></div>
<div class="col-md-4"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= e(old('email',$worker['email']??'')) ?>"></div>
<div class="col-md-4"><label class="form-label">Hire Date *</label><input type="date" name="hire_date" class="form-control" value="<?= e(old('hire_date',$worker['hire_date'])) ?>" required></div>
<div class="col-md-6"><label class="form-label">Project</label><select name="project_id" class="form-select"><option value="">Unassigned</option><?php foreach ($projects as $p): ?><option value="<?= $p['id'] ?>" <?= (old('project_id',$worker['project_id']??'')==$p['id'])?'selected':'' ?>><?= e($p['project_name']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-6"><label class="form-label">Address</label><input type="text" name="address" class="form-control" value="<?= e(old('address',$worker['address']??'')) ?>"></div>
<div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" id="is_active" <?= (old('is_active',$worker['is_active']??1)?'checked':'') ?>><label class="form-check-label" for="is_active">Active</label></div></div>
</div>
<div class="mt-4"><button type="submit" class="btn btn-primary">Update Worker</button><a href="<?= base_url('workers/'.$worker['id']) ?>" class="btn btn-outline-secondary ms-2">Cancel</a></div>
</form></div></div>