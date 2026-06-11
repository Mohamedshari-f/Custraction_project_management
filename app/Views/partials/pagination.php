<?php
/** @var array|null $pagination */
/** @var string $basePath Base URL path without query string */
/** @var array $queryParams Additional query params to preserve */

if (empty($pagination) || ($pagination['total_pages'] ?? 1) <= 1) {
    return;
}

$page = (int) ($pagination['page'] ?? 1);
$totalPages = (int) ($pagination['total_pages'] ?? 1);
$total = (int) ($pagination['total'] ?? 0);
$basePath = $basePath ?? '';
$queryParams = $queryParams ?? [];

$buildUrl = function (int $p) use ($basePath, $queryParams): string {
    $params = array_merge($queryParams, ['page' => $p]);
    $params = array_filter($params, fn($v) => $v !== '' && $v !== null);
    $qs = http_build_query($params);
    return base_url($basePath . ($qs ? '?' . $qs : ''));
};
?>
<nav aria-label="Page navigation" class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
    <small class="text-muted">
        Showing page <?= $page ?> of <?= $totalPages ?> (<?= number_format($total) ?> total)
    </small>
    <ul class="pagination pagination-sm mb-0">
        <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= e($buildUrl(max(1, $page - 1))) ?>" aria-label="Previous">
                <span aria-hidden="true">&laquo;</span>
            </a>
        </li>
        <?php
        $start = max(1, $page - 2);
        $end = min($totalPages, $page + 2);
        for ($i = $start; $i <= $end; $i++):
        ?>
        <li class="page-item <?= $i === $page ? 'active' : '' ?>">
            <a class="page-link" href="<?= e($buildUrl($i)) ?>"><?= $i ?></a>
        </li>
        <?php endfor; ?>
        <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= e($buildUrl(min($totalPages, $page + 1))) ?>" aria-label="Next">
                <span aria-hidden="true">&raquo;</span>
            </a>
        </li>
    </ul>
</nav>
