<?php $pageTitle = 'Material Request #' . ($request['id'] ?? ''); $r = $request ?? []; $badge = fn($s)=>match($s){'pending'=>'warning','approved'=>'success','rejected'=>'danger','issued'=>'info',default=>'secondary'}; ?>
<div class="page-header d-flex justify-content-between align-items-center">
<div><h1>Request #<?= e($r['id'] ?? '') ?></h1><span class="badge bg-<?= $badge($r['status']??'pending') ?>"><?= e(ucfirst($r['status']??'pending')) ?></span></div>
<a href="<?= base_url('material-requests') ?>" class="btn btn-outline-secondary">Back</a></div>
<div class="card card-erp"><div class="card-body">
<div class="row g-3">
<div class="col-md-6"><strong>Project:</strong> <?= e($r['project_name']??'-') ?></div>
<div class="col-md-6"><strong>Material:</strong> <?= e($r['material_name']??'-') ?></div>
<div class="col-md-4"><strong>Quantity:</strong> <?= e($r['quantity']??'-') ?></div>
<div class="col-md-4"><strong>Date:</strong> <?= format_date($r['request_date']??null) ?></div>
<div class="col-md-4"><strong>Requested By:</strong> <?= e($r['requested_by_name']??'-') ?></div>
<div class="col-12"><strong>Purpose:</strong><p class="mb-0"><?= e($r['purpose']??'-') ?></p></div>
<?php if (!empty($r['rejection_reason'])): ?><div class="col-12"><strong>Rejection Reason:</strong><p class="text-danger mb-0"><?= e($r['rejection_reason']) ?></p></div><?php endif; ?>
</div></div></div>