<?php $pageTitle = 'Monthly Attendance Report'; ?>
<div class="page-header"><h1>Monthly Attendance Report</h1></div>
<div class="card card-erp mb-3"><div class="card-body"><form method="GET" class="row g-2 align-items-end">
<div class="col-md-2"><select name="month" class="form-select"><?php for($m=1;$m<=12;$m++): ?><option value="<?= $m ?>" <?= $month==$m?'selected':'' ?>><?= date('F', mktime(0,0,0,$m,1)) ?></option><?php endfor; ?></select></div>
<div class="col-md-2"><select name="year" class="form-select"><?php for($y=date('Y');$y>=date('Y')-2;$y--): ?><option value="<?= $y ?>" <?= $year==$y?'selected':'' ?>><?= $y ?></option><?php endfor; ?></select></div>
<div class="col-md-4"><select name="project_id" class="form-select"><option value="">All Projects</option><?php foreach ($projects as $p): ?><option value="<?= $p['id'] ?>" <?= ($projectId??'')==$p['id']?'selected':'' ?>><?= e($p['project_name']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-2"><button class="btn btn-primary w-100">Generate</button></div></form></div></div>
<?php if (!empty($summary)): ?>
<div class="row g-3 mb-4"><?php foreach ($summary as $k=>$v): if(is_array($v)) continue; ?><div class="col-md-2"><div class="card card-erp"><div class="card-body text-center"><small class="text-muted"><?= e(ucfirst(str_replace('_',' ',$k))) ?></small><div class="fs-5 fw-bold"><?= e($v) ?></div></div></div></div><?php endforeach; ?></div>
<?php endif; ?>
<div class="card card-erp"><div class="table-responsive">
<table class="table table-erp datatable mb-0"><thead><tr><th>Employee ID</th><th>Name</th><th>Position</th><th>Present</th><th>Absent</th><th>Late</th><th>Half Day</th></tr></thead><tbody>
<?php foreach ($report as $r): ?><tr><td><?= e($r['employee_id']) ?></td><td><?= e($r['full_name']) ?></td><td><?= e($r['position']) ?></td><td><?= (int)$r['present_days'] ?></td><td><?= (int)$r['absent_days'] ?></td><td><?= (int)$r['late_days'] ?></td><td><?= (int)$r['half_days'] ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>