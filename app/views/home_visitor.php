<div class="space-y-8">
    <!-- Bannière d'accueil visiteur avec Connexion et Inscription uniquement -->
    <section class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-emerald-700 to-teal-800 p-8 sm:p-10 text-white shadow-lg">
        <div class="relative z-10 max-w-2xl">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/30 text-emerald-100 border border-emerald-400/20 mb-4">
                Carte du jour
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">
                Bienvenue à la Gargote
            </h1>
            <p class="mt-3 text-emerald-100 text-sm sm:text-base leading-relaxed">
                Découvrez notre catalogue de plats, grillades, accompagnements et boissons. Connectez-vous ou créez un compte pour accéder à l'espace de gestion.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="/login" class="inline-flex items-center gap-2 px-5 py-2.5 bg-white text-emerald-900 rounded-lg text-sm font-semibold hover:bg-emerald-50 transition shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                    </svg>
                    Connexion
                </a>
                <a href="/register" class="inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-600/80 hover:bg-emerald-600 text-white border border-emerald-400/30 rounded-lg text-sm font-semibold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                    Inscription
                </a>
            </div>
        </div>
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
    </section>

    <!-- Catalogue des plats -->
    <section class="space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Catalogue des plats</h2>
                <p class="text-sm text-slate-500">Consultez les tarifs et la disponibilité en temps réel.</p>
            </div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                <?= (int) ($pagination['total'] ?? 0) ?> plat(s)
            </span>
        </div>

        <!-- Recherche et filtres -->
        <form method="GET" action="/" class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm grid grid-cols-1 sm:grid-cols-4 gap-3">
            <input type="hidden" name="per_page" value="<?= (int) ($pagination['perPage'] ?? 10) ?>">
            <input type="text" name="q" data-debounce-search="true" value="<?= htmlspecialchars($filters['q'] ?? '') ?>" placeholder="Rechercher un plat..."
                class="px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">

            <select name="category_id" class="px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <option value="">Toutes les catégories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>" <?= ((string) ($filters['category_id'] ?? '') === (string) $cat['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="available" class="px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <option value="">Toutes disponibilités</option>
                <option value="1" <?= (($filters['available'] ?? '') === '1') ? 'selected' : '' ?>>Disponibles uniquement</option>
                <option value="0" <?= (($filters['available'] ?? '') === '0') ? 'selected' : '' ?>>En rupture uniquement</option>
            </select>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 px-4 py-2 bg-slate-900 text-white rounded-lg text-sm font-semibold hover:bg-slate-800 transition">
                    Filtrer
                </button>
                <a href="/" class="px-3 py-2 border border-slate-300 rounded-lg text-sm text-slate-600 hover:bg-slate-50 transition">
                    Réinitialiser
                </a>
            </div>
        </form>

        <?php if (empty($plats)): ?>
            <?php
            $emptyTitle = 'Aucun plat trouvé';
            $emptyMessage = 'Aucun plat ne correspond à votre recherche ou aux filtres sélectionnés.';
            $emptyActionUrl = '/';
            $emptyActionLabel = 'Voir toute la carte';
            include __DIR__ . '/components/empty.php';
            ?>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <?php foreach ($plats as $plat): ?>
                    <article class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex flex-col justify-between hover:border-emerald-300 transition">
                        <div>
                            <div class="flex items-start justify-between gap-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-slate-100 text-slate-700">
                                    <?= htmlspecialchars($plat['category_name'] ?? 'Sans catégorie') ?>
                                </span>
                                <?php if ((int) $plat['is_available'] === 1): ?>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        Disponible
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        En rupture
                                    </span>
                                <?php endif; ?>
                            </div>
                            <h3 class="mt-3 text-base font-bold text-slate-900">
                                <?= htmlspecialchars($plat['name']) ?>
                            </h3>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs text-slate-500">Prix unitaire</span>
                            <span class="text-lg font-extrabold text-emerald-700">
                                <?= number_format((float) $plat['price'], 0, ',', ' ') ?> Ar
                            </span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php
            $paginationBaseUrl = '/';
            $paginationQuery = $filters;
            include __DIR__ . '/components/pagination.php';
            ?>
        <?php endif; ?>
    </section>
</div>
