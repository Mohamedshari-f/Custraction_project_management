<?php $pageTitle = 'AI Insights'; ?>
<div class="page-header"><h1>AI Insights</h1><p class="text-muted mb-0">Intelligent analysis powered by construction data</p></div>
<div class="row g-3">
<div class="col-md-6"><div class="card card-erp h-100"><div class="card-body">
<h5><i class="bi bi-wallet2 text-primary me-2"></i>Budget Analysis</h5><p class="text-muted small">Analyze budget vs progress alignment for a project.</p>
<form action="" method="GET" id="budgetForm"><select name="project" class="form-select mb-2" onchange="if(this.value) location.href='<?= base_url('ai/budget-analysis') ?>/'+this.value"><?php foreach ($projects as $p): ?><option value="<?= $p['id'] ?>"><?= e($p['project_name']) ?></option><?php endforeach; ?></select></form>
</div></div></div>
<div class="col-md-6"><div class="card card-erp h-100"><div class="card-body">
<h5><i class="bi bi-box-seam text-success me-2"></i>Material Forecast</h5><p class="text-muted small">Predict stock depletion based on usage patterns.</p>
<select class="form-select" onchange="if(this.value) location.href='<?= base_url('ai/material-forecast') ?>/'+this.value"><option value="">Select material</option><?php foreach ($materials as $m): ?><option value="<?= $m['id'] ?>"><?= e($m['material_name']) ?></option><?php endforeach; ?></select>
</div></div></div>
<div class="col-md-6"><div class="card card-erp h-100"><div class="card-body">
<h5><i class="bi bi-clock-history text-warning me-2"></i>Delay Prediction</h5><p class="text-muted small">Predict project delays based on progress trends.</p>
<select class="form-select" onchange="if(this.value) location.href='<?= base_url('ai/delay-prediction') ?>/'+this.value"><option value="">Select project</option><?php foreach ($projects as $p): ?><option value="<?= $p['id'] ?>"><?= e($p['project_name']) ?></option><?php endforeach; ?></select>
</div></div></div>
<div class="col-md-6"><div class="card card-erp h-100"><div class="card-body">
<h5><i class="bi bi-file-text text-info me-2"></i>Weekly Report</h5><p class="text-muted small">Auto-generate weekly project summary.</p>
<select class="form-select" onchange="if(this.value) location.href='<?= base_url('ai/weekly-report') ?>/'+this.value"><option value="">Select project</option><?php foreach ($projects as $p): ?><option value="<?= $p['id'] ?>"><?= e($p['project_name']) ?></option><?php endforeach; ?></select>
</div></div></div>
</div>