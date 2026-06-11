<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Sign In') ?> — <?= e(config('app.name')) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= asset('css/app.css') ?>" rel="stylesheet">
</head>
<body>
<div class="auth-wrapper">
    <div class="w-100" style="max-width: 420px;">
        <div class="text-center mb-4">
            <a href="<?= base_url('login') ?>" class="text-white text-decoration-none">
                <i class="bi bi-building fs-1"></i>
                <h4 class="text-white mt-2 mb-0">Construction ERP</h4>
                <small class="text-white-50">Project Management System</small>
            </a>
        </div>
        <div class="card auth-card">
            <div class="card-body p-4">
                <?php \App\Core\View::partial('alerts'); ?>
                <?= $content ?>
            </div>
        </div>
        <p class="text-center text-white-50 small mt-3 mb-0">&copy; <?= date('Y') ?> <?= e(config('app.name')) ?></p>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
