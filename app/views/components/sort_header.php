<?php
/**
 * En-tête de colonne triable réutilisable.
 * Variables attendues :
 * - $sortLabel : string (libellé affiché)
 * - $sortField : string (nom de colonne dans la whitelist du modèle)
 * - $sortBaseUrl : string (ex: '/plats')
 * - $sortFilters : array (filtres GET courants incluant 'sort' et 'dir')
 * - $sortAlign : string ('left' | 'center' | 'right', défaut 'left')
 */
$currentSort = (string) ($sortFilters['sort'] ?? '');
$currentDir = strtoupper((string) ($sortFilters['dir'] ?? 'ASC')) === 'DESC' ? 'DESC' : 'ASC';
$isActive = ($currentSort === $sortField);
$nextDir = ($isActive && $currentDir === 'ASC') ? 'DESC' : 'ASC';

$query = $sortFilters ?? [];
unset($query['page']);
$query['sort'] = $sortField;
$query['dir'] = $nextDir;
$sortUrl = ($sortBaseUrl ?? '') . '?' . http_build_query($query);

$align = $sortAlign ?? 'left';
$justifyClass = match ($align) {
    'right' => 'justify-end text-right',
    'center' => 'justify-center text-center',
    default => 'justify-start text-left',
};
?>
<a href="<?= htmlspecialchars($sortUrl) ?>"
   class="inline-flex items-center gap-1 group hover:text-slate-900 <?= $isActive ? 'text-emerald-700 font-bold' : '' ?> <?= $justifyClass ?>">
    <span><?= htmlspecialchars($sortLabel) ?></span>
    <svg class="w-3.5 h-3.5 <?= $isActive ? 'text-emerald-600' : 'text-slate-400 group-hover:text-slate-600' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <?php if ($isActive && $currentDir === 'DESC'): ?>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        <?php elseif ($isActive && $currentDir === 'ASC'): ?>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
        <?php else: ?>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
        <?php endif; ?>
    </svg>
</a>
