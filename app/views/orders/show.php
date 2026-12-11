<?php
$statusBadge = match ($order['status']) {
    'EN_ATTENTE' => 'bg-slate-100 text-slate-700 border-slate-200',
    'EN_PREPARATION' => 'bg-amber-50 text-amber-700 border-amber-200',
    'SERVIE' => 'bg-blue-50 text-blue-700 border-blue-200',
    'PAYEE' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    'ANNULEE' => 'bg-rose-50 text-rose-700 border-rose-200',
    default => 'bg-slate-100 text-slate-700 border-slate-200',
};
?>
<div class="space-y-6">
    <?php
    $breadcrumbs = [
        ['label' => 'Commandes', 'url' => '/orders'],
        ['label' => 'Commande #' . (int) $order['id'], 'url' => null],
    ];
    include __DIR__ . '/../components/breadcrumb.php';
    ?>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="/orders" class="p-2 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 transition" title="Retour aux commandes">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <div>
                <div class="flex items-center gap-2.5">
                    <h1 class="text-2xl font-bold text-slate-900">Commande #<?= (int) $order['id'] ?></h1>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border <?= $statusBadge ?>">
                        <?= htmlspecialchars($statuses[$order['status']] ?? $order['status']) ?>
                    </span>
                </div>
                <p class="text-sm text-slate-500 mt-0.5"><?= htmlspecialchars($order['table_number']) ?> &middot; <?= htmlspecialchars($order['date_order']) ?></p>
            </div>
        </div>

        <?php if (\app\models\Order::canTransition((string) $order['status'], 'ANNULEE')): ?>
            <button type="button"
                onclick="openConfirmModal('/orders/<?= (int) $order['id'] ?>/cancel', 'Annuler la commande #<?= (int) $order['id'] ?>', 'Confirmez-vous l\'annulation de cette commande ? Le statut passera à Annulée.')"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100 text-sm font-semibold transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
                Annuler la commande
            </button>
        <?php endif; ?>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Lignes de la commande -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">Détail des plats commandés</h2>
                <span class="text-xs font-medium text-slate-500"><?= count($order['lines']) ?> ligne(s)</span>
            </div>
            <?php if (empty($order['lines'])): ?>
                <div class="p-6">
                    <?php
                    $emptyTitle = 'Aucune ligne enregistrée';
                    $emptyMessage = 'Cette commande ne contient aucun plat.';
                    $emptyActionUrl = null;
                    include __DIR__ . '/../components/empty.php';
                    ?>
                </div>
            <?php else: ?>
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Plat</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-slate-600 uppercase">PU (Ar)</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-slate-600 uppercase">Qté</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-slate-600 uppercase">Sous-total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        <?php foreach ($order['lines'] as $line): ?>
                            <tr>
                                <td class="px-6 py-3.5 text-sm font-medium text-slate-900"><?= htmlspecialchars($line['plat_name'] ?? 'Plat supprimé') ?></td>
                                <td class="px-6 py-3.5 text-sm text-right text-slate-600"><?= number_format((float) $line['unit_price'], 0, ',', ' ') ?> Ar</td>
                                <td class="px-6 py-3.5 text-sm text-center font-semibold text-slate-700"><?= (int) $line['quantity'] ?></td>
                                <td class="px-6 py-3.5 text-sm text-right font-semibold text-slate-900"><?= number_format((float) $line['line_total'], 0, ',', ' ') ?> Ar</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="bg-slate-50 border-t border-slate-200">
                        <tr>
                            <td colspan="3" class="px-6 py-4 text-right text-sm font-bold text-slate-700">Total général</td>
                            <td class="px-6 py-4 text-right text-lg font-extrabold text-emerald-700"><?= number_format((float) $order['total_amount'], 0, ',', ' ') ?> Ar</td>
                        </tr>
                    </tfoot>
                </table>
            <?php endif; ?>
        </div>

        <!-- Informations & Changement de statut -->
        <div class="space-y-5">
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm space-y-3">
                <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Informations</h2>
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Client</dt>
                        <dd class="font-semibold text-slate-900"><?= htmlspecialchars($order['customer_name'] ?? 'Client de passage') ?></dd>
                    </div>
                    <?php if (!empty($order['customer_phone'])): ?>
                        <div class="flex justify-between">
                            <dt class="text-slate-500">Téléphone</dt>
                            <dd class="text-slate-700"><?= htmlspecialchars($order['customer_phone']) ?></dd>
                        </div>
                    <?php endif; ?>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Serveur</dt>
                        <dd class="font-medium text-slate-800"><?= htmlspecialchars($order['user_name'] ?? 'Non assigné') ?></dd>
                    </div>
                </dl>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm space-y-4">
                <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Mettre à jour le statut</h2>
                <?php if (empty($allowedNext)): ?>
                    <p class="text-xs text-slate-500">
                        Cette commande est au statut final <span class="font-semibold text-slate-700"><?= htmlspecialchars($statuses[$order['status']] ?? $order['status']) ?></span>. Aucune transition supplémentaire n'est autorisée.
                    </p>
                <?php else: ?>
                    <form method="POST" action="/orders/<?= (int) $order['id'] ?>/status" data-guard="true" class="space-y-3">
                        <?php if (isset($_SESSION['_csrf_token'])): ?>
                            <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($_SESSION['_csrf_token']) ?>">
                        <?php endif; ?>
                        <select name="status" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <?php foreach ($allowedNext as $nextCode): ?>
                                <option value="<?= htmlspecialchars($nextCode) ?>"><?= htmlspecialchars($statuses[$nextCode] ?? $nextCode) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="w-full px-4 py-2.5 bg-emerald-600 text-white rounded-lg text-sm font-semibold hover:bg-emerald-700 transition shadow-sm">
                            Enregistrer le statut
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Historique chronologique des changements de statut -->
    <section class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h2 class="text-base font-bold text-slate-900">Historique des changements de statut</h2>
            <span class="text-xs font-medium text-slate-500"><?= count($history ?? []) ?> étape(s)</span>
        </div>

        <?php if (empty($history)): ?>
            <p class="text-sm text-slate-500">Aucun changement de statut enregistré pour cette commande.</p>
        <?php else: ?>
            <ol class="relative border-l border-slate-200 ml-3 space-y-5">
                <?php foreach ($history as $entry): ?>
                    <li class="ml-6">
                        <span class="absolute -left-2.5 flex items-center justify-center w-5 h-5 bg-emerald-100 rounded-full ring-4 ring-white">
                            <svg class="w-3 h-3 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                            <p class="text-sm font-semibold text-slate-900">
                                <?php if (!empty($entry['old_status'])): ?>
                                    <span class="text-slate-500"><?= htmlspecialchars($statuses[$entry['old_status']] ?? $entry['old_status']) ?></span>
                                    <span class="mx-1 text-slate-400">&rarr;</span>
                                <?php else: ?>
                                    <span class="text-slate-500">Création</span>
                                    <span class="mx-1 text-slate-400">&rarr;</span>
                                <?php endif; ?>
                                <span class="text-emerald-700"><?= htmlspecialchars($statuses[$entry['new_status']] ?? $entry['new_status']) ?></span>
                            </p>
                            <time class="text-xs font-mono text-slate-400"><?= htmlspecialchars($entry['created_at']) ?></time>
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Par : <span class="font-medium text-slate-700"><?= htmlspecialchars($entry['user_name'] ?? 'Système') ?></span>
                        </p>
                    </li>
                <?php endforeach; ?>
            </ol>
        <?php endif; ?>
    </section>
</div>
