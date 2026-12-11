<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900"><?= htmlspecialchars(\app\utils\I18n::t('title.plats')) ?></h1>
            <p class="text-sm text-slate-500 mt-1">Gérez la carte, les tarifs et la disponibilité en temps réel.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <?php if (in_array($_SESSION['user']['role_code'] ?? '', ['MANAGER', 'ADMIN'], true)): ?>
                <a href="/plats/trash" class="inline-flex items-center gap-1.5 px-3.5 py-2.5 bg-white border border-slate-300 text-slate-700 rounded-lg text-sm font-semibold hover:bg-slate-50 transition">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    Corbeille (<?= (int) ($trashedCount ?? 0) ?>)
                </a>
            <?php endif; ?>
            <a href="/categories" class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-white border border-slate-300 text-slate-700 rounded-lg text-sm font-semibold hover:bg-slate-50 transition">
                Catégories
            </a>
            <a href="/plats/create" class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 text-white rounded-lg text-sm font-semibold hover:bg-emerald-700 transition shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Nouveau plat
            </a>
        </div>
    </div>

    <!-- Barre de filtres -->
    <form method="GET" action="/plats" class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm grid grid-cols-1 sm:grid-cols-4 gap-3">
        <input type="hidden" name="sort" value="<?= htmlspecialchars($filters['sort'] ?? 'name') ?>">
        <input type="hidden" name="dir" value="<?= htmlspecialchars($filters['dir'] ?? 'ASC') ?>">
        <input type="hidden" name="per_page" value="<?= (int) ($pagination['perPage'] ?? 10) ?>">
        <div>
            <input type="text" name="q" data-debounce-search="true" value="<?= htmlspecialchars($filters['q'] ?? '') ?>" placeholder="Rechercher un plat..."
                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
        </div>
        <div>
            <select name="category_id" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <option value="">Toutes les catégories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>" <?= ((string) ($filters['category_id'] ?? '') === (string) $cat['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <select name="available" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <option value="">Toutes disponibilités</option>
                <option value="1" <?= (($filters['available'] ?? '') === '1') ? 'selected' : '' ?>>Disponibles uniquement</option>
                <option value="0" <?= (($filters['available'] ?? '') === '0') ? 'selected' : '' ?>>En rupture uniquement</option>
            </select>
        </div>
        <div class="flex items-center gap-2">
            <button type="submit" class="flex-1 px-4 py-2 bg-slate-900 text-white rounded-lg text-sm font-semibold hover:bg-slate-800 transition">
                Filtrer
            </button>
            <a href="/plats" class="px-3 py-2 border border-slate-300 rounded-lg text-sm text-slate-600 hover:bg-slate-50 transition">
                Réinitialiser
            </a>
        </div>
    </form>

    <?php if (empty($plats)): ?>
        <?php
        $emptyTitle = 'Aucun plat trouvé';
        $emptyMessage = 'Aucun plat ne correspond à vos critères ou la carte est encore vide.';
        $emptyActionUrl = '/plats/create';
        $emptyActionLabel = 'Ajouter un plat';
        include __DIR__ . '/../components/empty.php';
        ?>
    <?php else: ?>
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <?php $sortBaseUrl = '/plats'; $sortFilters = array_merge($filters, ['per_page' => $pagination['perPage'] ?? 10]); ?>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">
                            <?php $sortLabel = 'Plat'; $sortField = 'name'; $sortAlign = 'left'; include __DIR__ . '/../components/sort_header.php'; ?>
                        </th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">
                            <?php $sortLabel = 'Catégorie'; $sortField = 'category'; $sortAlign = 'left'; include __DIR__ . '/../components/sort_header.php'; ?>
                        </th>
                        <th class="px-6 py-3.5 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">
                            <?php $sortLabel = 'Prix (Ar)'; $sortField = 'price'; $sortAlign = 'right'; include __DIR__ . '/../components/sort_header.php'; ?>
                        </th>
                        <th class="px-6 py-3.5 text-center text-xs font-semibold text-slate-600 uppercase tracking-wider">
                            <?php $sortLabel = 'Stock'; $sortField = 'stock'; $sortAlign = 'center'; include __DIR__ . '/../components/sort_header.php'; ?>
                        </th>
                        <th class="px-6 py-3.5 text-center text-xs font-semibold text-slate-600 uppercase tracking-wider">
                            <?php $sortLabel = 'Disponibilité'; $sortField = 'available'; $sortAlign = 'center'; include __DIR__ . '/../components/sort_header.php'; ?>
                        </th>
                        <th class="px-6 py-3.5 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    <?php foreach ($plats as $plat): ?>
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap font-semibold text-sm text-slate-900">
                                <?= htmlspecialchars($plat['name']) ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">
                                <?= htmlspecialchars($plat['category_name'] ?? 'Sans catégorie') ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-semibold text-slate-900">
                                <?= number_format((float) $plat['price'], 0, ',', ' ') ?> Ar
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <?php $qty = (int) ($plat['stock_quantity'] ?? 0); ?>
                                <a href="/stocks/entry?plat_id=<?= (int) $plat['id'] ?>" class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold <?= $qty > 0 ? 'bg-slate-100 text-slate-800 hover:bg-emerald-50 hover:text-emerald-700' : 'bg-rose-50 text-rose-700 hover:bg-rose-100' ?> transition" title="Ajouter une entrée de stock">
                                    <?= $qty ?> en stock
                                </a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <form method="POST" action="/plats/<?= (int) $plat['id'] ?>/toggle" class="inline">
                                    <?php if (isset($_SESSION['_csrf_token'])): ?>
                                        <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($_SESSION['_csrf_token']) ?>">
                                    <?php endif; ?>
                                    <?php if ((int) $plat['is_available'] === 1): ?>
                                        <button type="submit" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 transition" title="Cliquer pour marquer en rupture">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                            Disponible
                                        </button>
                                    <?php else: ?>
                                        <button type="submit" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-100 transition" title="Cliquer pour remettre en stock">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            En rupture
                                        </button>
                                    <?php endif; ?>
                                </form>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="inline-flex items-center gap-2">
                                    <a href="/plats/<?= (int) $plat['id'] ?>/edit" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs font-semibold transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        Modifier
                                    </a>
                                    <button type="button"
                                        onclick="openConfirmModal('/plats/<?= (int) $plat['id'] ?>/delete', 'Retirer le plat', 'Voulez-vous retirer « <?= htmlspecialchars(addslashes($plat['name'])) ?> » de la carte ?')"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-semibold transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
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
        $paginationBaseUrl = '/plats';
        $paginationQuery = $filters;
        include __DIR__ . '/../components/pagination.php';
        ?>
    <?php endif; ?>
</div>
