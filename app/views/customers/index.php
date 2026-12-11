<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900"><?= htmlspecialchars(\app\utils\I18n::t('title.customers')) ?></h1>
            <p class="text-sm text-slate-500 mt-1">Consultez le fichier clients, leurs coordonnées et leur historique de commandes.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="/customers/trash" class="inline-flex items-center gap-1.5 px-3.5 py-2.5 bg-white border border-slate-300 text-slate-700 rounded-lg text-sm font-semibold hover:bg-slate-50 transition">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
                Corbeille (<?= (int) ($trashedCount ?? 0) ?>)
            </a>
            <a href="/customers/create" class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 text-white rounded-lg text-sm font-semibold hover:bg-emerald-700 transition shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Nouveau client
            </a>
        </div>
    </div>

    <form method="GET" action="/customers" class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex flex-col sm:flex-row gap-3">
        <input type="hidden" name="sort" value="<?= htmlspecialchars($filters['sort'] ?? 'name') ?>">
        <input type="hidden" name="dir" value="<?= htmlspecialchars($filters['dir'] ?? 'ASC') ?>">
        <input type="hidden" name="per_page" value="<?= (int) ($pagination['perPage'] ?? 10) ?>">
        <input type="text" name="q" data-debounce-search="true" value="<?= htmlspecialchars($filters['q'] ?? '') ?>" placeholder="Rechercher par nom, téléphone ou email..."
            class="flex-1 px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
        <div class="flex items-center gap-2">
            <button type="submit" class="px-4 py-2 bg-slate-900 text-white rounded-lg text-sm font-semibold hover:bg-slate-800 transition">
                Rechercher
            </button>
            <a href="/customers" class="px-3 py-2 border border-slate-300 rounded-lg text-sm text-slate-600 hover:bg-slate-50 transition">
                Réinitialiser
            </a>
        </div>
    </form>

    <?php if (empty($customers)): ?>
        <?php
        $emptyTitle = 'Aucun client trouvé';
        $emptyMessage = 'Aucun client ne correspond à votre recherche ou le fichier est encore vide.';
        $emptyActionUrl = '/customers/create';
        $emptyActionLabel = 'Ajouter un client';
        include __DIR__ . '/../components/empty.php';
        ?>
    <?php else: ?>
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <?php $sortBaseUrl = '/customers'; $sortFilters = array_merge($filters, ['per_page' => $pagination['perPage'] ?? 10]); ?>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">
                            <?php $sortLabel = 'Client'; $sortField = 'name'; $sortAlign = 'left'; include __DIR__ . '/../components/sort_header.php'; ?>
                        </th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">
                            <?php $sortLabel = 'Téléphone'; $sortField = 'phone'; $sortAlign = 'left'; include __DIR__ . '/../components/sort_header.php'; ?>
                        </th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">
                            <?php $sortLabel = 'Email'; $sortField = 'email'; $sortAlign = 'left'; include __DIR__ . '/../components/sort_header.php'; ?>
                        </th>
                        <th class="px-6 py-3.5 text-center text-xs font-semibold text-slate-600 uppercase tracking-wider">
                            <?php $sortLabel = 'Commandes'; $sortField = 'orders_count'; $sortAlign = 'center'; include __DIR__ . '/../components/sort_header.php'; ?>
                        </th>
                        <th class="px-6 py-3.5 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    <?php foreach ($customers as $customer): ?>
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="/customers/<?= (int) $customer['id'] ?>" class="text-sm font-semibold text-slate-900 hover:text-emerald-700">
                                    <?= htmlspecialchars($customer['name']) ?>
                                </a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600"><?= htmlspecialchars($customer['phone'] ?? '-') ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600"><?= htmlspecialchars($customer['email'] ?? '-') ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                                    <?= (int) $customer['orders_count'] ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="inline-flex items-center gap-2">
                                    <a href="/customers/<?= (int) $customer['id'] ?>" class="px-3 py-1.5 rounded-md border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs font-semibold transition">
                                        Détail
                                    </a>
                                    <a href="/customers/<?= (int) $customer['id'] ?>/edit" class="px-3 py-1.5 rounded-md border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs font-semibold transition">
                                        Modifier
                                    </a>
                                    <button type="button"
                                        onclick="openConfirmModal('/customers/<?= (int) $customer['id'] ?>/delete', 'Supprimer le client', 'Confirmez-vous la suppression de « <?= htmlspecialchars(addslashes($customer['name'])) ?> » ?')"
                                        class="px-3 py-1.5 rounded-md border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-semibold transition">
                                        Supprimer
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php
        $paginationBaseUrl = '/customers';
        $paginationQuery = $filters;
        include __DIR__ . '/../components/pagination.php';
        ?>
    <?php endif; ?>
</div>
