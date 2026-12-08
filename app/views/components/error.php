<?php
$errorTitle = $errorTitle ?? 'Une erreur est survenue';
$errorMessage = $errorMessage ?? 'Impossible de charger les informations demandées.';
$errorRetryUrl = $errorRetryUrl ?? null;
?>
<div class="p-6 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4" role="alert">
    <div class="flex items-start gap-3">
        <div class="p-2 rounded-lg bg-rose-100 text-rose-600 shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
        </div>
        <div>
            <h3 class="text-sm font-bold text-rose-900"><?= htmlspecialchars($errorTitle) ?></h3>
            <p class="text-xs text-rose-700 mt-1"><?= htmlspecialchars($errorMessage) ?></p>
        </div>
    </div>
    <?php if (!empty($errorRetryUrl)): ?>
        <a href="<?= htmlspecialchars($errorRetryUrl) ?>" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-white border border-rose-200 text-rose-700 text-xs font-semibold hover:bg-rose-100 transition shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            Réessayer
        </a>
    <?php endif; ?>
</div>
