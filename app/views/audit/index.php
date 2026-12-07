<?php
$queryBase = $filters;
unset($queryBase['page']);
?>
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Journal d'audit</h1>
            <p class="text-sm text-slate-500 mt-1">Traçabilité des actions sensibles effectuées sur la plateforme.</p>
        </div>
        <span class="inline-flex items-center px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold">
            <?= (int) $pagination['total'] ?> événement(s)
        </span>
    </div>

    <!-- Filtres -->
    <form method="GET" action="/audit-logs" class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm grid grid-cols-1 sm:grid-cols-4 gap-3">
        <input type="text" name="q" value="<?= htmlspecialchars($filters['q']) ?>" placeholder="Rechercher (détails, utilisateur...)"
            class="px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">

        <select name="action" class="px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <option value="">Toutes les actions</option>
            <?php foreach ($actions as $act): ?>
                <option value="<?= htmlspecialchars($act) ?>" <?= ($filters['action'] === $act) ? 'selected' : '' ?>><?= htmlspecialchars($act) ?></option>
            <?php endforeach; ?>
        </select>

        <select name="entity_type" class="px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <option value="">Toutes les entités</option>
            <?php foreach ($entityTypes as $ent): ?>
                <option value="<?= htmlspecialchars($ent) ?>" <?= ($filters['entity_type'] === $ent) ? 'selected' : '' ?>><?= htmlspecialchars($ent) ?></option>
            <?php endforeach; ?>
        </select>

        <div class="flex items-center gap-2">
            <button type="submit" class="flex-1 px-4 py-2 bg-slate-900 text-white rounded-lg text-sm font-semibold hover:bg-slate-800 transition">
                Filtrer
            </button>
            <a href="/audit-logs" class="px-3 py-2 border border-slate-300 rounded-lg text-sm text-slate-600 hover:bg-slate-50 transition">
                Réinitialiser
            </a>
        </div>
    </form>

    <?php if (empty($logs)): ?>
        <?php
        $emptyTitle = 'Aucune entrée d\'audit';
        $emptyMessage = 'Aucun événement ne correspond aux filtres sélectionnés.';
        $emptyActionUrl = null;
        include __DIR__ . '/../components/empty.php';
        ?>
    <?php else: ?>
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Date</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Utilisateur</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Action</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Entité</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Détails</th>
                        <th class="px-5 py-3.5 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    <?php foreach ($logs as $log): ?>
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-5 py-3.5 whitespace-nowrap text-xs text-slate-500"><?= htmlspecialchars($log['created_at']) ?></td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-sm font-medium text-slate-900"><?= htmlspecialchars($log['user_name'] ?? 'Système / Anonyme') ?></td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-slate-100 text-slate-800">
                                    <?= htmlspecialchars($log['action']) ?>
                                </span>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-xs font-mono text-slate-600">
                                <?= htmlspecialchars($log['entity_type']) ?><?= $log['entity_id'] ? ' #' . (int) $log['entity_id'] : '' ?>
                            </td>
                            <td class="px-5 py-3.5 text-sm text-slate-700"><?= htmlspecialchars($log['details'] ?? '-') ?></td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-right text-xs font-mono text-slate-400"><?= htmlspecialchars($log['ip_address'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($pagination['totalPages'] > 1): ?>
            <div class="flex items-center justify-between pt-2">
                <p class="text-xs text-slate-500">
                    Page <?= (int) $pagination['page'] ?> sur <?= (int) $pagination['totalPages'] ?>
                </p>
                <div class="flex gap-1.5">
                    <?php for ($p = 1; $p <= $pagination['totalPages']; $p++): ?>
                        <?php $url = '/audit-logs?' . http_build_query(array_merge($queryBase, ['page' => $p])); ?>
                        <a href="<?= htmlspecialchars($url) ?>"
                            class="px-3 py-1.5 rounded-md text-xs font-semibold border <?= $p === (int) $pagination['page'] ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-50' ?>">
                            <?= $p ?>
                        </a>
                    <?php endfor; ?>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>
