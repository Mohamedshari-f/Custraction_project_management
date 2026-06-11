<?php
$pageTitle = 'Dashboard';

$statusColors = [
    'planning' => 'secondary', 'active' => 'success', 'on_hold' => 'warning',
    'completed' => 'primary', 'cancelled' => 'danger',
    'pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger', 'issued' => 'info',
];
$badge = fn($s) => $statusColors[$s] ?? 'secondary';
?>
<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h1>Dashboard</h1>
        <p class="text-muted mb-0">Overview of your construction operations</p>
    </div>
    <span class="text-muted small"><i class="bi bi-calendar3 me-1"></i><?= format_date(date('Y-m-d'), 'l, M d, Y') ?></span>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-folder2-open"></i></div>
                <div>
                    <div class="text-muted small">Total Projects</div>
                    <div class="fs-4 fw-bold"><?= (int) $stats['total_projects'] ?></div>
                    <small class="text-success"><?= (int) $stats['active_projects'] ?> active</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-exclamation-triangle"></i></div>
                <div>
                    <div class="text-muted small">Delayed Projects</div>
                    <div class="fs-4 fw-bold"><?= (int) $stats['delayed_projects'] ?></div>
                    <small class="text-muted"><?= (int) $stats['completed_projects'] ?> completed</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-info bg-opacity-10 text-info"><i class="bi bi-clipboard-check"></i></div>
                <div>
                    <div class="text-muted small">Pending Requests</div>
                    <div class="fs-4 fw-bold"><?= (int) $stats['pending_requests'] ?></div>
                    <small class="text-muted"><?= (int) $stats['low_stock_items'] ?> low stock items</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-wallet2"></i></div>
                <div>
                    <div class="text-muted small">Total Budget</div>
                    <div class="fs-5 fw-bold"><?= format_currency((float) ($stats['total_budget'] ?? 0)) ?></div>
                    <small class="text-muted">Expenses: <?= format_currency((float) $stats['total_expenses']) ?></small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-secondary bg-opacity-10 text-secondary"><i class="bi bi-people"></i></div>
                <div>
                    <div class="text-muted small">Total Workers</div>
                    <div class="fs-4 fw-bold"><?= (int) ($stats['total_workers'] ?? 0) ?></div>
                    <small class="text-muted">Active employees</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-danger bg-opacity-10 text-danger"><i class="bi bi-box-seam"></i></div>
                <div>
                    <div class="text-muted small">Low Stock Alerts</div>
                    <div class="fs-4 fw-bold"><?= (int) $stats['low_stock_items'] ?></div>
                    <small class="text-muted">Value: <?= format_currency((float) $stats['inventory_value']) ?></small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card card-erp h-100">
            <div class="card-header bg-transparent"><h6 class="mb-0">Monthly Expenses</h6></div>
            <div class="card-body"><div class="chart-container"><canvas id="expensesChart"></canvas></div></div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card card-erp h-100">
            <div class="card-header bg-transparent"><h6 class="mb-0">Project Status</h6></div>
            <div class="card-body"><div class="chart-container"><canvas id="statusChart"></canvas></div></div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card card-erp h-100">
            <div class="card-header bg-transparent"><h6 class="mb-0">Budget Utilization (Active Projects)</h6></div>
            <div class="card-body"><div class="chart-container"><canvas id="budgetChart"></canvas></div></div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card card-erp h-100">
            <div class="card-header bg-transparent"><h6 class="mb-0">Attendance Trend (30 Days)</h6></div>
            <div class="card-body"><div class="chart-container"><canvas id="attendanceChart"></canvas></div></div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card card-erp h-100">
            <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Recent Projects</h6>
                <a href="<?= base_url('projects') ?>" class="small">View all</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover table-erp mb-0">
                    <thead><tr><th>Project</th><th>Status</th><th>Progress</th></tr></thead>
                    <tbody>
                    <?php foreach ($recentProjects as $p): ?>
                    <tr>
                        <td><a href="<?= base_url('projects/' . $p['id']) ?>"><?= e($p['project_name']) ?></a></td>
                        <td><span class="badge bg-<?= $badge($p['status']) ?>"><?= e(ucfirst($p['status'])) ?></span></td>
                        <td><?= (float) $p['progress_percentage'] ?>%</td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($recentProjects)): ?><tr><td colspan="3" class="text-muted text-center">No projects yet</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card card-erp h-100">
            <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Recent Expenses</h6>
                <a href="<?= base_url('expenses') ?>" class="small">View all</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover table-erp mb-0">
                    <thead><tr><th>Title</th><th>Project</th><th>Amount</th></tr></thead>
                    <tbody>
                    <?php foreach ($recentExpenses as $e): ?>
                    <tr>
                        <td><?= e($e['expense_title']) ?></td>
                        <td class="small"><?= e($e['project_name'] ?? '-') ?></td>
                        <td><?= format_currency((float) $e['amount']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($recentExpenses)): ?><tr><td colspan="3" class="text-muted text-center">No expenses yet</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card card-erp h-100">
            <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Pending Material Requests</h6>
                <a href="<?= base_url('material-requests') ?>" class="small">View all</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover table-erp mb-0">
                    <thead><tr><th>Material</th><th>Qty</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php foreach ($pendingRequests as $r): ?>
                    <tr>
                        <td><?= e($r['material_name'] ?? 'Material #' . $r['material_id']) ?></td>
                        <td><?= e($r['quantity'] ?? '') ?></td>
                        <td><span class="badge bg-warning">Pending</span></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($pendingRequests)): ?><tr><td colspan="3" class="text-muted text-center">No pending requests</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
$apiUrl = base_url('api/dashboard/stats');
$scriptsExtra = <<<HTML
<script>
document.addEventListener('DOMContentLoaded', function () {
    fetch('{$apiUrl}')
        .then(r => r.json())
        .then(data => {
            const chartDefaults = { responsive: true, maintainAspectRatio: false };
            const colors = ['#2563eb','#16a34a','#dc2626','#ca8a04','#9333ea','#0891b2'];

            new Chart(document.getElementById('expensesChart'), {
                type: 'line',
                data: {
                    labels: (data.monthly_expenses || []).map(r => r.month),
                    datasets: [{ label: 'Expenses', data: (data.monthly_expenses || []).map(r => r.total),
                        borderColor: '#2563eb', backgroundColor: 'rgba(37,99,235,0.1)', fill: true, tension: 0.3 }]
                },
                options: { ...chartDefaults, plugins: { legend: { display: false } } }
            });

            new Chart(document.getElementById('statusChart'), {
                type: 'doughnut',
                data: {
                    labels: (data.project_status || []).map(r => r.status),
                    datasets: [{ data: (data.project_status || []).map(r => r.count), backgroundColor: colors }]
                },
                options: chartDefaults
            });

            new Chart(document.getElementById('budgetChart'), {
                type: 'bar',
                data: {
                    labels: (data.budget_utilization || []).map(r => r.project_name),
                    datasets: [
                        { label: 'Allocated', data: (data.budget_utilization || []).map(r => r.allocated), backgroundColor: '#93c5fd' },
                        { label: 'Spent', data: (data.budget_utilization || []).map(r => r.spent), backgroundColor: '#2563eb' }
                    ]
                },
                options: { ...chartDefaults, scales: { x: { ticks: { maxRotation: 45 } } } }
            });

            new Chart(document.getElementById('attendanceChart'), {
                type: 'line',
                data: {
                    labels: (data.attendance_trend || []).map(r => r.date),
                    datasets: [
                        { label: 'Present', data: (data.attendance_trend || []).map(r => r.present), borderColor: '#16a34a', tension: 0.3 },
                        { label: 'Absent', data: (data.attendance_trend || []).map(r => r.absent), borderColor: '#dc2626', tension: 0.3 }
                    ]
                },
                options: chartDefaults
            });
        })
        .catch(console.error);
});
</script>
HTML;
?>
