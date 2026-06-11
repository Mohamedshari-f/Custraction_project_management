<?php $pageTitle = 'Progress Report'; ?>
<div class="page-header d-flex justify-content-between align-items-center">
<div><h1>Progress Report</h1><p class="text-muted mb-0"><?= e($project['project_name']) ?></p></div>
<a href="<?= base_url('reports') ?>" class="btn btn-outline-secondary btn-sm">Back</a></div>
<div class="card card-erp"><div class="table-responsive">
<table class="table table-erp datatable mb-0"><thead><tr><th>Phase</th><th>Planned %</th><th>Actual %</th><th>Variance</th><th>Start</th><th>End</th></tr></thead><tbody>
<?php foreach ($phases as $p): $v = (float)$p['actual_progress'] - (float)$p['planned_progress']; ?>
<tr><td><?= e(ucfirst($p['phase'])) ?></td><td><?= (float)$p['planned_progress'] ?>%</td><td><?= (float)$p['actual_progress'] ?>%</td>
<td class="<?= $v>=0?'text-success':'text-danger' ?>"><?= ($v>=0?'+':'').round($v,1) ?>%</td><td><?= format_date($p['start_date']) ?></td><td><?= format_date($p['end_date']) ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>