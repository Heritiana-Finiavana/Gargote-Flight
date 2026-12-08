<!-- MODALE DE CONFIRMATION GÉNÉRIQUE -->
<div id="confirmModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-xl border border-slate-100 transform transition-all">
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <div>
                <h3 id="modalTitle" class="text-lg font-bold text-slate-900">Confirmer l'action</h3>
                <p id="modalDescription" class="text-sm text-slate-500 mt-1">Êtes-vous sûr de vouloir effectuer cette action ? Cette opération peut être irréversible.</p>
            </div>
        </div>

        <form id="modalForm" method="POST" action="" class="mt-6 flex justify-end gap-3">
            <?php if (isset($_SESSION['_csrf_token'])): ?>
                <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($_SESSION['_csrf_token']) ?>">
            <?php endif; ?>
            <button type="button" onclick="closeConfirmModal()" class="px-4 py-2 border border-slate-300 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                Annuler
            </button>
            <button id="modalConfirmBtn" type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-lg text-sm font-medium transition shadow-sm">
                Confirmer
            </button>
        </form>
    </div>
</div>
