<?php $pageTitle = $project['project_name']; ?>
<div class="page-header d-flex justify-content-between align-items-start flex-wrap gap-2">
<div><h1><?= e($project['project_name']) ?></h1><p class="text-muted mb-0"><code><?= e($project['project_code']) ?></code> &middot; <?= e($project['client_name']) ?></p></div>
<div class="btn-group"><?php if (can('projects.manage')): ?><a href="<?= base_url('projects/'.$project['id'].'/edit') ?>" class="btn btn-outline-primary"><i class="bi bi-pencil me-1"></i>Edit</a><?php endif; ?>
<a href="<?= base_url('budgets?project_id='.$project['id']) ?>" class="btn btn-outline-secondary">Budget</a></div>
</div>
<div class="row g-3 mb-4">
<div class="col-md-3"><div class="card card-erp"><div class="card-body"><small class="text-muted">Budget</small><div class="fs-5 fw-bold"><?= format_currency((float)$project['budget']) ?></div></div></div></div>
<div class="col-md-3"><div class="card card-erp"><div class="card-body"><small class="text-muted">Progress</small><div class="fs-5 fw-bold"><?= (float)$project['progress_percentage'] ?>%</div><div class="progress progress-thin mt-1"><div class="progress-bar" style="width:<?= (float)$project['progress_percentage'] ?>%"></div></div></div></div></div>
<div class="col-md-3"><div class="card card-erp"><div class="card-body"><small class="text-muted">Status</small><div><span class="badge bg-primary"><?= e(ucfirst(str_replace('_',' ',$project['status']))) ?></span></div></div></div></div>
<div class="col-md-3"><div class="card card-erp"><div class="card-body"><small class="text-muted">Timeline</small><div class="small"><?= format_date($project['start_date']) ?> — <?= format_date($project['end_date']) ?></div></div></div></div>
</div>
<div class="row g-3">
<div class="col-lg-6"><div class="card card-erp"><div class="card-header bg-transparent"><h6 class="mb-0">Milestones</h6></div><div class="card-body">
<?php if (empty($milestones)): ?><p class="text-muted mb-0">No milestones defined.</p>
<?php else: foreach ($milestones as $m): ?><div class="timeline-item"><strong><?= e($m['title']) ?></strong><br><small class="text-muted">Due: <?= format_date($m['due_date']) ?> — <?= e($m['status'] ?? 'pending') ?></small></div><?php endforeach; endif; ?>
</div></div></div>
<div class="col-lg-6"><div class="card card-erp"><div class="card-header bg-transparent"><h6 class="mb-0">Progress Phases</h6></div><div class="card-body">
<?php foreach ($timeline as $t): ?><div class="mb-3"><div class="d-flex justify-content-between"><span><?= e(ucfirst($t['phase'])) ?></span><span><?= (float)$t['actual_progress'] ?>%</span></div><div class="progress progress-thin"><div class="progress-bar bg-success" style="width:<?= (float)$t['actual_progress'] ?>%"></div></div></div><?php endforeach; ?>
<?php if (empty($timeline)): ?><p class="text-muted mb-0">No progress data yet.</p><?php endif; ?>
</div></div></div>
<div class="col-12"><div class="card card-erp"><div class="card-header bg-transparent"><h6 class="mb-0">Documents</h6></div><div class="table-responsive">
<table class="table table-erp mb-0"><thead><tr><th>Title</th><th>Category</th><th>Uploaded By</th><th>Date</th></tr></thead><tbody>
<?php foreach ($documents as $d): ?><tr><td><?= e($d['title']) ?></td><td><span class="badge bg-secondary"><?= e($d['category']) ?></span></td><td><?= e($d['uploaded_by_name'] ?? '-') ?></td><td><?= format_date($d['created_at']) ?></td></tr><?php endforeach; ?>
<?php if (empty($documents)): ?><tr><td colspan="4" class="text-muted text-center">No documents</td></tr><?php endif; ?>
</tbody></table></div></div></div>
</div>