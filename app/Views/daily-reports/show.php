<?php $pageTitle = 'Daily Report — ' . format_date($report['report_date']); ?>
<div class="page-header d-flex justify-content-between align-items-center">
<div><h1>Daily Report</h1><p class="text-muted mb-0"><?= e($report['project_name']) ?> — <?= format_date($report['report_date']) ?></p></div>
<div class="btn-group">
<?php if (can('daily-reports.manage')): ?><a href="<?= base_url('daily-reports/'.$report['id'].'/edit') ?>" class="btn btn-outline-secondary"><i class="bi bi-pencil me-1"></i>Edit</a><?php endif; ?>
<a href="<?= base_url('daily-reports/'.$report['id'].'/export') ?>" class="btn btn-outline-primary"><i class="bi bi-file-pdf me-1"></i>Export PDF</a>
</div></div>
<div class="card card-erp mb-3"><div class="card-body">
<div class="row g-3 mb-3"><div class="col-md-4"><strong>Submitted By:</strong> <?= e($report['submitted_by_name']) ?></div><div class="col-md-4"><strong>Weather:</strong> <?= e($report['weather']??'-') ?></div><div class="col-md-4"><strong>Workers Present:</strong> <?= (int)$report['workers_present'] ?></div></div>
<h6>Work Done</h6><p><?= nl2br(e($report['work_done'])) ?></p>
<h6>Issues</h6><p><?= nl2br(e($report['issues']??'-')) ?></p>
<h6>Materials Used</h6><p><?= nl2br(e($report['materials_used']??'-')) ?></p>
<?php if (!empty($report['photos'])): ?><h6>Photos</h6><div class="row g-2"><?php foreach ($report['photos'] as $photo): ?><div class="col-md-3"><img src="<?= base_url('uploads/'.$photo) ?>" class="img-fluid rounded" alt="Site photo"></div><?php endforeach; ?></div><?php endif; ?>
</div></div>