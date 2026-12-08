<div class="max-w-md mx-auto space-y-6 py-4">
    <div class="text-center">
        <h1 class="text-2xl font-bold text-slate-900">Nouveau mot de passe</h1>
        <p class="text-sm text-slate-500 mt-1">Définissez un nouveau mot de passe sécurisé pour votre compte.</p>
    </div>

    <?php if (!$isValid): ?>
        <?php
        $errorTitle = 'Lien invalide ou expiré';
        $errorMessage = 'Ce jeton de réinitialisation a déjà été utilisé ou a expiré (durée limite : 1 heure).';
        $errorRetryUrl = '/forgot-password';
        include __DIR__ . '/../components/error.php';
        ?>
    <?php else: ?>
        <form method="POST" action="/reset-password/<?= htmlspecialchars($token) ?>" data-guard="true" class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
            <?php if (isset($_SESSION['_csrf_token'])): ?>
                <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($_SESSION['_csrf_token']) ?>">
            <?php endif; ?>

            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Nouveau mot de passe</label>
                <input type="password" id="password" name="password" required minlength="6"
                    class="w-full px-3.5 py-2.5 rounded-lg border <?= isset($errors['password']) ? 'border-rose-500 bg-rose-50/40' : 'border-slate-300' ?> text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <?php if (isset($errors['password'])): ?>
                    <p class="mt-1.5 text-xs font-medium text-rose-600"><?= htmlspecialchars($errors['password']) ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="confirm_password" class="block text-sm font-semibold text-slate-700 mb-1.5">Confirmer le mot de passe</label>
                <input type="password" id="confirm_password" name="confirm_password" required minlength="6"
                    class="w-full px-3.5 py-2.5 rounded-lg border <?= isset($errors['confirm_password']) ? 'border-rose-500 bg-rose-50/40' : 'border-slate-300' ?> text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <?php if (isset($errors['confirm_password'])): ?>
                    <p class="mt-1.5 text-xs font-medium text-rose-600"><?= htmlspecialchars($errors['confirm_password']) ?></p>
                <?php endif; ?>
            </div>

            <button type="submit" class="w-full px-4 py-2.5 bg-emerald-600 text-white rounded-lg text-sm font-semibold hover:bg-emerald-700 transition shadow-sm">
                Réinitialiser le mot de passe
            </button>
        </form>
    <?php endif; ?>
</div>
