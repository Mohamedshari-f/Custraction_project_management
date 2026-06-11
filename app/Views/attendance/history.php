<?php $pageTitle = 'Attendance History — ' . $worker['full_name']; ?>
<div class="page-header d-flex justify-content-between align-items-center">
<div><h1><?= e($worker['full_name']) ?></h1><p class="text-muted mb-0"><?= e($worker['employee_id']) ?></p></div>
<form method="GET" class="d-flex gap-2"><select name="month" class="form-select form-select-sm"><?php for($m=1;$m<=12;$m++): ?><option value="<?= $m ?>" <?= $month==$m?'selected':'' ?>><?= date('F', mktime(0,0,0,$m,1)) ?></option><?php endfor; ?></select>
<select name="year" class="form-select form-select-sm"><?php for($y=date('Y');$y>=date('Y')-2;$y--): ?><option value="<?= $y ?>" <?= $year==$y?'selected':'' ?>><?= $y ?></option><?php endfor; ?></select>
<button class="btn btn-sm btn-outline-primary">Go</button></form></div>
<div class="card card-erp"><div class="table-responsive">
<table class="table table-erp datatable mb-0"><thead><tr><th>Date</th><th>Project</th><th>Status</th><th>Check In</th><th>Check Out</th></tr></thead><tbody>
<?php foreach ($records as $r): ?><tr><td><?= format_date($r['attendance_date']) ?></td><td><?= e($r['project_name']??'-') ?></td><td><span class="badge bg-secondary"><?= e($r['status']) ?></span></td><td><?= e($r['check_in']??'-') ?></td><td><?= e($r['check_out']??'-') ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>