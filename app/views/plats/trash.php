<?php $isAdmin = (($_SESSION['user']['role_code'] ?? '') === 'ADMIN'); ?>
<div class="space-y-6">
    <?php
    $breadcrumbs = [
        ['label' => 'Plats & Menu', 'url' => '/plats'],
        ['label' => 'Corbeille', 'url' => null],
    ];
    include __DIR__ . '/../components/breadcrumb.php';
    ?>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Corbeille — Plats</h1>
            <p class="text-sm text-slate-500 mt-1">Plats supprimés logiquement. Restaurez-les ou supprimez-les définitivement.</p>
        </div>
        <a href="/plats" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50 transition">
            Retour aux plats
        </a>
    </div>

    <?php if (empty($plats)): ?>
        <?php
        $emptyTitle = 'La corbeille est vide';
        $emptyMessage = 'Aucun plat n\'a été supprimé logiquement.';
        $emptyActionUrl = '/plats';
        $emptyActionLabel = 'Retour à la liste';
        include __DIR__ . '/../components/empty.php';
        ?>
    <?php else: ?>
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Plat</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Catégorie</th>
                        <th class="px-6 py-3.5 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">Prix</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Supprimé le</th>
                        <th class="px-6 py-3.5 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    <?php foreach ($plats as $plat): ?>
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-slate-900"><?= htmlspecialchars($plat['name']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600"><?= htmlspecialchars($plat['category_name'] ?? 'Sans catégorie') ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-semibold text-slate-900"><?= number_format((float) $plat['price'], 0, ',', ' ') ?> Ar</td>
                            <td class="px-6 py-4 whitespace-nowrap text-xs text-slate-500"><?= htmlspecialchars($plat['deleted_at']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="inline-flex items-center gap-2">
                                    <form method="POST" action="/plats/<?= (int) $plat['id'] ?>/restore" data-guard="true" class="inline">
                                        <?php if (isset($_SESSION['_csrf_token'])): ?>
                                            <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($_SESSION['_csrf_token']) ?>">
                                        <?php endif; ?>
                                        <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md border border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 text-xs font-semibold transition">
                                            Restaurer
                                        </button>
                                    </form>
                                    <?php if ($isAdmin): ?>
                                        <button type="button"
                                            onclick="openConfirmModal('/plats/<?= (int) $plat['id'] ?>/force-delete', 'Suppression définitive', 'Supprimer définitivement le plat « <?= htmlspecialchars(addslashes($plat['name'])) ?> » ? Cette action est irréversible.')"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-semibold transition">
                                            Supprimer définitivement
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php
        $paginationBaseUrl = '/plats/trash';
        $paginationQuery = [];
        include __DIR__ . '/../components/pagination.php';
        ?>
    <?php endif; ?>
</div>
