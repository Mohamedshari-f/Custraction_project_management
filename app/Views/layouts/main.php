<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Dashboard') ?> — <?= e(config('app.name')) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="<?= asset('css/app.css') ?>" rel="stylesheet">
    <?= $headExtra ?? '' ?>
</head>
<body>
<?php $user = auth_user(); ?>
<div class="app-wrapper">
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <aside class="app-sidebar" id="appSidebar">
        <a href="<?= base_url('dashboard') ?>" class="brand">
            <i class="bi bi-building"></i>
            <span>Construction ERP</span>
        </a>

        <nav class="sidebar-nav">
            <?php if (can('dashboard.view')): ?>
            <a href="<?= base_url('dashboard') ?>" class="nav-link <?= is_active_route('dashboard') ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <?php endif; ?>

            <div class="nav-section">Operations</div>

            <?php if (can('projects.view')): ?>
            <a href="<?= base_url('projects') ?>" class="nav-link <?= is_active_route('projects') ?>">
                <i class="bi bi-folder2-open"></i> Projects
            </a>
            <?php endif; ?>

            <?php if (can('budgets.view')): ?>
            <a href="<?= base_url('budgets') ?>" class="nav-link <?= is_active_route('budgets') ?>">
                <i class="bi bi-wallet2"></i> Budgets
            </a>
            <?php endif; ?>

            <?php if (can('inventory.view')): ?>
            <a href="<?= base_url('inventory') ?>" class="nav-link <?= is_active_route('inventory') ?>">
                <i class="bi bi-box-seam"></i> Inventory
            </a>
            <?php endif; ?>

            <?php if (can('material-requests.create') || can('material-requests.approve') || can('material-requests.issue')): ?>
            <a href="<?= base_url('material-requests') ?>" class="nav-link <?= is_active_route('material-requests') ?>">
                <i class="bi bi-clipboard-check"></i> Material Requests
            </a>
            <?php endif; ?>

            <?php if (can('workers.view')): ?>
            <a href="<?= base_url('workers') ?>" class="nav-link <?= is_active_route('workers') ?>">
                <i class="bi bi-people"></i> Workers
            </a>
            <?php endif; ?>

            <?php if (can('attendance.view')): ?>
            <a href="<?= base_url('attendance') ?>" class="nav-link <?= is_active_route('attendance') ?>">
                <i class="bi bi-calendar-check"></i> Attendance
            </a>
            <?php endif; ?>

            <?php if (can('payroll.view')): ?>
            <a href="<?= base_url('payroll') ?>" class="nav-link <?= is_active_route('payroll') ?>">
                <i class="bi bi-cash-stack"></i> Payroll
            </a>
            <?php endif; ?>

            <?php if (can('expenses.view')): ?>
            <a href="<?= base_url('expenses') ?>" class="nav-link <?= is_active_route('expenses') ?>">
                <i class="bi bi-receipt"></i> Expenses
            </a>
            <?php endif; ?>

            <?php if (can('contractors.view')): ?>
            <a href="<?= base_url('contractors') ?>" class="nav-link <?= is_active_route('contractors') ?>">
                <i class="bi bi-briefcase"></i> Contractors
            </a>
            <?php endif; ?>

            <?php if (can('daily-reports.view')): ?>
            <a href="<?= base_url('daily-reports') ?>" class="nav-link <?= is_active_route('daily-reports') ?>">
                <i class="bi bi-journal-text"></i> Daily Reports
            </a>
            <?php endif; ?>

            <?php if (can('progress.view')): ?>
            <a href="<?= base_url('progress') ?>" class="nav-link <?= is_active_route('progress') ?>">
                <i class="bi bi-graph-up-arrow"></i> Progress
            </a>
            <?php endif; ?>

            <?php if (can('documents.view')): ?>
            <a href="<?= base_url('documents') ?>" class="nav-link <?= is_active_route('documents') ?>">
                <i class="bi bi-file-earmark-text"></i> Documents
            </a>
            <?php endif; ?>

            <div class="nav-section">Analytics</div>

            <?php if (can('reports.view')): ?>
            <a href="<?= base_url('reports') ?>" class="nav-link <?= is_active_route('reports') ?>">
                <i class="bi bi-bar-chart-line"></i> Reports
            </a>
            <?php endif; ?>

            <?php if (can('ai.use')): ?>
            <a href="<?= base_url('ai') ?>" class="nav-link <?= is_active_route('ai') ?>">
                <i class="bi bi-robot"></i> AI Insights
            </a>
            <?php endif; ?>

            <div class="nav-section">Administration</div>

            <?php if (can('users.manage')): ?>
            <a href="<?= base_url('users') ?>" class="nav-link <?= is_active_route('users') ?>">
                <i class="bi bi-person-gear"></i> Users
            </a>
            <?php endif; ?>

            <?php if (can('roles.manage')): ?>
            <a href="<?= base_url('roles') ?>" class="nav-link <?= is_active_route('roles') ?>">
                <i class="bi bi-shield-lock"></i> Roles
            </a>
            <?php endif; ?>

            <?php if (can('audit.view')): ?>
            <a href="<?= base_url('audit') ?>" class="nav-link <?= is_active_route('audit') ?>">
                <i class="bi bi-clock-history"></i> Audit Logs
            </a>
            <?php endif; ?>

            <a href="<?= base_url('notifications') ?>" class="nav-link <?= is_active_route('notifications') ?>">
                <i class="bi bi-bell"></i> Notifications
            </a>
        </nav>

        <div class="sidebar-footer">
            <button type="button" class="btn btn-outline-light btn-sm w-100" id="themeToggle">
                <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
                <span class="ms-1">Toggle Theme</span>
            </button>
        </div>
    </aside>

    <div class="app-main">
        <header class="app-navbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-link text-body d-lg-none p-0" id="sidebarToggle" type="button">
                    <i class="bi bi-list fs-4"></i>
                </button>
                <span class="text-muted d-none d-md-inline"><?= e($pageTitle ?? 'Dashboard') ?></span>
            </div>

            <div class="d-flex align-items-center gap-2">
                <a href="<?= base_url('notifications') ?>" class="btn btn-link text-body position-relative" title="Notifications">
                    <i class="bi bi-bell fs-5"></i>
                    <span class="badge bg-danger rounded-pill notification-badge d-none" id="notificationBadge"
                          data-url="<?= base_url('api/notifications/unread-count') ?>">0</span>
                </a>

                <div class="dropdown">
                    <button class="btn btn-link text-body dropdown-toggle text-decoration-none d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                        <span class="avatar bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width:36px;height:36px;font-size:0.85rem;">
                            <?= e(strtoupper(substr($user['name'] ?? 'U', 0, 1))) ?>
                        </span>
                        <span class="d-none d-md-inline"><?= e($user['name'] ?? 'User') ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow">
                        <li><h6 class="dropdown-header"><?= e($user['email'] ?? '') ?></h6></li>
                        <li><a class="dropdown-item" href="<?= base_url('profile') ?>"><i class="bi bi-person me-2"></i>Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="<?= base_url('logout') ?>" method="POST">
                                <?= csrf_field() ?>
                                <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="app-content">
            <?php \App\Core\View::partial('alerts'); ?>
            <?= $content ?>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="<?= asset('js/app.js') ?>"></script>
<?= $scriptsExtra ?? '' ?>
</body>
</html>
