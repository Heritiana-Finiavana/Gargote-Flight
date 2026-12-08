<?php
$emptyTitle = $emptyTitle ?? 'Aucun élément trouvé';
$emptyMessage = $emptyMessage ?? 'Il n\'y a aucune donnée à afficher pour le moment.';
$emptyActionUrl = $emptyActionUrl ?? null;
$emptyActionLabel = $emptyActionLabel ?? 'Ajouter un élément';
?>
<div class="flex flex-col items-center justify-center py-12 px-4 text-center bg-white rounded-xl border border-dashed border-slate-300">
    <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center mb-3">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
        </svg>
    </div>
    <h3 class="text-sm font-semibold text-slate-900"><?= htmlspecialchars($emptyTitle) ?></h3>
    <p class="mt-1 text-xs text-slate-500 max-w-sm"><?= htmlspecialchars($emptyMessage) ?></p>
    <?php if (!empty($emptyActionUrl)): ?>
        <div class="mt-5">
            <a href="<?= htmlspecialchars($emptyActionUrl) ?>" class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-600 text-white rounded-lg text-xs font-semibold hover:bg-emerald-700 transition shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <?= htmlspecialchars($emptyActionLabel) ?>
            </a>
        </div>
    <?php endif; ?>
</div>
