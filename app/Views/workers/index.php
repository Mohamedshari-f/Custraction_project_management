<?php $pageTitle = 'Workers'; ?>
<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
<div><h1>Workers</h1></div>
<?php if (can('workers.manage')): ?><a href="<?= base_url('workers/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Worker</a><?php endif; ?>
</div>
<div class="card card-erp mb-3"><div class="card-body"><form method="GET" class="row g-2"><div class="col-md-5"><input type="text" name="search" class="form-control" placeholder="Search by name or ID..." value="<?= e($search??'') ?>"></div>
<div class="col-md-4"><select name="project_id" class="form-select"><option value="">All Projects</option><?php foreach ($projects as $p): ?><option value="<?= $p['id'] ?>" <?= ($projectId??0)==$p['id']?'selected':'' ?>><?= e($p['project_name']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-2"><button class="btn btn-outline-primary w-100">Filter</button></div></form></div></div>
<div class="card card-erp"><div class="table-responsive">
<table class="table table-erp datatable mb-0"><thead><tr><th>Employee ID</th><th>Name</th><th>Position</th><th>Project</th><th>Salary</th><th>Hire Date</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($workers as $w): ?><tr><td><code><?= e($w['employee_id']) ?></code></td><td><a href="<?= base_url('workers/'.$w['id']) ?>"><?= e($w['full_name']) ?></a></td><td><?= e(ucfirst($w['position'])) ?></td><td><?= e($w['project_name']??'-') ?></td><td><?= format_currency((float)$w['salary']) ?></td><td><?= format_date($w['hire_date']) ?></td>
<td><div class="btn-group btn-group-sm"><a href="<?= base_url('workers/'.$w['id']) ?>" class="btn btn-outline-primary"><i class="bi bi-eye"></i></a><?php if (can('workers.manage')): ?><a href="<?= base_url('workers/'.$w['id'].'/edit') ?>" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i></a><?php endif; ?></div></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<?php if (!empty($pagination)): $basePath='workers'; $queryParams=array_filter(['search'=>$search??'','project_id'=>$projectId??'']); \App\Core\View::partial('pagination', compact('pagination','basePath','queryParams')); endif; ?>