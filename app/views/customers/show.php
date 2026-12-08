<div class="space-y-6">
    <?php
    $breadcrumbs = [
        ['label' => 'Clients', 'url' => '/customers'],
        ['label' => $customer['name'], 'url' => null],
    ];
    include __DIR__ . '/../components/breadcrumb.php';
    ?>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="/customers" class="p-2 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 transition" title="Retour aux clients">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-slate-900"><?= htmlspecialchars($customer['name']) ?></h1>
                <p class="text-sm text-slate-500 mt-0.5">Fiche client #<?= (int) $customer['id'] ?></p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="/customers/<?= (int) $customer['id'] ?>/edit" class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50 transition">
                Modifier
            </a>
            <button type="button"
                onclick="openConfirmModal('/customers/<?= (int) $customer['id'] ?>/delete', 'Supprimer le client', 'Confirmez-vous la suppression de « <?= htmlspecialchars(addslashes($customer['name'])) ?> » ?')"
                class="px-4 py-2 rounded-lg border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100 text-sm font-semibold transition">
                Supprimer
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-3">
            <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Coordonnées</h2>
            <dl class="space-y-2.5 text-sm">
                <div>
                    <dt class="text-xs text-slate-500">Téléphone</dt>
                    <dd class="font-medium text-slate-900"><?= htmlspecialchars($customer['phone'] ?? 'Non renseigné') ?></dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Email</dt>
                    <dd class="font-medium text-slate-900"><?= htmlspecialchars($customer['email'] ?? 'Non renseigné') ?></dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Adresse</dt>
                    <dd class="font-medium text-slate-900"><?= htmlspecialchars($customer['address'] ?? 'Non renseignée') ?></dd>
                </div>
            </dl>
        </div>

        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">Historique des commandes</h2>
                <span class="text-xs font-medium text-slate-500"><?= count($orders) ?> commande(s)</span>
            </div>
            <?php if (empty($orders)): ?>
                <div class="p-6">
                    <?php
                    $emptyTitle = 'Aucune commande';
                    $emptyMessage = 'Ce client n\'a pas encore passé de commande.';
                    $emptyActionUrl = '/orders/create';
                    $emptyActionLabel = 'Créer une commande';
                    include __DIR__ . '/../components/empty.php';
                    ?>
                </div>
            <?php else: ?>
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase">#</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Table</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Statut</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-slate-600 uppercase">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        <?php foreach ($orders as $order): ?>
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-3 text-xs font-bold">
                                    <a href="/orders/<?= (int) $order['id'] ?>" class="text-emerald-700 hover:underline">#<?= (int) $order['id'] ?></a>
                                </td>
                                <td class="px-6 py-3 text-sm text-slate-900"><?= htmlspecialchars($order['table_number']) ?></td>
                                <td class="px-6 py-3 text-sm text-slate-500"><?= htmlspecialchars($order['date_order']) ?></td>
                                <td class="px-6 py-3 text-xs font-semibold text-slate-700"><?= htmlspecialchars($statuses[$order['status']] ?? $order['status']) ?></td>
                                <td class="px-6 py-3 text-sm text-right font-semibold text-slate-900"><?= number_format((float) $order['total_amount'], 0, ',', ' ') ?> Ar</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>
