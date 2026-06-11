<?php $pageTitle = 'Edit Role — ' . $role['name']; ?>
<div class="page-header d-flex justify-content-between align-items-center">
<div><h1><?= e($role['name']) ?></h1><p class="text-muted mb-0"><?= e($role['description']??'') ?></p></div>
<a href="<?= base_url('roles') ?>" class="btn btn-outline-secondary">Back</a></div>
<?php if ($role['slug'] === 'super-admin'): ?><div class="alert alert-warning">Super Admin permissions cannot be modified.</div>
<?php else: ?>
<form action="<?= base_url('roles/'.$role['id']) ?>" method="POST"><?= csrf_field() ?>
<div class="row g-3"><?php foreach ($groupedPermissions as $module => $perms): ?>
<div class="col-md-6"><div class="card card-erp"><div class="card-header bg-transparent"><h6 class="mb-0 text-capitalize"><?= e($module) ?></h6></div><div class="card-body">
<?php foreach ($perms as $p): ?><div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="permissions[]" value="<?= $p['id'] ?>" id="perm<?= $p['id'] ?>" <?= in_array($p['id'], $assignedIds)?'checked':'' ?>><label class="form-check-label" for="perm<?= $p['id'] ?>"><?= e($p['name']) ?></label></div><?php endforeach; ?>
</div></div></div><?php endforeach; ?></div>
<div class="mt-4"><button type="submit" class="btn btn-primary">Save Permissions</button></div></form>
<?php endif; ?>