<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900"><?= htmlspecialchars(\app\utils\I18n::t('title.categories')) ?></h1>
            <p class="text-sm text-slate-500 mt-1">Organisez la carte de la gargote par familles de plats et boissons.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <?php if (in_array($_SESSION['user']['role_code'] ?? '', ['MANAGER', 'ADMIN'], true)): ?>
                <a href="/categories/trash" class="inline-flex items-center gap-1.5 px-3.5 py-2.5 bg-white border border-slate-300 text-slate-700 rounded-lg text-sm font-semibold hover:bg-slate-50 transition">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    Corbeille (<?= (int) ($trashedCount ?? 0) ?>)
                </a>
            <?php endif; ?>
            <a href="/categories/create" class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 text-white rounded-lg text-sm font-semibold hover:bg-emerald-700 transition shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Nouvelle catégorie
            </a>
        </div>
    </div>

    <form method="GET" action="/categories" class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex flex-col sm:flex-row gap-3">
        <input type="hidden" name="sort" value="<?= htmlspecialchars($filters['sort'] ?? 'name') ?>">
        <input type="hidden" name="dir" value="<?= htmlspecialchars($filters['dir'] ?? 'ASC') ?>">
        <input type="hidden" name="per_page" value="<?= (int) ($pagination['perPage'] ?? 10) ?>">
        <input type="text" name="q" data-debounce-search="true" value="<?= htmlspecialchars($filters['q'] ?? '') ?>" placeholder="Rechercher une catégorie..."
            class="flex-1 px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
        <div class="flex items-center gap-2">
            <button type="submit" class="px-4 py-2 bg-slate-900 text-white rounded-lg text-sm font-semibold hover:bg-slate-800 transition">
                Rechercher
            </button>
            <a href="/categories" class="px-3 py-2 border border-slate-300 rounded-lg text-sm text-slate-600 hover:bg-slate-50 transition">
                Réinitialiser
            </a>
        </div>
    </form>

    <?php if (empty($categories)): ?>
        <?php
        $emptyTitle = 'Aucune catégorie enregistrée';
        $emptyMessage = 'Commencez par créer une catégorie pour classer vos plats.';
        $emptyActionUrl = '/categories/create';
        $emptyActionLabel = 'Créer une catégorie';
        include __DIR__ . '/../components/empty.php';
        ?>
    <?php else: ?>
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <?php $sortBaseUrl = '/categories'; $sortFilters = array_merge($filters ?? [], ['per_page' => $pagination['perPage'] ?? 10]); ?>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">
                            <?php $sortLabel = 'Nom'; $sortField = 'name'; $sortAlign = 'left'; include __DIR__ . '/../components/sort_header.php'; ?>
                        </th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">
                            <?php $sortLabel = 'Plats actifs'; $sortField = 'plats_count'; $sortAlign = 'left'; include __DIR__ . '/../components/sort_header.php'; ?>
                        </th>
                        <th class="px-6 py-3.5 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    <?php foreach ($categories as $category): ?>
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 inline-flex items-center justify-center">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                        </svg>
                                    </span>
                                    <span class="text-sm font-semibold text-slate-900"><?= htmlspecialchars($category['name']) ?></span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="/plats?category_id=<?= (int) $category['id'] ?>" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition">
                                    <?= (int) $category['plats_count'] ?> plat(s)
                                </a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="inline-flex items-center gap-2">
                                    <a href="/categories/<?= (int) $category['id'] ?>/edit" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs font-semibold transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        Modifier
                                    </a>
                                    <button type="button"
                                        onclick="openConfirmModal('/categories/<?= (int) $category['id'] ?>/delete', 'Supprimer la catégorie', 'Voulez-vous vraiment supprimer la catégorie « <?= htmlspecialchars(addslashes($category['name'])) ?> » ? Les plats associés seront également supprimés.')"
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
        $paginationBaseUrl = '/categories';
        $paginationQuery = $filters ?? [];
        include __DIR__ . '/../components/pagination.php';
        ?>
    <?php endif; ?>
</div>
