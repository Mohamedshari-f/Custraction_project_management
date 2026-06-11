<?php $pageTitle = 'Documents'; ?>
<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
<div><h1>Documents</h1></div>
<?php if (can('documents.manage')): ?><a href="<?= base_url('documents/upload') ?>" class="btn btn-primary"><i class="bi bi-upload me-1"></i>Upload</a><?php endif; ?>
</div>
<div class="card card-erp mb-3"><div class="card-body"><form method="GET" class="row g-2">
<div class="col-md-4"><input type="text" name="search" class="form-control" placeholder="Search..." value="<?= e($search??'') ?>"></div>
<div class="col-md-3"><select name="project_id" class="form-select"><option value="">All Projects</option><?php foreach ($projects as $p): ?><option value="<?= $p['id'] ?>" <?= ($projectId??'')==$p['id']?'selected':'' ?>><?= e($p['project_name']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-3"><select name="category" class="form-select"><option value="">All Categories</option><?php foreach ($categories as $c): ?><option value="<?= $c ?>" <?= ($category??'')===$c?'selected':'' ?>><?= ucfirst($c) ?></option><?php endforeach; ?></select></div>
<div class="col-md-2"><button class="btn btn-outline-primary w-100">Filter</button></div></form></div></div>
<div class="card card-erp"><div class="table-responsive">
<table class="table table-erp datatable mb-0"><thead><tr><th>Title</th><th>Project</th><th>Category</th><th>Size</th><th>Uploaded</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($documents as $d): ?><tr><td><?= e($d['title']) ?></td><td><?= e($d['project_name']??'-') ?></td><td><span class="badge bg-secondary"><?= e($d['category']) ?></span></td><td><?= e($d['file_size']??'-') ?></td><td><?= format_date($d['created_at']) ?></td>
<td><div class="btn-group btn-group-sm"><a href="<?= base_url('documents/'.$d['id'].'/download') ?>" class="btn btn-outline-primary"><i class="bi bi-download"></i></a>
<?php if (can('documents.manage')): ?><form action="<?= base_url('documents/'.$d['id'].'/delete') ?>" method="POST" class="d-inline" onsubmit="return confirm('Delete?')"><?= csrf_field() ?><button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button></form><?php endif; ?>
</div></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<?php if (!empty($pagination)): $basePath='documents'; $queryParams=array_filter(['project_id'=>$projectId??'','category'=>$category??'','search'=>$search??'']); \App\Core\View::partial('pagination', compact('pagination','basePath','queryParams')); endif; ?>