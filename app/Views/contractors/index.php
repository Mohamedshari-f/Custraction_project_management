<?php $pageTitle = 'Contractors'; ?>
<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
<div><h1>Contractors</h1></div>
<?php if (can('contractors.manage')): ?><a href="<?= base_url('contractors/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Contractor</a><?php endif; ?>
</div>
<div class="card card-erp mb-3"><div class="card-body"><form method="GET" class="row g-2">
<div class="col-md-4"><select name="project_id" class="form-select"><option value="">All Projects</option><?php foreach ($projects as $p): ?><option value="<?= $p['id'] ?>" <?= ($projectId??0)==$p['id']?'selected':'' ?>><?= e($p['project_name']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-3"><select name="status" class="form-select"><option value="">All Status</option><?php foreach (['active','completed','terminated'] as $s): ?><option value="<?= $s ?>" <?= ($status??'')===$s?'selected':'' ?>><?= ucfirst($s) ?></option><?php endforeach; ?></select></div>
<div class="col-md-2"><button class="btn btn-outline-primary w-100">Filter</button></div></form></div></div>
<div class="card card-erp"><div class="table-responsive">
<table class="table table-erp datatable mb-0"><thead><tr><th>Name</th><th>Type</th><th>Project</th><th>Contract</th><th>Paid</th><th>Progress</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($contractors as $c): ?><tr><td><a href="<?= base_url('contractors/'.$c['id']) ?>"><?= e($c['contractor_name']) ?></a></td><td><?= e(ucfirst($c['contract_type'])) ?></td><td><?= e($c['project_name']??'-') ?></td><td><?= format_currency((float)$c['contract_amount']) ?></td><td><?= format_currency((float)($c['paid_amount']??0)) ?></td>
<td><div class="progress progress-thin" style="min-width:60px"><div class="progress-bar" style="width:<?= (float)$c['progress'] ?>%"></div></div></td>
<td><span class="badge bg-<?= match($c['status']){'active'=>'success','completed'=>'primary','terminated'=>'danger',default=>'secondary'} ?>"><?= e($c['status']) ?></span></td>
<td><div class="btn-group btn-group-sm"><a href="<?= base_url('contractors/'.$c['id']) ?>" class="btn btn-outline-primary"><i class="bi bi-eye"></i></a><?php if (can('contractors.manage')): ?><a href="<?= base_url('contractors/'.$c['id'].'/edit') ?>" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i></a><?php endif; ?></div></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<?php if (!empty($pagination)): $basePath='contractors'; $queryParams=array_filter(['status'=>$status??'','project_id'=>$projectId??'']); \App\Core\View::partial('pagination', compact('pagination','basePath','queryParams')); endif; ?>