<?php $pageTitle = $worker['full_name']; ?>
<div class="page-header d-flex justify-content-between align-items-center">
<div><h1><?= e($worker['full_name']) ?></h1><p class="text-muted mb-0"><code><?= e($worker['employee_id']) ?></code> &middot; <?= e(ucfirst($worker['position'])) ?></p></div>
<?php if (can('workers.manage')): ?><a href="<?= base_url('workers/'.$worker['id'].'/edit') ?>" class="btn btn-outline-primary"><i class="bi bi-pencil me-1"></i>Edit</a><?php endif; ?>
</div>
<div class="row g-3 mb-4">
<div class="col-md-3"><div class="card card-erp"><div class="card-body"><small class="text-muted">Project</small><div><?= e($worker['project_name']??'Unassigned') ?></div></div></div></div>
<div class="col-md-3"><div class="card card-erp"><div class="card-body"><small class="text-muted">Salary</small><div class="fw-bold"><?= format_currency((float)$worker['salary']) ?></div></div></div></div>
<div class="col-md-3"><div class="card card-erp"><div class="card-body"><small class="text-muted">Phone</small><div><?= e($worker['phone']??'-') ?></div></div></div></div>
<div class="col-md-3"><div class="card card-erp"><div class="card-body"><small class="text-muted">Hired</small><div><?= format_date($worker['hire_date']) ?></div></div></div></div>
</div>
<div class="row g-3">
<div class="col-lg-6"><div class="card card-erp"><div class="card-header bg-transparent"><h6 class="mb-0">Recent Attendance</h6></div><div class="table-responsive">
<table class="table table-erp mb-0"><thead><tr><th>Date</th><th>Status</th></tr></thead><tbody>
<?php foreach ($attendance as $a): ?><tr><td><?= format_date($a['attendance_date']) ?></td><td><span class="badge bg-<?= match($a['status']){'present'=>'success','absent'=>'danger','late'=>'warning',default=>'secondary'} ?>"><?= e($a['status']) ?></span></td></tr><?php endforeach; ?>
</tbody></table></div></div></div>
<div class="col-lg-6"><div class="card card-erp"><div class="card-header bg-transparent"><h6 class="mb-0">Employment History</h6></div><div class="card-body">
<?php foreach ($history as $h): ?><div class="timeline-item"><strong><?= e(ucfirst(str_replace('_',' ',$h['event_type']))) ?></strong><br><small><?= e($h['description']) ?> — <?= format_date($h['created_at']) ?></small></div><?php endforeach; ?>
</div></div></div></div>