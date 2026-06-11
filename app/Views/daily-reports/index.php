<?php $pageTitle = 'Daily Reports'; ?>
<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
<div><h1>Daily Site Reports</h1></div>
<?php if (can('daily-reports.manage')): ?><a href="<?= base_url('daily-reports/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>New Report</a><?php endif; ?>
</div>
<div class="card card-erp mb-3"><div class="card-body"><form method="GET" class="row g-2">
<div class="col-md-4"><input type="text" name="search" class="form-control" placeholder="Search reports..." value="<?= e($search??'') ?>"></div>
<div class="col-md-4"><select name="project_id" class="form-select"><option value="">All Projects</option><?php foreach ($projects as $p): ?><option value="<?= $p['id'] ?>" <?= ($projectId??0)==$p['id']?'selected':'' ?>><?= e($p['project_name']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-2"><button class="btn btn-outline-primary w-100">Filter</button></div></form></div></div>
<div class="card card-erp"><div class="table-responsive">
<table class="table table-erp datatable mb-0"><thead><tr><th>Date</th><th>Project</th><th>Submitted By</th><th>Weather</th><th>Workers</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($reports as $r): ?><tr><td><?= format_date($r['report_date']) ?></td><td><?= e($r['project_name']) ?></td><td><?= e($r['submitted_by_name']??'-') ?></td><td><?= e($r['weather']??'-') ?></td><td><?= (int)($r['workers_present']??0) ?></td>
<td><div class="btn-group btn-group-sm"><a href="<?= base_url('daily-reports/'.$r['id']) ?>" class="btn btn-outline-primary"><i class="bi bi-eye"></i></a>
<a href="<?= base_url('daily-reports/'.$r['id'].'/export') ?>" class="btn btn-outline-secondary"><i class="bi bi-file-pdf"></i></a></div></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<?php if (!empty($pagination)): $basePath='daily-reports'; $queryParams=array_filter(['project_id'=>$projectId??'','search'=>$search??'']); \App\Core\View::partial('pagination', compact('pagination','basePath','queryParams')); endif; ?>