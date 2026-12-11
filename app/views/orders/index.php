<?php
function orderStatusBadgeClass(string $status): string {
    return match ($status) {
        'EN_ATTENTE' => 'bg-slate-100 text-slate-700 border-slate-200',
        'EN_PREPARATION' => 'bg-amber-50 text-amber-700 border-amber-200',
        'SERVIE' => 'bg-blue-50 text-blue-700 border-blue-200',
        'PAYEE' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'ANNULEE' => 'bg-rose-50 text-rose-700 border-rose-200',
        default => 'bg-slate-100 text-slate-700 border-slate-200',
    };
}

$period = $period ?? [
    'period' => 'today',
    'date_from' => date('Y-m-d'),
    'date_to' => date('Y-m-d'),
    'label' => 'Aujourd’hui',
];

$periodChoices = $periodChoices ?? [];

$queryBase = $filters;
unset($queryBase['page']);
?>
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900"><?= htmlspecialchars(\app\utils\I18n::t('title.orders')) ?></h1>
            <p class="text-sm text-slate-500 mt-1">Suivez les commandes en salle et au comptoir, filtrez par statut et consultez les détails.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <span class="inline-flex items-center px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold">
                <?= (int) $pagination['total'] ?> commande(s) trouvée(s)
            </span>
            <a href="/orders/create" class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm font-semibold hover:bg-emerald-700 transition shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Nouvelle commande
            </a>
        </div>
    </div>

    <?php if (!empty($filters['overdue'])): ?>
        <div class="rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-800">
            Liste filtrée : commandes en attente ou en préparation datées d’avant aujourd’hui.
            <a href="/orders?period=today" class="ml-2 font-semibold underline">
                Quitter ce filtre
            </a>
        </div>
    <?php endif; ?>

    <!-- Recherche, Filtres & Tri -->
    <form method="GET" action="/orders" class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm space-y-3">
        <input type="hidden" name="per_page" value="<?= (int) ($pagination['perPage'] ?? 10) ?>">
        <?php if (!empty($filters['overdue'])): ?>
            <input type="hidden" name="overdue" value="1">
        <?php endif; ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <input type="text" name="q" data-debounce-search="true" value="<?= htmlspecialchars($filters['q']) ?>" placeholder="Table, client ou #ID..."
                class="px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">

            <select name="status" class="px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <option value="">Commandes actives</option>
                <?php foreach ($statuses as $code => $label): ?>
                    <option value="<?= $code ?>" <?= ($filters['status'] === $code) ? 'selected' : '' ?>><?= htmlspecialchars($label) ?></option>
                <?php endforeach; ?>
            </select>

            <?php if (empty($filters['overdue'])): ?>
                <select name="period"
                    class="px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <?php foreach ($periodChoices as $value => $label): ?>
                        <option value="<?= htmlspecialchars($value) ?>"
                            <?= ($period['period'] === $value) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($label) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <input type="date" name="date_from" value="<?= htmlspecialchars($period['date_from']) ?>" title="Date de début"
                    class="px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">

                <input type="date" name="date_to" value="<?= htmlspecialchars($period['date_to']) ?>" title="Date de fin"
                    class="px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <?php else: ?>
                <p class="col-span-1 sm:col-span-2 lg:col-span-3 self-center text-sm text-slate-600">
                    Le filtre de période est désactivé pour cette liste.
                </p>
            <?php endif; ?>

            <div class="flex gap-2">
                <select name="sort" class="flex-1 px-3 py-2 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="date_order" <?= ($filters['sort'] === 'date_order') ? 'selected' : '' ?>>Date</option>
                    <option value="total_amount" <?= ($filters['sort'] === 'total_amount') ? 'selected' : '' ?>>Montant</option>
                    <option value="table_number" <?= ($filters['sort'] === 'table_number') ? 'selected' : '' ?>>Table</option>
                    <option value="status" <?= ($filters['sort'] === 'status') ? 'selected' : '' ?>>Statut</option>
                </select>
                <select name="dir" class="px-2.5 py-2 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="DESC" <?= ($filters['dir'] === 'DESC') ? 'selected' : '' ?>>Desc</option>
                    <option value="ASC" <?= ($filters['dir'] === 'ASC') ? 'selected' : '' ?>>Asc</option>
                </select>
            </div>
        </div>
        <div class="flex items-center justify-end gap-2">
            <a href="/orders?period=today" class="px-3.5 py-1.5 border border-slate-300 rounded-lg text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">
                Réinitialiser
            </a>
            <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-slate-900 text-white rounded-lg text-xs font-semibold hover:bg-slate-800 transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                Appliquer
            </button>
        </div>
    </form>

    <?php if (empty($orders)): ?>
        <?php
        $emptyTitle = 'Aucune commande trouvée';
        $emptyMessage = 'Aucune commande ne correspond à vos critères de recherche ou de filtre.';
        $emptyActionUrl = '/orders';
        $emptyActionLabel = 'Voir toutes les commandes';
        include __DIR__ . '/../components/empty.php';
        ?>
    <?php else: ?>
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <?php $sortBaseUrl = '/orders'; $sortFilters = array_merge($filters, ['per_page' => $pagination['perPage'] ?? 10]); ?>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">
                            <?php $sortLabel = '#'; $sortField = 'id'; $sortAlign = 'left'; include __DIR__ . '/../components/sort_header.php'; ?>
                        </th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">
                            <?php $sortLabel = 'Table / Comptoir'; $sortField = 'table_number'; $sortAlign = 'left'; include __DIR__ . '/../components/sort_header.php'; ?>
                        </th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Client</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">
                            <?php $sortLabel = 'Date'; $sortField = 'date_order'; $sortAlign = 'left'; include __DIR__ . '/../components/sort_header.php'; ?>
                        </th>
                        <th class="px-5 py-3.5 text-center text-xs font-semibold text-slate-600 uppercase tracking-wider">
                            <?php $sortLabel = 'Statut'; $sortField = 'status'; $sortAlign = 'center'; include __DIR__ . '/../components/sort_header.php'; ?>
                        </th>
                        <th class="px-5 py-3.5 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">
                            <?php $sortLabel = 'Total (Ar)'; $sortField = 'total_amount'; $sortAlign = 'right'; include __DIR__ . '/../components/sort_header.php'; ?>
                        </th>
                        <th class="px-5 py-3.5 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">Détail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    <?php foreach ($orders as $order): ?>
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-5 py-4 whitespace-nowrap text-xs font-bold text-slate-500">#<?= (int) $order['id'] ?></td>
                            <td class="px-5 py-4 whitespace-nowrap text-sm font-semibold text-slate-900"><?= htmlspecialchars($order['table_number']) ?></td>
                            <td class="px-5 py-4 whitespace-nowrap text-sm text-slate-600"><?= htmlspecialchars($order['customer_name'] ?? 'Client de passage') ?></td>
                            <td class="px-5 py-4 whitespace-nowrap text-sm text-slate-500"><?= htmlspecialchars($order['date_order']) ?></td>
                            <td class="px-5 py-4 whitespace-nowrap text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border <?= orderStatusBadgeClass($order['status']) ?>">
                                    <?= htmlspecialchars($statuses[$order['status']] ?? $order['status']) ?>
                                </span>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-right text-sm font-bold text-slate-900">
                                <?= number_format((float) $order['total_amount'], 0, ',', ' ') ?> Ar
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-right">
                                <a href="/orders/<?= (int) $order['id'] ?>" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs font-semibold transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    Voir
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php
        $paginationBaseUrl = '/orders';
        $paginationQuery = $queryBase;
        include __DIR__ . '/../components/pagination.php';
        ?>
    <?php endif; ?>
</div>
