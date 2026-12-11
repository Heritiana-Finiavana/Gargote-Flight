<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900"><?= htmlspecialchars(\app\utils\I18n::t('title.stocks')) ?></h1>
            <p class="text-sm text-slate-500 mt-1">La disponibilité des plats est calculée automatiquement à partir de leur stock.</p>
        </div>
        <a href="/stocks/entry" class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 text-white rounded-lg text-sm font-semibold hover:bg-emerald-700 transition shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Nouvelle entrée de stock
        </a>
    </div>

    <!-- Filtres -->
    <form method="GET" action="/stocks" class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm grid grid-cols-1 sm:grid-cols-3 gap-3">
        <input type="hidden" name="sort" value="<?= htmlspecialchars($filters['sort'] ?? 'quantity') ?>">
        <input type="hidden" name="dir" value="<?= htmlspecialchars($filters['dir'] ?? 'ASC') ?>">
        <input type="hidden" name="per_page" value="<?= (int) ($pagination['perPage'] ?? 10) ?>">
        <input type="text" name="q" data-debounce-search="true" value="<?= htmlspecialchars($filters['q'] ?? '') ?>" placeholder="Rechercher un plat..."
            class="px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">

        <select name="state" class="px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <option value="">Tous les états de stock</option>
            <option value="ok" <?= (($filters['state'] ?? '') === 'ok') ? 'selected' : '' ?>>Stock normal</option>
            <option value="low" <?= (($filters['state'] ?? '') === 'low') ? 'selected' : '' ?>>Stock faible</option>
            <option value="rupture" <?= (($filters['state'] ?? '') === 'rupture') ? 'selected' : '' ?>>En rupture (0)</option>
        </select>

        <div class="flex items-center gap-2">
            <button type="submit" class="flex-1 px-4 py-2 bg-slate-900 text-white rounded-lg text-sm font-semibold hover:bg-slate-800 transition">
                Filtrer
            </button>
            <a href="/stocks" class="px-3 py-2 border border-slate-300 rounded-lg text-sm text-slate-600 hover:bg-slate-50 transition">
                Réinitialiser
            </a>
        </div>
    </form>

    <?php if (empty($stocks)): ?>
        <?php
        $emptyTitle = 'Aucun stock trouvé';
        $emptyMessage = 'Aucun plat ne correspond à vos critères.';
        $emptyActionUrl = '/stocks/entry';
        $emptyActionLabel = 'Enregistrer une entrée';
        include __DIR__ . '/../components/empty.php';
        ?>
    <?php else: ?>
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <?php $sortBaseUrl = '/stocks'; $sortFilters = array_merge($filters, ['per_page' => $pagination['perPage'] ?? 10]); ?>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">
                            <?php $sortLabel = 'Plat'; $sortField = 'plat'; $sortAlign = 'left'; include __DIR__ . '/../components/sort_header.php'; ?>
                        </th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">
                            <?php $sortLabel = 'Catégorie'; $sortField = 'category'; $sortAlign = 'left'; include __DIR__ . '/../components/sort_header.php'; ?>
                        </th>
                        <th class="px-6 py-3.5 text-center text-xs font-semibold text-slate-600 uppercase tracking-wider">
                            <?php $sortLabel = 'Quantité en stock'; $sortField = 'quantity'; $sortAlign = 'center'; include __DIR__ . '/../components/sort_header.php'; ?>
                        </th>
                        <th class="px-6 py-3.5 text-center text-xs font-semibold text-slate-600 uppercase tracking-wider">
                            <?php $sortLabel = 'Disponibilité'; $sortField = 'available'; $sortAlign = 'center'; include __DIR__ . '/../components/sort_header.php'; ?>
                        </th>
                        <th class="px-6 py-3.5 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    <?php foreach ($stocks as $item): ?>
                        <?php
                        $qty = (int) $item['quantity'];
                        $threshold = (int) $item['min_threshold'];
                        ?>
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-slate-900"><?= htmlspecialchars($item['plat_name']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600"><?= htmlspecialchars($item['category_name'] ?? 'Sans catégorie') ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <?php if ($qty <= 0): ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        0 (Rupture)
                                    </span>
                                <?php elseif ($qty <= $threshold): ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        <?= $qty ?> (Stock faible)
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <?= $qty ?> en stock
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-xs font-semibold">
                                <?php if ((int) $item['is_available'] === 1): ?>
                                    <span class="text-emerald-700">Disponible</span>
                                <?php else: ?>
                                    <span class="text-rose-600">Indisponible</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <a href="/stocks/entry?plat_id=<?= (int) $item['plat_id'] ?>" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md border border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 text-xs font-semibold transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                    Entrée
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php
        $paginationBaseUrl = '/stocks';
        $paginationQuery = $filters;
        include __DIR__ . '/../components/pagination.php';
        ?>
    <?php endif; ?>

    <!-- Derniers mouvements de stock -->
    <section class="space-y-3">
        <h2 class="text-lg font-bold text-slate-900">Derniers mouvements (Entrées &amp; Sorties)</h2>
        <?php if (empty($movements)): ?>
            <?php
            $emptyTitle = 'Aucun mouvement enregistré';
            $emptyMessage = 'Les entrées de stock et sorties sur commande apparaîtront ici.';
            $emptyActionUrl = null;
            include __DIR__ . '/../components/empty.php';
            ?>
        <?php else: ?>
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Date</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Plat</th>
                            <th class="px-5 py-3 text-center text-xs font-semibold text-slate-600 uppercase">Type</th>
                            <th class="px-5 py-3 text-right text-xs font-semibold text-slate-600 uppercase">Quantité</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Motif</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        <?php foreach ($movements as $mov): ?>
                            <tr>
                                <td class="px-5 py-3 whitespace-nowrap text-xs text-slate-500"><?= htmlspecialchars($mov['created_at']) ?></td>
                                <td class="px-5 py-3 whitespace-nowrap text-sm font-medium text-slate-900"><?= htmlspecialchars($mov['plat_name'] ?? 'Plat supprimé') ?></td>
                                <td class="px-5 py-3 whitespace-nowrap text-center">
                                    <?php if ($mov['type'] === 'ENTREE'): ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">ENTREE</span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">SORTIE</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-5 py-3 whitespace-nowrap text-right text-sm font-bold <?= $mov['type'] === 'ENTREE' ? 'text-emerald-700' : 'text-rose-700' ?>">
                                    <?= $mov['type'] === 'ENTREE' ? '+' : '-' ?><?= (int) $mov['quantity'] ?>
                                </td>
                                <td class="px-5 py-3 text-sm text-slate-600"><?= htmlspecialchars($mov['reason'] ?? '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>
