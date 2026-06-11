<?php $pageTitle = 'Timeline — ' . $project['project_name']; ?>
<div class="page-header d-flex justify-content-between align-items-center">
<div><h1><?= e($project['project_name']) ?></h1><p class="text-muted mb-0">Progress Timeline</p></div>
<a href="<?= base_url('progress?project_id='.$project['id']) ?>" class="btn btn-outline-secondary">Back to Progress</a></div>
<div class="row g-3 mb-4">
<div class="col-md-4"><div class="card card-erp"><div class="card-body"><small class="text-muted">Actual Progress</small><div class="fs-4 fw-bold"><?= (float)($summary['average_actual']??0) ?>%</div></div></div></div>
<div class="col-md-4"><div class="card card-erp"><div class="card-body"><small class="text-muted">Planned Progress</small><div class="fs-4 fw-bold"><?= (float)($summary['average_planned']??0) ?>%</div></div></div></div>
<div class="col-md-4"><div class="card card-erp"><div class="card-body"><small class="text-muted">Project Dates</small><div><?= format_date($project['start_date']) ?> — <?= format_date($project['end_date']) ?></div></div></div></div>
</div>
<div class="row g-3">
<div class="col-lg-7"><div class="card card-erp"><div class="card-header bg-transparent"><h6 class="mb-0">Construction Phases</h6></div><div class="card-body">
<?php foreach ($phases as $p): ?><div class="timeline-item"><div class="d-flex justify-content-between"><strong><?= e(ucfirst($p['phase'])) ?></strong><span><?= (float)$p['actual_progress'] ?>% / <?= (float)$p['planned_progress'] ?>%</span></div>
<div class="progress progress-thin mb-1"><div class="progress-bar" style="width:<?= (float)$p['actual_progress'] ?>%"></div></div>
<small class="text-muted"><?= format_date($p['start_date']) ?> — <?= format_date($p['end_date']) ?></small></div><?php endforeach; ?>
</div></div></div>
<div class="col-lg-5"><div class="card card-erp"><div class="card-header bg-transparent"><h6 class="mb-0">Milestones</h6></div><div class="card-body">
<?php foreach ($milestones as $m): ?><div class="timeline-item"><strong><?= e($m['title']) ?></strong><br><small class="text-muted">Due: <?= format_date($m['due_date']) ?> — <?= e($m['status']??'pending') ?></small></div><?php endforeach; ?>
<?php if (empty($milestones)): ?><p class="text-muted mb-0">No milestones defined.</p><?php endif; ?>
</div></div></div></div>