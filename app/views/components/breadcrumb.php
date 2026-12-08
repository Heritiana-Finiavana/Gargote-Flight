<?php
/**
 * Fil d'Ariane réutilisable.
 * Variable attendue :
 * - $breadcrumbs : array de ['label' => string, 'url' => string|null]
 */
$items = $breadcrumbs ?? [];
if (empty($items)) {
    return;
}
?>
<nav aria-label="Fil d'Ariane" class="flex items-center flex-wrap gap-1.5 text-xs text-slate-500 mb-3">
    <a href="/" class="inline-flex items-center gap-1 hover:text-emerald-700 font-medium transition">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
        </svg>
        Accueil
    </a>
    <?php foreach ($items as $crumb): ?>
        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <?php if (!empty($crumb['url'])): ?>
            <a href="<?= htmlspecialchars((string) $crumb['url']) ?>" class="hover:text-emerald-700 font-medium transition">
                <?= htmlspecialchars((string) $crumb['label']) ?>
            </a>
        <?php else: ?>
            <span class="font-semibold text-slate-800" aria-current="page">
                <?= htmlspecialchars((string) $crumb['label']) ?>
            </span>
        <?php endif; ?>
    <?php endforeach; ?>
</nav>
