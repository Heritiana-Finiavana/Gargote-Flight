<?php
$currentUser = $_SESSION['user'] ?? null;
$userRole = $currentUser['role_code'] ?? ($currentUser['role'] ?? 'USER');

$dashboard = $dashboard ?? [
    'orders_count' => 0,
    'revenue' => 0.0,
    'pending_count' => 0,
];

$period = $period ?? [
    'period' => 'today',
    'date_from' => date('Y-m-d'),
    'date_to' => date('Y-m-d'),
    'label' => 'Aujourd’hui',
];

$alerts = $alerts ?? [
    'low_stock_count' => 0,
    'out_of_stock_count' => 0,
    'overdue_orders_count' => 0,
];

$periodChoices = $periodChoices ?? [];
$chartEndpoint = $chartEndpoint ?? '/api/dashboard/evolution';
?>

<div class="space-y-8">

    <!-- Bannière de bienvenue -->
    <section
        class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-emerald-700 to-teal-800 p-8 sm:p-10 text-white shadow-lg">

        <div class="relative z-10 max-w-2xl">
            <span
                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/30 text-emerald-100 border border-emerald-400/20 mb-4">
                Service en salle & Vente à emporter
            </span>

            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">
                <?= htmlspecialchars(\app\utils\I18n::t('title.home')) ?>
            </h1>

            <p class="mt-3 text-emerald-100 text-sm sm:text-base leading-relaxed">
                Supervisez les commandes en cours, mettez à jour la carte des plats du jour et gérez les comptes clients
                depuis un tableau de bord unifié.
            </p>

            <div class="mt-6 flex flex-wrap gap-3">
                <a href="/orders/create"
                    class="px-5 py-2.5 bg-white text-emerald-900 rounded-lg text-sm font-semibold hover:bg-emerald-50 transition shadow-sm">
                    + Nouvelle commande
                </a>

                <a href="/plats"
                    class="px-5 py-2.5 bg-emerald-600/80 hover:bg-emerald-600 text-white border border-emerald-400/30 rounded-lg text-sm font-semibold transition">
                    Consulter la carte
                </a>
            </div>
        </div>

        <div
            class="absolute -right-10 -bottom-10 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none">
        </div>
    </section>

    <!-- Filtre de période -->
    <section class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
        <form method="GET" action="/" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">

                <div>
                    <label for="period" class="block text-xs font-semibold text-slate-600 mb-1">
                        Période
                    </label>

                    <select id="period" name="period"
                        class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        <?php foreach ($periodChoices as $value => $label): ?>
                        <option value="<?= htmlspecialchars($value) ?>"
                            <?= ($period['period'] === $value) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($label) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="date_from" class="block text-xs font-semibold text-slate-600 mb-1">
                        Date début
                    </label>

                    <input id="date_from" type="date" name="date_from"
                        value="<?= htmlspecialchars($period['date_from']) ?>"
                        class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label for="date_to" class="block text-xs font-semibold text-slate-600 mb-1">
                        Date fin
                    </label>

                    <input id="date_to" type="date" name="date_to" value="<?= htmlspecialchars($period['date_to']) ?>"
                        class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div class="flex items-end">
                    <button type="submit"
                        class="w-full px-4 py-2 bg-slate-900 text-white rounded-lg text-sm font-semibold hover:bg-slate-800 transition">
                        Appliquer
                    </button>
                </div>
            </div>
        </form>
    </section>

    <!-- KPI Dashboard -->
    <section>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
            <h2 class="text-lg font-bold text-slate-900">
                Indicateurs
            </h2>

            <p class="text-xs text-slate-500">
                <?= htmlspecialchars($period['label']) ?>
                — du <?= htmlspecialchars($period['date_from']) ?>
                au <?= htmlspecialchars($period['date_to']) ?>
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

            <article class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                    Commandes
                </p>

                <p class="mt-2 text-3xl font-extrabold text-slate-900">
                    <?= (int) ($dashboard['orders_count'] ?? 0) ?>
                </p>

                <p class="mt-1 text-xs text-slate-500">
                    Hors commandes annulées
                </p>
            </article>

            <article class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                    Chiffre d’affaires
                </p>

                <p class="mt-2 text-3xl font-extrabold text-emerald-700">
                    <?= number_format((float) ($dashboard['revenue'] ?? 0), 0, ',', ' ') ?> Ar
                </p>

                <p class="mt-1 text-xs text-slate-500">
                    Hors commandes annulées
                </p>
            </article>

            <article class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                    Commandes en attente
                </p>

                <p class="mt-2 text-3xl font-extrabold text-amber-700">
                    <?= (int) ($dashboard['pending_count'] ?? 0) ?>
                </p>

                <p class="mt-1 text-xs text-slate-500">
                    EN_ATTENTE et EN_PREPARATION
                </p>
            </article>
        </div>
    </section>
    <!-- Alertes du tableau de bord -->
    <?php
    $canViewStockAlerts = in_array($userRole, ['MANAGER', 'ADMIN'], true);
    $alertCount = (int) ($alerts['overdue_orders_count'] ?? 0);

    if ($canViewStockAlerts) {
        $alertCount += (int) ($alerts['low_stock_count'] ?? 0);
        $alertCount += (int) ($alerts['out_of_stock_count'] ?? 0);
    }
    ?>

    <section class="space-y-4">
        <h2 class="text-lg font-bold text-slate-900">Alertes</h2>

        <?php if ($alertCount === 0): ?>
        <div class="rounded-xl border border-slate-200 bg-white p-5 text-sm text-slate-600">
            Aucune alerte pour le moment.
        </div>
        <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?php if (in_array($userRole, ['MANAGER', 'ADMIN'], true)): ?>
            <?php if ((int) ($alerts['low_stock_count'] ?? 0) > 0): ?>
            <article class="flex items-start gap-4 rounded-xl border border-amber-200 bg-white p-5 shadow-sm">
                <svg aria-hidden="true" class="mt-0.5 h-6 w-6 shrink-0 text-amber-700" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M12 9v3m0 4h.01M10.3 3.86 1.82 18.5A2 2 0 0 0 3.55 21h16.9a2 2 0 0 0 1.73-2.5L13.7 3.86a2 2 0 0 0-3.4 0Z" />
                </svg>
                <div class="flex-1">
                    <h3 class="font-semibold text-slate-900">Stock bas</h3>
                    <p class="mt-1 text-sm text-slate-600">
                        <?= (int) $alerts['low_stock_count'] ?> plat(s) sous le seuil.
                    </p>
                    <a href="/stocks?state=low"
                        class="mt-3 inline-flex text-sm font-semibold text-emerald-700 underline">
                        Voir les stocks bas
                    </a>
                </div>
            </article>
            <?php endif; ?>

            <?php if ((int) ($alerts['out_of_stock_count'] ?? 0) > 0): ?>
            <article class="flex items-start gap-4 rounded-xl border border-rose-200 bg-white p-5 shadow-sm">
                <svg aria-hidden="true" class="mt-0.5 h-6 w-6 shrink-0 text-rose-700" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9" stroke-width="1.8" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m9 9 6 6m0-6-6 6" />
                </svg>
                <div class="flex-1">
                    <h3 class="font-semibold text-slate-900">Rupture de stock</h3>
                    <p class="mt-1 text-sm text-slate-600">
                        <?= (int) $alerts['out_of_stock_count'] ?> plat(s) sans stock.
                    </p>
                    <a href="/stocks?state=rupture"
                        class="mt-3 inline-flex text-sm font-semibold text-emerald-700 underline">
                        Voir les ruptures
                    </a>
                </div>
            </article>
            <?php endif; ?>
            <?php endif; ?>

            <?php if ((int) ($alerts['overdue_orders_count'] ?? 0) > 0): ?>
            <article class="flex items-start gap-4 rounded-xl border border-rose-200 bg-white p-5 shadow-sm">
                <svg aria-hidden="true" class="mt-0.5 h-6 w-6 shrink-0 text-rose-700" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9" stroke-width="1.8" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 7v5l3 2" />
                </svg>
                <div class="flex-1">
                    <h3 class="font-semibold text-slate-900">Commandes en retard</h3>
                    <p class="mt-1 text-sm text-slate-600">
                        <?= (int) $alerts['overdue_orders_count'] ?> commande(s) en attente depuis un jour précédent.
                    </p>
                    <a href="/orders?overdue=1"
                        class="mt-3 inline-flex text-sm font-semibold text-emerald-700 underline">
                        Voir les commandes en retard
                    </a>
                </div>
            </article>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </section>

    <!-- Graphique d'évolution -->
    <section class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
            <div>
                <h2 class="text-lg font-bold text-slate-900">
                    Évolution de l’activité
                </h2>

                <p class="text-xs text-slate-500 mt-1">
                    Chiffre d’affaires par période
                </p>
            </div>

            <span class="text-xs text-slate-500">
                <?= htmlspecialchars($period['label']) ?>
            </span>
        </div>

        <div id="dashboardChartLoading" class="py-12 text-center text-sm text-slate-500">
            Chargement du graphique...
        </div>

        <div id="dashboardChartEmpty" class="hidden py-12 text-center text-sm text-slate-500">
            Aucune donnée disponible pour cette période.
        </div>

        <div id="dashboardChartError" class="hidden py-12 text-center text-sm text-rose-600">
            Impossible de charger les données du graphique.
        </div>

        <div id="dashboardChartContainer" class="hidden relative w-full h-80">
            <canvas id="dashboardEvolutionChart"></canvas>
        </div>
    </section>

    <!-- Raccourcis rapides -->
    <section>
        <h2 class="text-lg font-bold text-slate-900 mb-4">
            Accès directs aux modules
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

            <!-- Plats -->
            <a href="/plats"
                class="group bg-white p-6 rounded-xl border border-slate-200 shadow-sm hover:border-emerald-500 hover:shadow-md transition">
                <div
                    class="w-12 h-12 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:scale-105 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18.5 16.5 18c-1.746 0-3.332 0-4.5 1.253" />
                    </svg>
                </div>

                <h3 class="mt-4 font-semibold text-slate-900 group-hover:text-emerald-700 transition">
                    Plats & Spécialités
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Mise à jour des prix, gestion des disponibilités et organisation par catégories.
                </p>

                <span class="mt-4 inline-flex items-center text-xs font-semibold text-emerald-600">
                    Gérer le menu &rarr;
                </span>
            </a>

            <!-- Commandes -->
            <a href="/orders"
                class="group bg-white p-6 rounded-xl border border-slate-200 shadow-sm hover:border-emerald-500 hover:shadow-md transition">
                <div
                    class="w-12 h-12 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center group-hover:scale-105 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                </div>

                <h3 class="mt-4 font-semibold text-slate-900 group-hover:text-emerald-700 transition">
                    Prise de commandes
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Saisie des commandes, calcul des montants et suivi des statuts.
                </p>

                <span class="mt-4 inline-flex items-center text-xs font-semibold text-emerald-600">
                    Voir les commandes &rarr;
                </span>
            </a>

            <?php if ($canViewStockAlerts): ?>
            <!-- Stocks -->
            <a href="/stocks"
                class="group bg-white p-6 rounded-xl border border-slate-200 shadow-sm hover:border-emerald-500 hover:shadow-md transition">
                <div
                    class="w-12 h-12 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center group-hover:scale-105 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>

                <h3 class="mt-4 font-semibold text-slate-900 group-hover:text-emerald-700 transition">
                    Gestion des stocks
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Suivi des quantités disponibles et enregistrement des entrées de stock.
                </p>

                <span class="mt-4 inline-flex items-center text-xs font-semibold text-emerald-600">
                    Gérer les stocks &rarr;
                </span>
            </a>
            <?php endif; ?>

            <?php if ($userRole === 'ADMIN'): ?>
            <!-- Clients -->
            <a href="/customers"
                class="group bg-white p-6 rounded-xl border border-slate-200 shadow-sm hover:border-emerald-500 hover:shadow-md transition">
                <div
                    class="w-12 h-12 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center group-hover:scale-105 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>

                <h3 class="mt-4 font-semibold text-slate-900 group-hover:text-emerald-700 transition">
                    Gestion des clients
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Gestion des fiches clients et de leurs coordonnées.
                </p>

                <span class="mt-4 inline-flex items-center text-xs font-semibold text-emerald-600">
                    Consulter les clients &rarr;
                </span>
            </a>
            <?php endif; ?>
        </div>
    </section>

    <!-- État du service -->
    <section class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-4">
            <div>
                <h2 class="text-base font-bold text-slate-900">
                    État du service en salle
                </h2>

                <p class="text-xs text-slate-500 mt-0.5">
                    Tables actives et dernières opérations enregistrées
                </p>
            </div>

            <span
                class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5 animate-pulse"></span>
                Service ouvert
            </span>
        </div>

        <div
            class="mt-6 flex flex-col items-center justify-center py-8 text-center bg-slate-50 rounded-lg border border-dashed border-slate-200">
            <svg class="w-10 h-10 text-slate-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>

            <p class="text-sm font-medium text-slate-700">
                Prêt pour le prochain enregistrement
            </p>

            <p class="text-xs text-slate-500 mt-1 max-w-sm">
                Sélectionnez un numéro de table ou une vente au comptoir pour démarrer un nouveau ticket.
            </p>

            <div class="mt-4">
                <a href="/orders/create"
                    class="px-4 py-2 bg-emerald-600 text-white rounded-lg text-xs font-semibold hover:bg-emerald-700 transition">
                    Créer une commande
                </a>
            </div>
        </div>
    </section>
</div>

<script>
window.dashboardChartConfig = {
    endpoint: <?= json_encode($chartEndpoint) ?>
};
</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="/js/dashboard-chart.js" defer></script>