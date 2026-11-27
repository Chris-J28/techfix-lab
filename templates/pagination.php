<?php
// Espera $pagination = ['total', 'page', 'perPage', 'totalPages']
$total = (int) ($pagination['total'] ?? 0);
$page = (int) ($pagination['page'] ?? 1);
$perPage = (int) ($pagination['perPage'] ?? 10);
$totalPages = (int) ($pagination['totalPages'] ?? 1);

$from = $total > 0 ? (($page - 1) * $perPage) + 1 : 0;
$to = min($total, $page * $perPage);

$startPage = max(1, $page - 2);
$endPage = min($totalPages, $page + 2);
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mt-3">
    <div class="small text-body-secondary">
        <?= e(t('showing_results', ['from' => $from, 'to' => $to, 'total' => $total])) ?>
    </div>

    <?php if ($totalPages > 1): ?>
        <nav aria-label="Paginacion">
            <ul class="pagination pagination-sm mb-0">
                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="<?= e(queryUrl(['page' => max(1, $page - 1)])) ?>">
                        <i class="bi bi-chevron-left"></i> <?= e(t('page_prev')) ?>
                    </a>
                </li>

                <?php if ($startPage > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="<?= e(queryUrl(['page' => 1])) ?>">1</a>
                    </li>
                    <?php if ($startPage > 2): ?>
                        <li class="page-item disabled"><span class="page-link">...</span></li>
                    <?php endif; ?>
                <?php endif; ?>

                <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                    <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                        <a class="page-link" href="<?= e(queryUrl(['page' => $i])) ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>

                <?php if ($endPage < $totalPages): ?>
                    <?php if ($endPage < $totalPages - 1): ?>
                        <li class="page-item disabled"><span class="page-link">...</span></li>
                    <?php endif; ?>
                    <li class="page-item">
                        <a class="page-link" href="<?= e(queryUrl(['page' => $totalPages])) ?>"><?= $totalPages ?></a>
                    </li>
                <?php endif; ?>

                <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                    <a class="page-link" href="<?= e(queryUrl(['page' => min($totalPages, $page + 1)])) ?>">
                        <?= e(t('page_next')) ?> <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
            </ul>
        </nav>
    <?php endif; ?>
</div>