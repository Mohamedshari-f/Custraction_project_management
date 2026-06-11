<?php $pageTitle = 'Record Expense'; ?>
<div class="page-header"><h1>Record Expense</h1></div>
<div class="card card-erp"><div class="card-body">
<form action="<?= base_url('expenses') ?>" method="POST" enctype="multipart/form-data"><?= csrf_field() ?>
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Title *</label><input type="text" name="expense_title" class="form-control" value="<?= e(old('expense_title')) ?>" required></div>
<div class="col-md-6"><label class="form-label">Project *</label><select name="project_id" class="form-select" required><option value="">Select</option><?php foreach ($projects as $p): ?><option value="<?= $p['id'] ?>" <?= old('project_id')==$p['id']?'selected':'' ?>><?= e($p['project_name']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-4"><label class="form-label">Category *</label><select name="category" class="form-select" required><?php foreach ($categories as $c): ?><option value="<?= $c ?>" <?= old('category')===$c?'selected':'' ?>><?= ucfirst(str_replace('_',' ',$c)) ?></option><?php endforeach; ?></select></div>
<div class="col-md-4"><label class="form-label">Amount *</label><input type="number" step="0.01" name="amount" class="form-control" value="<?= e(old('amount')) ?>" required></div>
<div class="col-md-4"><label class="form-label">Date *</label><input type="date" name="expense_date" class="form-control" value="<?= e(old('expense_date', date('Y-m-d'))) ?>" required></div>
<div class="col-md-6"><label class="form-label">Receipt</label><input type="file" name="receipt" class="form-control" accept=".pdf,.jpg,.jpeg,.png"></div>
<div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"><?= e(old('description')) ?></textarea></div>
</div>
<div class="mt-4"><button type="submit" class="btn btn-primary">Save Expense</button><a href="<?= base_url('expenses') ?>" class="btn btn-outline-secondary ms-2">Cancel</a></div>
</form></div></div>