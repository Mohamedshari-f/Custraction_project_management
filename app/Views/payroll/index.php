<?php $pageTitle = 'Payroll'; $months = ['','January','February','March','April','May','June','July','August','September','October','November','December']; ?>
<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
<div><h1>Payroll — <?= $months[$month] ?? $month ?> <?= $year ?></h1></div>
<div class="btn-group">
<form method="GET" class="d-flex gap-2"><select name="month" class="form-select form-select-sm"><?php for($m=1;$m<=12;$m++): ?><option value="<?= $m ?>" <?= $month==$m?'selected':'' ?>><?= date('M', mktime(0,0,0,$m,1)) ?></option><?php endfor; ?></select>
<select name="year" class="form-select form-select-sm"><?php for($y=date('Y');$y>=date('Y')-2;$y--): ?><option value="<?= $y ?>" <?= $year==$y?'selected':'' ?>><?= $y ?></option><?php endfor; ?></select><button class="btn btn-sm btn-outline-primary">Go</button></form>
<?php if (can('payroll.manage')): ?><form action="<?= base_url('payroll/generate') ?>" method="POST" class="ms-2"><?= csrf_field() ?><input type="hidden" name="month" value="<?= $month ?>"><input type="hidden" name="year" value="<?= $year ?>"><button class="btn btn-sm btn-primary">Generate Payroll</button></form><?php endif; ?>
</div></div>
<?php if (!empty($summary)): ?><div class="row g-3 mb-4">
<div class="col-md-3"><div class="card card-erp"><div class="card-body"><small class="text-muted">Total Net</small><div class="fs-5 fw-bold"><?= format_currency((float)($summary['total_net']??0)) ?></div></div></div></div>
<div class="col-md-3"><div class="card card-erp"><div class="card-body"><small class="text-muted">Records</small><div class="fs-5 fw-bold"><?= (int)($summary['total_records']??count($records)) ?></div></div></div></div>
</div><?php endif; ?>
<div class="card card-erp"><div class="table-responsive">
<table class="table table-erp datatable mb-0"><thead><tr><th>Employee</th><th>Position</th><th>Basic</th><th>Overtime</th><th>Bonuses</th><th>Deductions</th><th>Net</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($records as $r): ?><tr><td><?= e($r['full_name']) ?></td><td><?= e($r['position']??'-') ?></td><td><?= format_currency((float)$r['basic_salary']) ?></td><td><?= format_currency((float)$r['overtime']) ?></td><td><?= format_currency((float)$r['bonuses']) ?></td><td><?= format_currency((float)$r['deductions']) ?></td><td class="fw-bold"><?= format_currency((float)$r['net_salary']) ?></td>
<td><span class="badge bg-<?= match($r['status']){'processed'=>'success','draft'=>'warning',default=>'secondary'} ?>"><?= e($r['status']) ?></span></td>
<td><div class="btn-group btn-group-sm"><a href="<?= base_url('payroll/'.$r['id'].'/payslip') ?>" class="btn btn-outline-primary"><i class="bi bi-receipt"></i></a>
<?php if ($r['status']==='draft' && can('payroll.manage')): ?><form action="<?= base_url('payroll/'.$r['id'].'/process') ?>" method="POST" class="d-inline"><?= csrf_field() ?><button class="btn btn-outline-success"><i class="bi bi-check-lg"></i></button></form><?php endif; ?>
</div></td></tr><?php endforeach; ?>
</tbody></table></div></div>