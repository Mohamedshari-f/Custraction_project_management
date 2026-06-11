<?php $pageTitle = 'Project Progress'; ?>
<div class="page-header"><h1>Project Progress</h1></div>
<div class="card card-erp mb-3"><div class="card-body"><form method="GET"><div class="row g-2"><div class="col-md-6"><select name="project_id" class="form-select" onchange="this.form.submit()"><option value="">Select project</option><?php foreach ($projects as $p): ?><option value="<?= $p['id'] ?>" <?= ($projectId??0)==$p['id']?'selected':'' ?>><?= e($p['project_name']) ?></option><?php endforeach; ?></select></div>
<?php if ($projectId): ?><div class="col-md-3"><a href="<?= base_url('progress/'.$projectId.'/timeline') ?>" class="btn btn-outline-primary">View Timeline</a></div><?php endif; ?></div></form></div></div>
<?php if ($summary): ?>
<div class="row g-3 mb-4">
<div class="col-md-4"><div class="card card-erp"><div class="card-body"><small class="text-muted">Overall Actual</small><div class="fs-4 fw-bold"><?= (float)$summary['average_actual'] ?>%</div></div></div></div>
<div class="col-md-4"><div class="card card-erp"><div class="card-body"><small class="text-muted">Overall Planned</small><div class="fs-4 fw-bold"><?= (float)$summary['average_planned'] ?>%</div></div></div></div>
<div class="col-md-4"><div class="card card-erp"><div class="card-body"><small class="text-muted">Variance</small><div class="fs-4 fw-bold text-<?= ($summary['variance']??0)>=0?'success':'danger' ?>"><?= ($summary['variance']??0)>=0?'+':'' ?><?= round($summary['variance']??0,1) ?>%</div></div></div></div>
</div>
<div class="card card-erp"><div class="table-responsive">
<table class="table table-erp mb-0"><thead><tr><th>Phase</th><th>Planned</th><th>Actual</th><th>Progress</th><?php if (can('progress.manage')): ?><th>Update</th><?php endif; ?></tr></thead><tbody>
<?php foreach ($phaseList as $phase): $p = null; foreach ($phases as $ph) { if ($ph['phase']===$phase) { $p=$ph; break; } } $actual = (float)($p['actual_progress']??0); $planned = (float)($p['planned_progress']??0); ?>
<tr><td><?= e(ucfirst($phase)) ?></td><td><?= $planned ?>%</td><td><?= $actual ?>%</td>
<td><div class="progress progress-thin" style="min-width:120px"><div class="progress-bar bg-success" style="width:<?= $actual ?>%"></div></div></td>
<?php if (can('progress.manage')): ?><td><button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#phaseModal<?= $phase ?>"><i class="bi bi-pencil"></i></button></td><?php endif; ?></tr>
<?php endforeach; ?>
</tbody></table></div></div>
<?php if (can('progress.manage')): foreach ($phaseList as $phase): $p = null; foreach ($phases as $ph) { if ($ph['phase']===$phase) { $p=$ph; break; } } ?>
<div class="modal fade" id="phaseModal<?= $phase ?>" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
<form action="<?= base_url('progress/update') ?>" method="POST"><?= csrf_field() ?><input type="hidden" name="project_id" value="<?= (int)$projectId ?>"><input type="hidden" name="phase" value="<?= $phase ?>">
<div class="modal-header"><h5 class="modal-title">Update <?= e(ucfirst($phase)) ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
<div class="modal-body">
<div class="mb-3"><label class="form-label">Planned Progress %</label><input type="number" step="0.1" name="planned_progress" class="form-control" value="<?= (float)($p['planned_progress']??0) ?>"></div>
<div class="mb-3"><label class="form-label">Actual Progress %</label><input type="number" step="0.1" name="actual_progress" class="form-control" value="<?= (float)($p['actual_progress']??0) ?>"></div>
<div class="mb-3"><label class="form-label">Notes</label><textarea name="notes" class="form-control"><?= e($p['notes']??'') ?></textarea></div>
</div><div class="modal-footer"><button type="submit" class="btn btn-primary">Save</button></div></form></div></div></div>
<?php endforeach; endif; ?>
<?php else: ?><div class="alert alert-info">Select a project to view progress tracking.</div><?php endif; ?>