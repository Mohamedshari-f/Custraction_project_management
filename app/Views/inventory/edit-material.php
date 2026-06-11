<?php $pageTitle = 'Edit Material'; ?>
<div class="page-header"><h1>Edit Material</h1></div>
<div class="card card-erp"><div class="card-body">
<form action="<?= base_url('inventory/materials/'.$material['id']) ?>" method="POST"><?= csrf_field() ?>
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Material Name *</label><input type="text" name="material_name" class="form-control" value="<?= e(old('material_name', $material['material_name'])) ?>" required></div>
<div class="col-md-6"><label class="form-label">Category *</label><input type="text" name="category" class="form-control" value="<?= e(old('category', $material['category'])) ?>" required></div>
<div class="col-md-4"><label class="form-label">Unit *</label><input type="text" name="unit" class="form-control" value="<?= e(old('unit', $material['unit'])) ?>" required></div>
<div class="col-md-4"><label class="form-label">Unit Cost</label><input type="number" step="0.01" name="unit_cost" class="form-control" value="<?= e(old('unit_cost', $material['unit_cost'])) ?>"></div>
<div class="col-md-4"><label class="form-label">Reorder Level</label><input type="number" step="0.01" name="reorder_level" class="form-control" value="<?= e(old('reorder_level', $material['reorder_level'])) ?>"></div>
<div class="col-md-4"><label class="form-label">Current Stock</label><input type="text" class="form-control" value="<?= e($material['quantity'] ?? '0') ?>" disabled></div>
<div class="col-md-4"><label class="form-label">Supplier</label><input type="text" name="supplier" class="form-control" value="<?= e(old('supplier', $material['supplier'] ?? '')) ?>"></div>
<div class="col-md-4"><label class="form-label">Barcode</label><input type="text" name="barcode" class="form-control" value="<?= e(old('barcode', $material['barcode'] ?? '')) ?>"></div>
<div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"><?= e(old('description', $material['description'] ?? '')) ?></textarea></div>
</div>
<div class="mt-4"><button type="submit" class="btn btn-primary">Update Material</button><a href="<?= base_url('inventory') ?>" class="btn btn-outline-secondary ms-2">Cancel</a></div>
</form></div></div>