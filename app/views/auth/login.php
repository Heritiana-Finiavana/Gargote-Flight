<div class="max-w-md mx-auto space-y-6 py-4">
    <div class="text-center">
        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-3">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
            </svg>
        </div>
        <h1 class="text-2xl font-bold text-slate-900">Connexion</h1>
        <p class="text-sm text-slate-500 mt-1">Accédez à votre espace GargoteApp.</p>
    </div>

    <form action="/login" method="POST" data-guard="true" class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
        <?php if (isset($_SESSION['_csrf_token'])): ?>
            <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($_SESSION['_csrf_token']) ?>">
        <?php endif; ?>

        <div>
            <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Adresse email</label>
            <input id="email" name="email" type="email" required maxlength="191"
                value="<?= htmlspecialchars((string) ($email ?? '')) ?>"
                placeholder="ex : admin@gargote.local"
                class="w-full px-3.5 py-2.5 rounded-lg border <?= isset($errors['email']) ? 'border-rose-500 bg-rose-50/40' : 'border-slate-300' ?> text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <?php if (isset($errors['email'])): ?>
                <p class="mt-1.5 text-xs font-medium text-rose-600"><?= htmlspecialchars($errors['email']) ?></p>
            <?php endif; ?>

            <?php if (!empty($verificationLink)): ?>
                <a
                    href="<?= htmlspecialchars($verificationLink, ENT_QUOTES, 'UTF-8') ?>"
                    class="mt-2 inline-flex w-full items-center justify-center rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700 transition"
                >
                    Vérifier mon adresse email
                </a>
            <?php endif; ?>
        </div>

        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-sm font-semibold text-slate-700">Mot de passe</label>
                <a href="/forgot-password" class="text-xs font-semibold text-emerald-700 hover:underline">Mot de passe oublié ?</a>
            </div>
            <input id="password" name="password" type="password" required
                class="w-full px-3.5 py-2.5 rounded-lg border <?= isset($errors['password']) ? 'border-rose-500 bg-rose-50/40' : 'border-slate-300' ?> text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <?php if (isset($errors['password'])): ?>
                <p class="mt-1.5 text-xs font-medium text-rose-600"><?= htmlspecialchars($errors['password']) ?></p>
            <?php endif; ?>
        </div>

        <button type="submit" class="w-full px-4 py-2.5 bg-emerald-600 text-white rounded-lg text-sm font-semibold hover:bg-emerald-700 transition shadow-sm">
            Se connecter
        </button>

        <div class="text-center pt-2 border-t border-slate-100 space-y-2">
            <p class="text-xs text-slate-500">
                Pas encore de compte ?
                <a href="/register" class="font-semibold text-emerald-700 hover:underline">Créer un compte</a>
            </p>
            <a href="/" class="inline-flex items-center justify-center gap-1.5 w-full px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-xs font-semibold hover:bg-slate-50 transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Retour à l'accueil
            </a>
        </div>
    </form>
</div>
