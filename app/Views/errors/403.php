<?php $pageTitle = 'Access Denied'; ?>
<div class="text-center py-5">
    <h1 class="display-1 fw-bold text-danger">403</h1>
    <h2 class="h4 mb-3">Access Denied</h2>
    <p class="text-muted mb-4">You don't have permission to access this resource.</p>
    <div class="d-flex gap-2 justify-content-center">
        <a href="<?= base_url('dashboard') ?>" class="btn btn-primary">
            <i class="bi bi-house me-1"></i> Dashboard
        </a>
        <button type="button" class="btn btn-outline-secondary" onclick="history.back()">
            <i class="bi bi-arrow-left me-1"></i> Go Back
        </button>
    </div>
</div>
