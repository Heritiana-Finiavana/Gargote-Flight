<?php
/**
 * Composant réutilisable de pagination.
 * Variables attendues :
 * - $pagination : ['page' => int, 'totalPages' => int, 'total' => int, 'perPage' => int]
 * - $paginationBaseUrl : string (ex: '/plats')
 * - $paginationQuery : array (paramètres GET existants hors 'page')
 */
$currentPage = (int) ($pagination['page'] ?? 1);
$totalPages = max(1, (int) ($pagination['totalPages'] ?? 1));
$totalItems = (int) ($pagination['total'] ?? 0);
$baseUrl = $paginationBaseUrl ?? '';
$queryParams = $paginationQuery ?? [];
unset($queryParams['page']);

$buildUrl = static function (int $targetPage) use ($baseUrl, $queryParams): string {
    $qs = http_build_query(array_merge($queryParams, ['page' => $targetPage]));
    return $baseUrl . ($qs !== '' ? '?' . $qs : '');
};
?>
<div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-3 border-t border-slate-200">
    <p class="text-xs text-slate-500">
        Page <span class="font-semibold text-slate-700"><?= $currentPage ?></span> sur
        <span class="font-semibold text-slate-700"><?= $totalPages ?></span>
        &middot; <?= $totalItems ?> élément(s) au total
    </p>

    <nav class="inline-flex items-center gap-1" aria-label="Pagination">
        <?php if ($currentPage > 1): ?>
            <a href="<?= htmlspecialchars($buildUrl($currentPage - 1)) ?>"
               class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-md text-xs font-semibold border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Précédent
            </a>
        <?php else: ?>
            <span class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-md text-xs font-semibold border border-slate-200 bg-slate-50 text-slate-400 cursor-not-allowed">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Précédent
            </span>
        <?php endif; ?>

        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
            <a href="<?= htmlspecialchars($buildUrl($p)) ?>"
               class="px-3 py-1.5 rounded-md text-xs font-semibold border transition <?= $p === $currentPage ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-50' ?>">
                <?= $p ?>
            </a>
        <?php endfor; ?>

        <?php if ($currentPage < $totalPages): ?>
            <a href="<?= htmlspecialchars($buildUrl($currentPage + 1)) ?>"
               class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-md text-xs font-semibold border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 transition">
                Suivant
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        <?php else: ?>
            <span class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-md text-xs font-semibold border border-slate-200 bg-slate-50 text-slate-400 cursor-not-allowed">
                Suivant
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </span>
        <?php endif; ?>
    </nav>
</div>
