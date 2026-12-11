<?php
$action = $isEdit ? '/admin/users/' . (int) $user['id'] . '/edit' : '/admin/users/create';
?>
<div class="max-w-xl mx-auto space-y-6">
    <?php
    $breadcrumbs = [
        ['label' => 'Utilisateurs', 'url' => '/admin/users'],
        ['label' => $isEdit ? 'Modifier' : 'Nouvel utilisateur', 'url' => null],
    ];
    include __DIR__ . '/../../components/breadcrumb.php';
    ?>

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900"><?= $isEdit ? 'Modifier l\'utilisateur' : 'Nouvel utilisateur' ?></h1>
            <p class="text-sm text-slate-500 mt-1">Définissez les informations du compte et son rôle.</p>
        </div>
        <a href="/admin/users" class="text-sm font-medium text-slate-600 hover:text-slate-900">Retour</a>
    </div>

    <form method="POST" action="<?= $action ?>" data-guard="true" class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-5">
        <?php if (isset($_SESSION['_csrf_token'])): ?>
            <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($_SESSION['_csrf_token']) ?>">
        <?php endif; ?>

        <div>
            <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">Nom complet</label>
            <input type="text" id="name" name="name" required minlength="2" maxlength="100"
                value="<?= htmlspecialchars((string) ($user['name'] ?? '')) ?>"
                class="w-full px-3.5 py-2.5 rounded-lg border <?= isset($errors['name']) ? 'border-rose-500 bg-rose-50/40' : 'border-slate-300' ?> text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <?php if (isset($errors['name'])): ?>
                <p class="mt-1.5 text-xs font-medium text-rose-600"><?= htmlspecialchars($errors['name']) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Adresse email</label>
            <input type="email" id="email" name="email" required maxlength="191"
                value="<?= htmlspecialchars((string) ($user['email'] ?? '')) ?>"
                class="w-full px-3.5 py-2.5 rounded-lg border <?= isset($errors['email']) ? 'border-rose-500 bg-rose-50/40' : 'border-slate-300' ?> text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <?php if (isset($errors['email'])): ?>
                <p class="mt-1.5 text-xs font-medium text-rose-600"><?= htmlspecialchars($errors['email']) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="role_id" class="block text-sm font-semibold text-slate-700 mb-1.5">Rôle</label>
            <select id="role_id" name="role_id" required
                class="w-full px-3.5 py-2.5 rounded-lg border <?= isset($errors['role_id']) ? 'border-rose-500 bg-rose-50/40' : 'border-slate-300' ?> text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <?php foreach ($roles as $role): ?>
                    <option value="<?= (int) $role['id'] ?>" <?= ((string) ($user['role_id'] ?? '') === (string) $role['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($role['label']) ?> (<?= htmlspecialchars($role['code']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['role_id'])): ?>
                <p class="mt-1.5 text-xs font-medium text-rose-600"><?= htmlspecialchars($errors['role_id']) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">
                <?= $isEdit ? 'Nouveau mot de passe (laisser vide pour ne pas changer)' : 'Mot de passe' ?>
            </label>
            <input type="password" id="password" name="password" <?= $isEdit ? '' : 'required' ?> minlength="6" maxlength="100"
                class="w-full px-3.5 py-2.5 rounded-lg border <?= isset($errors['password']) ? 'border-rose-500 bg-rose-50/40' : 'border-slate-300' ?> text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <?php if (isset($errors['password'])): ?>
                <p class="mt-1.5 text-xs font-medium text-rose-600"><?= htmlspecialchars($errors['password']) ?></p>
            <?php endif; ?>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2 border-t border-slate-100">
            <a href="/admin/users" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                Annuler
            </a>
            <button type="submit" class="px-5 py-2 bg-emerald-600 text-white rounded-lg text-sm font-semibold hover:bg-emerald-700 transition shadow-sm">
                <?= $isEdit ? 'Enregistrer' : 'Créer l\'utilisateur' ?>
            </button>
        </div>
    </form>
</div>
