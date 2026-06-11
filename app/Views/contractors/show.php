<?php $pageTitle = $contractor['contractor_name']; ?>
<div class="page-header d-flex justify-content-between align-items-center">
<div><h1><?= e($contractor['contractor_name']) ?></h1><span class="badge bg-primary"><?= e(ucfirst($contractor['contract_type'])) ?></span></div>
<?php if (can('contractors.manage')): ?><a href="<?= base_url('contractors/'.$contractor['id'].'/edit') ?>" class="btn btn-outline-primary">Edit</a><?php endif; ?>
</div>
<div class="row g-3 mb-4">
<div class="col-md-3"><div class="card card-erp"><div class="card-body"><small class="text-muted">Contract Amount</small><div class="fw-bold"><?= format_currency((float)$contractor['contract_amount']) ?></div></div></div></div>
<div class="col-md-3"><div class="card card-erp"><div class="card-body"><small class="text-muted">Paid</small><div class="fw-bold text-success"><?= format_currency((float)($contractor['paid_amount']??0)) ?></div></div></div></div>
<div class="col-md-3"><div class="card card-erp"><div class="card-body"><small class="text-muted">Progress</small><div class="fw-bold"><?= (float)$contractor['progress'] ?>%</div><div class="progress progress-thin mt-1"><div class="progress-bar" style="width:<?= (float)$contractor['progress'] ?>%"></div></div></div></div></div>
<div class="col-md-3"><div class="card card-erp"><div class="card-body"><small class="text-muted">Project</small><div><?= e($project['project_name']??'-') ?></div></div></div></div>
</div>
<div class="row g-3">
<div class="col-lg-6"><div class="card card-erp"><div class="card-header bg-transparent"><h6 class="mb-0">Payment History</h6></div><div class="table-responsive">
<table class="table table-erp mb-0"><thead><tr><th>Date</th><th>Amount</th><th>Method</th><th>Reference</th></tr></thead><tbody>
<?php foreach ($contractor['payments']??[] as $pay): ?><tr><td><?= format_date($pay['payment_date']) ?></td><td><?= format_currency((float)$pay['amount']) ?></td><td><?= e($pay['payment_method']??'-') ?></td><td><?= e($pay['reference_no']??'-') ?></td></tr><?php endforeach; ?>
<?php if (empty($contractor['payments'])): ?><tr><td colspan="4" class="text-muted text-center">No payments recorded</td></tr><?php endif; ?>
</tbody></table></div></div></div>
<?php if (can('contractors.manage')): ?>
<div class="col-lg-6"><div class="card card-erp"><div class="card-header bg-transparent"><h6 class="mb-0">Record Payment</h6></div><div class="card-body">
<form action="<?= base_url('contractors/'.$contractor['id'].'/payments') ?>" method="POST"><?= csrf_field() ?>
<div class="mb-3"><label class="form-label">Amount</label><input type="number" step="0.01" name="amount" class="form-control" required></div>
<div class="mb-3"><label class="form-label">Payment Date</label><input type="date" name="payment_date" class="form-control" value="<?= date('Y-m-d') ?>"></div>
<div class="mb-3"><label class="form-label">Method</label><input type="text" name="payment_method" class="form-control" placeholder="Bank transfer, cash..."></div>
<div class="mb-3"><label class="form-label">Reference No</label><input type="text" name="reference_no" class="form-control"></div>
<button type="submit" class="btn btn-primary">Record Payment</button></form></div></div></div>
<?php endif; ?>
</div>