<?php $pageTitle = 'Attendance'; ?>
<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
<div><h1>Attendance</h1><p class="text-muted mb-0">Record daily worker attendance</p></div>
<a href="<?= base_url('attendance/monthly-report') ?>" class="btn btn-outline-secondary">Monthly Report</a></div>
<div class="card card-erp mb-3"><div class="card-body"><form method="GET" class="row g-2 align-items-end">
<div class="col-md-3"><label class="form-label">Date</label><input type="date" name="date" class="form-control" value="<?= e($date) ?>"></div>
<div class="col-md-4"><label class="form-label">Project</label><select name="project_id" class="form-select"><option value="">All</option><?php foreach ($projects as $p): ?><option value="<?= $p['id'] ?>" <?= ($projectId??'')==$p['id']?'selected':'' ?>><?= e($p['project_name']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-2"><button class="btn btn-outline-primary w-100">View</button></div></form></div></div>
<?php if (can('attendance.manage')): ?>
<div class="card card-erp mb-3"><div class="card-header bg-transparent"><h6 class="mb-0">Record Attendance</h6></div><div class="card-body">
<form action="<?= base_url('attendance') ?>" method="POST"><?= csrf_field() ?>
<div class="row g-2">
<div class="col-md-3"><select name="worker_id" class="form-select" required><option value="">Worker</option><?php foreach ($workers as $wk): ?><option value="<?= $wk['id'] ?>"><?= e($wk['full_name']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-2"><input type="date" name="attendance_date" class="form-control" value="<?= e($date) ?>"></div>
<div class="col-md-2"><select name="status" class="form-select" required><?php foreach ($statuses as $st): ?><option value="<?= $st ?>"><?= ucfirst(str_replace('_',' ',$st)) ?></option><?php endforeach; ?></select></div>
<div class="col-md-2"><input type="time" name="check_in" class="form-control" placeholder="Check in"></div>
<div class="col-md-2"><input type="time" name="check_out" class="form-control" placeholder="Check out"></div>
<div class="col-md-1"><button class="btn btn-primary w-100">Save</button></div></div></form></div></div>
<?php endif; ?>
<div class="card card-erp"><div class="table-responsive">
<table class="table table-erp datatable mb-0"><thead><tr><th>Worker</th><th>Project</th><th>Status</th><th>Check In</th><th>Check Out</th><th>Notes</th></tr></thead><tbody>
<?php foreach ($records as $r): ?><tr><td><?= e($r['full_name']??$r['worker_id']) ?></td><td><?= e($r['project_name']??'-') ?></td>
<td><span class="badge bg-<?= match($r['status']){'present'=>'success','absent'=>'danger','late'=>'warning','half_day'=>'info',default=>'secondary'} ?>"><?= e($r['status']) ?></span></td>
<td><?= e($r['check_in']??'-') ?></td><td><?= e($r['check_out']??'-') ?></td><td><?= e($r['notes']??'-') ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>