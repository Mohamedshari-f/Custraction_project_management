<?php $pageTitle = 'Users'; ?>
<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
<div><h1>User Management</h1></div>
<a href="<?= base_url('users/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add User</a></div>
<div class="card card-erp mb-3"><div class="card-body"><form method="GET" class="row g-2"><div class="col-md-8"><input type="text" name="search" class="form-control" placeholder="Search users..." value="<?= e($search??'') ?>"></div><div class="col-md-2"><button class="btn btn-outline-primary w-100">Search</button></div></form></div></div>
<div class="card card-erp"><div class="table-responsive">
<table class="table table-erp datatable mb-0"><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Phone</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($users as $u): ?><tr><td><?= e($u['name']) ?></td><td><?= e($u['email']) ?></td><td><span class="badge bg-primary"><?= e($u['role_name']??'-') ?></span></td><td><?= e($u['phone']??'-') ?></td>
<td><span class="badge bg-<?= !empty($u['is_active'])?'success':'secondary' ?>"><?= !empty($u['is_active'])?'Active':'Inactive' ?></span></td>
<td><div class="btn-group btn-group-sm"><a href="<?= base_url('users/'.$u['id'].'/edit') ?>" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i></a></div></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<?php if (!empty($pagination)): $basePath='users'; $queryParams=array_filter(['search'=>$search??'']); \App\Core\View::partial('pagination', compact('pagination','basePath','queryParams')); endif; ?>