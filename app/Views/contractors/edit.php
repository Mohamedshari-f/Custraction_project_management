<?php $pageTitle = 'Edit Contractor'; ?>
<div class="page-header"><h1>Edit Contractor</h1></div>
<div class="card card-erp"><div class="card-body">
<form action="<?= base_url('contractors/'.$contractor['id']) ?>" method="POST"><?= csrf_field() ?>
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Contractor Name *</label><input type="text" name="contractor_name" class="form-control" value="<?= e(old('contractor_name',$contractor['contractor_name'])) ?>" required></div>
<div class="col-md-6"><label class="form-label">Contact Person</label><input type="text" name="contact_person" class="form-control" value="<?= e(old('contact_person',$contractor['contact_person']??'')) ?>"></div>
<div class="col-md-4"><label class="form-label">Contract Type *</label><select name="contract_type" class="form-select"><?php foreach ($contractTypes as $t): ?><option value="<?= $t ?>" <?= (old('contract_type',$contractor['contract_type'])===$t)?'selected':'' ?>><?= ucfirst($t) ?></option><?php endforeach; ?></select></div>
<div class="col-md-4"><label class="form-label">Project</label><select name="project_id" class="form-select"><option value="">None</option><?php foreach ($projects as $p): ?><option value="<?= $p['id'] ?>" <?= (old('project_id',$contractor['project_id']??'')==$p['id'])?'selected':'' ?>><?= e($p['project_name']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-4"><label class="form-label">Status</label><select name="status" class="form-select"><?php foreach ($statuses as $s): ?><option value="<?= $s ?>" <?= (old('status',$contractor['status'])===$s)?'selected':'' ?>><?= ucfirst($s) ?></option><?php endforeach; ?></select></div>
<div class="col-md-4"><label class="form-label">Contract Amount *</label><input type="number" step="0.01" name="contract_amount" class="form-control" value="<?= e(old('contract_amount',$contractor['contract_amount'])) ?>" required></div>
<div class="col-md-4"><label class="form-label">Progress %</label><input type="number" step="0.1" name="progress" class="form-control" value="<?= e(old('progress',$contractor['progress'])) ?>"></div>
<div class="col-md-4"><label class="form-label">Start Date *</label><input type="date" name="start_date" class="form-control" value="<?= e(old('start_date',$contractor['start_date'])) ?>" required></div>
<div class="col-md-4"><label class="form-label">End Date *</label><input type="date" name="end_date" class="form-control" value="<?= e(old('end_date',$contractor['end_date'])) ?>" required></div>
<div class="col-12"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="2"><?= e(old('notes',$contractor['notes']??'')) ?></textarea></div>
</div>
<div class="mt-4"><button type="submit" class="btn btn-primary">Update</button><a href="<?= base_url('contractors/'.$contractor['id']) ?>" class="btn btn-outline-secondary ms-2">Cancel</a></div>
</form></div></div>