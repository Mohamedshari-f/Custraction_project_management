<?php $pageTitle = 'Roles & Permissions'; ?>
<div class="page-header"><h1>Roles & Permissions</h1></div>
<div class="card card-erp"><div class="table-responsive">
<table class="table table-erp datatable mb-0"><thead><tr><th>Role</th><th>Slug</th><th>Description</th><th>Permissions</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($roles as $r): ?><tr><td><strong><?= e($r['name']) ?></strong></td><td><code><?= e($r['slug']) ?></code></td><td><?= e($r['description']??'-') ?></td><td><span class="badge bg-primary"><?= (int)($r['permission_count']??0) ?></span></td>
<td><a href="<?= base_url('roles/'.$r['id'].'/edit') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-shield-lock me-1"></i>Permissions</a></td></tr><?php endforeach; ?>
</tbody></table></div></div>