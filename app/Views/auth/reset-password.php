<?php $pageTitle = 'Reset Password'; ?>
<h5 class="card-title mb-2 text-center">Set New Password</h5>
<p class="text-muted text-center small mb-4">Choose a strong password for your account.</p>
<form action="<?= base_url('reset-password/' . e($token)) ?>" method="POST">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label for="password" class="form-label">New Password</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" class="form-control" id="password" name="password" required minlength="8">
        </div>
    </div>
    <div class="mb-4">
        <label for="password_confirmation" class="form-label">Confirm Password</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
        </div>
    </div>
    <button type="submit" class="btn btn-primary w-100 mb-3">
        <i class="bi bi-check-lg me-1"></i> Reset Password
    </button>
    <a href="<?= base_url('login') ?>" class="btn btn-outline-secondary w-100">
        <i class="bi bi-arrow-left me-1"></i> Back to Login
    </a>
</form>
