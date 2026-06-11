<?php $pageTitle = 'Forgot Password'; ?>
<h5 class="card-title mb-2 text-center">Reset Password</h5>
<p class="text-muted text-center small mb-4">Enter your email and we'll send reset instructions.</p>
<form action="<?= base_url('forgot-password') ?>" method="POST">
    <?= csrf_field() ?>
    <div class="mb-4">
        <label for="email" class="form-label">Email Address</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" class="form-control" id="email" name="email" value="<?= e(old('email')) ?>" required autofocus>
        </div>
    </div>
    <button type="submit" class="btn btn-primary w-100 mb-3">
        <i class="bi bi-send me-1"></i> Send Reset Link
    </button>
    <a href="<?= base_url('login') ?>" class="btn btn-outline-secondary w-100">
        <i class="bi bi-arrow-left me-1"></i> Back to Login
    </a>
</form>
<?php if ($token = flash('reset_token')): ?>
<div class="alert alert-info mt-3 mb-0 small">
    <strong>Demo reset link:</strong><br>
    <a href="<?= base_url('reset-password/' . e($token)) ?>"><?= base_url('reset-password/' . e($token)) ?></a>
</div>
<?php endif; ?>
