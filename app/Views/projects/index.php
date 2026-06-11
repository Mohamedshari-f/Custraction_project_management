<?php $pageTitle = 'Projects';
$badge = fn($s) => match($s) { 'active'=>'success','completed'=>'primary','on_hold'=>'warning','cancelled'=>'danger', default=>'secondary' };
?>
<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div><h1>Projects</h1><p class="text-muted mb-0">Manage construction projects</p></div>
    <?php if (can('projects.manage')): ?><a href="<?= base_url('projects/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>New Project</a><?php endif; ?>
</div>
<div class="card card-erp mb-3"><div class="card-body">
<form method="GET" class="row g-2 align-items-end">
    <div class="col-md-4"><label class="form-label">Search</label><input type="text" name="search" class="form-control" value="<?= e($search ?? '') ?>" placeholder="Name, code, client..."></div>
    <div class="col-md-3"><label class="form-label">Status</label>
        <select name="status" class="form-select"><option value="">All</option>
        <?php foreach (['planning','active','on_hold','completed','cancelled'] as $s): ?>
        <option value="<?= $s ?>" <?= ($status ?? '') === $s ? 'selected' : '' ?>><?= ucfirst(str_replace('_',' ',$s)) ?></option>
        <?php endforeach; ?></select></div>
    <div class="col-md-2"><button type="submit" class="btn btn-outline-primary w-100">Filter</button></div>
</form></div></div>
<div class="card card-erp"><div class="table-responsive">
<table class="table table-hover table-erp datatable mb-0">
<thead><tr><th>Code</th><th>Project</th><th>Client</th><th>Location</th><th>Budget</th><th>Progress</th><th>Status</th><th>Actions</th></tr></thead>
<tbody>
<?php foreach ($projects as $p): ?>
<tr>
<td><code><?= e($p['project_code']) ?></code></td>
<td><a href="<?= base_url('projects/'.$p['id']) ?>"><?= e($p['project_name']) ?></a></td>
<td><?= e($p['client_name']) ?></td><td><?= e($p['location']) ?></td>
<td><?= format_currency((float)$p['budget']) ?></td>
<td><div class="progress progress-thin"><div class="progress-bar" style="width:<?= (float)$p['progress_percentage'] ?>%"></div></div><small><?= (float)$p['progress_percentage'] ?>%</small></td>
<td><span class="badge bg-<?= $badge($p['status']) ?>"><?= e(ucfirst(str_replace('_',' ',$p['status']))) ?></span></td>
<td><div class="btn-group btn-group-sm">
<a href="<?= base_url('projects/'.$p['id']) ?>" class="btn btn-outline-primary" title="View"><i class="bi bi-eye"></i></a>
<?php if (can('projects.manage')): ?>
<a href="<?= base_url('projects/'.$p['id'].'/edit') ?>" class="btn btn-outline-secondary" title="Edit"><i class="bi bi-pencil"></i></a>
<form action="<?= base_url('projects/'.$p['id'].'/delete') ?>" method="POST" class="d-inline" onsubmit="return confirm('Delete this project?')"><?= csrf_field() ?><button class="btn btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button></form>
<?php endif; ?></div></td></tr>
<?php endforeach; ?>
</tbody></table></div></div>
<?php if (!empty($pagination)): $basePath='projects'; $queryParams=array_filter(['status'=>$status??'','search'=>$search??'']); \App\Core\View::partial('pagination', compact('pagination','basePath','queryParams')); endif; ?>