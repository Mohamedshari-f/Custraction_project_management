<?php $pageTitle = 'Material Requests'; $badge = fn($s)=>match($s){'pending'=>'warning','approved'=>'success','rejected'=>'danger','issued'=>'info',default=>'secondary'}; ?>
<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
<div><h1>Material Requests</h1></div>
<?php if (can('material-requests.create')): ?><a href="<?= base_url('material-requests/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>New Request</a><?php endif; ?>
</div>
<div class="card card-erp mb-3"><div class="card-body"><form method="GET" class="row g-2 align-items-end">
<div class="col-md-4"><label class="form-label">Project</label><select name="project_id" class="form-select"><option value="">All</option><?php foreach ($projects as $p): ?><option value="<?= $p['id'] ?>" <?= ($projectId??0)==$p['id']?'selected':'' ?>><?= e($p['project_name']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-3"><label class="form-label">Status</label><select name="status" class="form-select"><option value="">All</option><?php foreach (['pending','approved','rejected','issued'] as $s): ?><option value="<?= $s ?>" <?= ($status??'')===$s?'selected':'' ?>><?= ucfirst($s) ?></option><?php endforeach; ?></select></div>
<div class="col-md-2"><button class="btn btn-outline-primary w-100">Filter</button></div></form></div></div>
<div class="card card-erp"><div class="table-responsive">
<table class="table table-erp datatable mb-0"><thead><tr><th>Date</th><th>Project</th><th>Material</th><th>Qty</th><th>Purpose</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($requests as $r): ?>
<tr><td><?= format_date($r['request_date']??$r['created_at']) ?></td><td><?= e($r['project_name']??'-') ?></td><td><?= e($r['material_name']??'#'.($r['material_id']??'')) ?></td><td><?= e($r['quantity']) ?></td><td><?= e($r['purpose']??'-') ?></td>
<td><span class="badge bg-<?= $badge($r['status']) ?>"><?= e(ucfirst($r['status'])) ?></span></td>
<td><div class="btn-group btn-group-sm">
<a href="<?= base_url('material-requests/'.$r['id']) ?>" class="btn btn-outline-primary"><i class="bi bi-eye"></i></a>
<?php if ($r['status']==='pending' && can('material-requests.approve')): ?>
<form action="<?= base_url('material-requests/'.$r['id'].'/approve') ?>" method="POST" class="d-inline"><?= csrf_field() ?><button class="btn btn-outline-success" title="Approve"><i class="bi bi-check-lg"></i></button></form>
<?php endif; ?>
<?php if ($r['status']==='approved' && can('material-requests.issue')): ?>
<form action="<?= base_url('material-requests/'.$r['id'].'/issue') ?>" method="POST" class="d-inline"><?= csrf_field() ?><button class="btn btn-outline-info" title="Issue"><i class="bi bi-box-arrow-right"></i></button></form>
<?php endif; ?>
</div></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<?php if (!empty($pagination)): $basePath='material-requests'; $queryParams=array_filter(['status'=>$status??'','project_id'=>$projectId??'']); \App\Core\View::partial('pagination', compact('pagination','basePath','queryParams')); endif; ?>