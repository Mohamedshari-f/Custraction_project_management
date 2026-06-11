<?php $pageTitle = 'Add User'; ?>
<div class="page-header"><h1>Add User</h1></div>
<div class="card card-erp"><div class="card-body">
<form action="<?= base_url('users') ?>" method="POST"><?= csrf_field() ?>
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Name *</label><input type="text" name="name" class="form-control" value="<?= e(old('name')) ?>" required></div>
<div class="col-md-6"><label class="form-label">Email *</label><input type="email" name="email" class="form-control" value="<?= e(old('email')) ?>" required></div>
<div class="col-md-6"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="<?= e(old('phone')) ?>"></div>
<div class="col-md-6"><label class="form-label">Role *</label><select name="role_id" class="form-select" required><option value="">Select role</option><?php foreach ($roles as $r): ?><option value="<?= $r['id'] ?>" <?= old('role_id')==$r['id']?'selected':'' ?>><?= e($r['name']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-6"><label class="form-label">Password *</label><input type="password" name="password" class="form-control" required minlength="8"></div>
<div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" id="is_active" checked><label class="form-check-label" for="is_active">Active</label></div></div>
</div>
<div class="mt-4"><button type="submit" class="btn btn-primary">Create User</button><a href="<?= base_url('users') ?>" class="btn btn-outline-secondary ms-2">Cancel</a></div>
</form></div></div>