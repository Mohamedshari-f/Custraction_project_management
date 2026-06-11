<?php $pageTitle = 'Expenses'; ?>
<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
<div><h1>Expenses</h1></div>
<?php if (can('expenses.manage')): ?><a href="<?= base_url('expenses/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Record Expense</a><?php endif; ?>
</div>
<div class="card card-erp mb-3"><div class="card-body"><form method="GET" class="row g-2">
<div class="col-md-4"><select name="project_id" class="form-select"><option value="">All Projects</option><?php foreach ($projects as $p): ?><option value="<?= $p['id'] ?>" <?= ($projectId??0)==$p['id']?'selected':'' ?>><?= e($p['project_name']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-3"><select name="category" class="form-select"><option value="">All Categories</option><?php foreach ($categories as $c): ?><option value="<?= $c ?>" <?= ($category??'')===$c?'selected':'' ?>><?= ucfirst(str_replace('_',' ',$c)) ?></option><?php endforeach; ?></select></div>
<div class="col-md-2"><button class="btn btn-outline-primary w-100">Filter</button></div></form></div></div>
<div class="card card-erp"><div class="table-responsive">
<table class="table table-erp datatable mb-0"><thead><tr><th>Date</th><th>Title</th><th>Project</th><th>Category</th><th>Amount</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($expenses as $e): ?><tr><td><?= format_date($e['expense_date']) ?></td><td><?= e($e['expense_title']) ?></td><td><?= e($e['project_name']??'-') ?></td><td><span class="badge bg-secondary"><?= e(str_replace('_',' ',$e['category'])) ?></span></td><td><?= format_currency((float)$e['amount']) ?></td>
<td><?php if (can('expenses.manage')): ?><div class="btn-group btn-group-sm"><a href="<?= base_url('expenses/'.$e['id'].'/edit') ?>" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i></a>
<form action="<?= base_url('expenses/'.$e['id'].'/delete') ?>" method="POST" class="d-inline" onsubmit="return confirm('Delete?')"><?= csrf_field() ?><button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button></form></div><?php endif; ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<?php if (!empty($pagination)): $basePath='expenses'; $queryParams=array_filter(['project_id'=>$projectId??'','category'=>$category??'']); \App\Core\View::partial('pagination', compact('pagination','basePath','queryParams')); endif; ?>