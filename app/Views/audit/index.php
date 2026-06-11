<?php $pageTitle = 'Audit Logs'; $f = $filters; ?>
<div class="page-header"><h1>Audit Logs</h1><p class="text-muted mb-0">System activity and change history</p></div>
<div class="card card-erp mb-3"><div class="card-body"><form method="GET" class="row g-2">
<div class="col-md-2"><label class="form-label">User</label><select name="user_id" class="form-select"><option value="">All</option><?php foreach ($users as $u): ?><option value="<?= $u['id'] ?>" <?= ($f['user_id']??'')==$u['id']?'selected':'' ?>><?= e($u['name']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-2"><label class="form-label">Module</label><select name="module" class="form-select"><option value="">All</option><?php foreach ($modules as $m): ?><option value="<?= e($m) ?>" <?= ($f['module']??'')===$m?'selected':'' ?>><?= e($m) ?></option><?php endforeach; ?></select></div>
<div class="col-md-2"><label class="form-label">Action</label><select name="action" class="form-select"><option value="">All</option><?php foreach ($actions as $a): ?><option value="<?= e($a) ?>" <?= ($f['action']??'')===$a?'selected':'' ?>><?= e($a) ?></option><?php endforeach; ?></select></div>
<div class="col-md-2"><label class="form-label">From</label><input type="date" name="start_date" class="form-control" value="<?= e($f['start_date']??'') ?>"></div>
<div class="col-md-2"><label class="form-label">To</label><input type="date" name="end_date" class="form-control" value="<?= e($f['end_date']??'') ?>"></div>
<div class="col-md-2"><label class="form-label">&nbsp;</label><button class="btn btn-primary w-100">Filter</button></div></form></div></div>
<div class="card card-erp"><div class="table-responsive">
<table class="table table-erp datatable mb-0"><thead><tr><th>Date</th><th>User</th><th>Action</th><th>Module</th><th>Description</th><th>IP</th></tr></thead><tbody>
<?php foreach ($logs as $log): ?><tr><td><?= format_date($log['created_at'], 'M d, Y H:i') ?></td><td><?= e($log['user_name']??'System') ?></td>
<td><span class="badge bg-secondary"><?= e($log['action']) ?></span></td><td><?= e($log['module']??'-') ?></td><td class="small"><?= e($log['description']) ?></td><td class="small"><?= e($log['ip_address']??'-') ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<?php if (!empty($pagination)): $basePath='audit'; $queryParams=array_filter($f); \App\Core\View::partial('pagination', compact('pagination','basePath','queryParams')); endif; ?>