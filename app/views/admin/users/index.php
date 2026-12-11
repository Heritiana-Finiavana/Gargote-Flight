<?php $currentAdminId = (int) ($_SESSION['user']['id'] ?? 0); ?>
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Gestion des utilisateurs</h1>
            <p class="text-sm text-slate-500 mt-1">Administrez les comptes utilisateurs et attribuez les rôles d'accès.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="/admin/users/trash" class="inline-flex items-center gap-1.5 px-3.5 py-2.5 bg-white border border-slate-300 text-slate-700 rounded-lg text-sm font-semibold hover:bg-slate-50 transition">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
                Corbeille (<?= (int) ($trashedCount ?? 0) ?>)
            </a>
            <a href="/admin/users/create" class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 text-white rounded-lg text-sm font-semibold hover:bg-emerald-700 transition shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Nouvel utilisateur
            </a>
        </div>
    </div>

    <form method="GET" action="/admin/users" class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm grid grid-cols-1 sm:grid-cols-4 gap-3">
        <input type="hidden" name="sort" value="<?= htmlspecialchars($filters['sort'] ?? 'name') ?>">
        <input type="hidden" name="dir" value="<?= htmlspecialchars($filters['dir'] ?? 'ASC') ?>">
        <input type="hidden" name="per_page" value="<?= (int) ($pagination['perPage'] ?? 10) ?>">

        <input type="text" name="q" data-debounce-search="true" value="<?= htmlspecialchars($filters['q'] ?? '') ?>" placeholder="Rechercher par nom ou email..."
            class="sm:col-span-2 px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">

        <select name="role_id" class="px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <option value="">Tous les rôles</option>
            <?php foreach ($roles as $role): ?>
                <option value="<?= (int) $role['id'] ?>" <?= ((string) ($filters['role_id'] ?? '') === (string) $role['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($role['label']) ?> (<?= htmlspecialchars($role['code']) ?>)
                </option>
            <?php endforeach; ?>
        </select>

        <div class="flex items-center gap-2">
            <button type="submit" class="flex-1 px-4 py-2 bg-slate-900 text-white rounded-lg text-sm font-semibold hover:bg-slate-800 transition">
                Filtrer
            </button>
            <a href="/admin/users" class="px-3 py-2 border border-slate-300 rounded-lg text-sm text-slate-600 hover:bg-slate-50 transition">
                Réinitialiser
            </a>
        </div>
    </form>

    <?php if (empty($users)): ?>
        <?php
        $emptyTitle = 'Aucun utilisateur trouvé';
        $emptyMessage = 'Aucun compte ne correspond aux critères sélectionnés.';
        $emptyActionUrl = '/admin/users/create';
        $emptyActionLabel = 'Créer un utilisateur';
        include __DIR__ . '/../../components/empty.php';
        ?>
    <?php else: ?>
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <?php $sortBaseUrl = '/admin/users'; $sortFilters = array_merge($filters, ['per_page' => $pagination['perPage'] ?? 10]); ?>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">
                            <?php $sortLabel = 'Nom'; $sortField = 'name'; $sortAlign = 'left'; include __DIR__ . '/../../components/sort_header.php'; ?>
                        </th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">
                            <?php $sortLabel = 'Email'; $sortField = 'email'; $sortAlign = 'left'; include __DIR__ . '/../../components/sort_header.php'; ?>
                        </th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">
                            <?php $sortLabel = 'Rôle'; $sortField = 'role'; $sortAlign = 'left'; include __DIR__ . '/../../components/sort_header.php'; ?>
                        </th>
                        <th class="px-6 py-3.5 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    <?php foreach ($users as $u): ?>
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-slate-900">
                                <?= htmlspecialchars($u['name']) ?>
                                <?php if ((int) $u['id'] === $currentAdminId): ?>
                                    <span class="ml-1.5 inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Vous</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600"><?= htmlspecialchars($u['email']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold <?= $u['role_code'] === 'ADMIN' ? 'bg-rose-50 text-rose-700 border border-rose-200' : ($u['role_code'] === 'MANAGER' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-slate-100 text-slate-700 border border-slate-200') ?>">
                                    <?= htmlspecialchars($u['role_label']) ?> (<?= htmlspecialchars($u['role_code']) ?>)
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="inline-flex items-center gap-2">
                                    <a href="/admin/users/<?= (int) $u['id'] ?>/edit" class="px-3 py-1.5 rounded-md border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs font-semibold transition">
                                        Modifier
                                    </a>
                                    <?php if ((int) $u['id'] !== $currentAdminId): ?>
                                        <button type="button"
                                            onclick="openConfirmModal('/admin/users/<?= (int) $u['id'] ?>/delete', 'Supprimer l\'utilisateur', 'Déplacer « <?= htmlspecialchars(addslashes($u['name'])) ?> » dans la corbeille ?')"
                                            class="px-3 py-1.5 rounded-md border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-semibold transition">
                                            Supprimer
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
        $paginationBaseUrl = '/admin/users';
        $paginationQuery = $filters;
        include __DIR__ . '/../../components/pagination.php';
        ?>
    <?php endif; ?>
</div>
