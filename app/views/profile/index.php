<div class="max-w-3xl mx-auto space-y-6">
    <?php
    $breadcrumbs = [
        ['label' => 'Mon profil', 'url' => null],
    ];
    include __DIR__ . '/../components/breadcrumb.php';
    ?>
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900"><?= htmlspecialchars(\app\utils\I18n::t('title.profile')) ?></h1>
            <p class="text-sm text-slate-500 mt-1">Consultez et modifiez vos informations personnelles et votre mot de passe.</p>
        </div>
        <a href="/settings" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-xs font-semibold hover:bg-slate-50 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            Paramètres
        </a>
    </div>

    <?php if (!$user): ?>
        <?php
        $emptyTitle = 'Aucune session utilisateur active';
        $emptyMessage = 'Connectez-vous à votre compte pour consulter et modifier votre profil personnel.';
        $emptyActionUrl = '/login';
        $emptyActionLabel = 'Se connecter';
        include __DIR__ . '/../components/empty.php';
        ?>
    <?php else: ?>
        <!-- Informations du compte -->
        <form method="POST" action="/profile" data-guard="true" class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-5">
            <?php if (isset($_SESSION['_csrf_token'])): ?>
                <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($_SESSION['_csrf_token']) ?>">
            <?php endif; ?>

            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Informations générales</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Rôle actuel : <span class="font-semibold text-emerald-700"><?= htmlspecialchars($user['role_label']) ?></span></p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">Nom complet</label>
                    <input type="text" id="name" name="name" required maxlength="100" value="<?= htmlspecialchars((string) $user['name']) ?>"
                        class="w-full px-3.5 py-2.5 rounded-lg border <?= isset($profileErrors['name']) ? 'border-rose-500 bg-rose-50/40' : 'border-slate-300' ?> text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <?php if (isset($profileErrors['name'])): ?>
                        <p class="mt-1.5 text-xs font-medium text-rose-600"><?= htmlspecialchars($profileErrors['name']) ?></p>
                    <?php endif; ?>
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Adresse email</label>
                    <input type="email" id="email" name="email" required maxlength="191" value="<?= htmlspecialchars((string) $user['email']) ?>"
                        class="w-full px-3.5 py-2.5 rounded-lg border <?= isset($profileErrors['email']) ? 'border-rose-500 bg-rose-50/40' : 'border-slate-300' ?> text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <?php if (isset($profileErrors['email'])): ?>
                        <p class="mt-1.5 text-xs font-medium text-rose-600"><?= htmlspecialchars($profileErrors['email']) ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="px-5 py-2 bg-emerald-600 text-white rounded-lg text-sm font-semibold hover:bg-emerald-700 transition shadow-sm">
                    Mettre à jour le profil
                </button>
            </div>
        </form>

        <!-- Changement de mot de passe -->
        <form method="POST" action="/profile/password" data-guard="true" class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-5">
            <?php if (isset($_SESSION['_csrf_token'])): ?>
                <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($_SESSION['_csrf_token']) ?>">
            <?php endif; ?>

            <div class="border-b border-slate-100 pb-4">
                <h2 class="text-base font-bold text-slate-900">Sécurité &amp; Mot de passe</h2>
                <p class="text-xs text-slate-500 mt-0.5">Choisissez un mot de passe d'au moins 6 caractères.</p>
            </div>

            <div>
                <label for="current_password" class="block text-sm font-semibold text-slate-700 mb-1.5">Mot de passe actuel</label>
                <input type="password" id="current_password" name="current_password" required
                    class="w-full px-3.5 py-2.5 rounded-lg border <?= isset($passwordErrors['current_password']) ? 'border-rose-500 bg-rose-50/40' : 'border-slate-300' ?> text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <?php if (isset($passwordErrors['current_password'])): ?>
                    <p class="mt-1.5 text-xs font-medium text-rose-600"><?= htmlspecialchars($passwordErrors['current_password']) ?></p>
                <?php endif; ?>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="new_password" class="block text-sm font-semibold text-slate-700 mb-1.5">Nouveau mot de passe</label>
                    <input type="password" id="new_password" name="new_password" required minlength="6"
                        class="w-full px-3.5 py-2.5 rounded-lg border <?= isset($passwordErrors['new_password']) ? 'border-rose-500 bg-rose-50/40' : 'border-slate-300' ?> text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <?php if (isset($passwordErrors['new_password'])): ?>
                        <p class="mt-1.5 text-xs font-medium text-rose-600"><?= htmlspecialchars($passwordErrors['new_password']) ?></p>
                    <?php endif; ?>
                </div>

                <div>
                    <label for="confirm_password" class="block text-sm font-semibold text-slate-700 mb-1.5">Confirmer le mot de passe</label>
                    <input type="password" id="confirm_password" name="confirm_password" required minlength="6"
                        class="w-full px-3.5 py-2.5 rounded-lg border <?= isset($passwordErrors['confirm_password']) ? 'border-rose-500 bg-rose-50/40' : 'border-slate-300' ?> text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <?php if (isset($passwordErrors['confirm_password'])): ?>
                        <p class="mt-1.5 text-xs font-medium text-rose-600"><?= htmlspecialchars($passwordErrors['confirm_password']) ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="flex items-center justify-between pt-2">
                <a href="/forgot-password" class="text-xs font-semibold text-emerald-700 hover:underline">Mot de passe oublié ?</a>
                <button type="submit" class="px-5 py-2 bg-slate-900 text-white rounded-lg text-sm font-semibold hover:bg-slate-800 transition shadow-sm">
                    Changer le mot de passe
                </button>
            </div>
        </form>
    <?php endif; ?>
</div>
