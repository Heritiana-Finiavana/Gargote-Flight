<div class="max-w-md mx-auto space-y-6 py-4">
    <div class="text-center">
        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-3">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
            </svg>
        </div>
        <h1 class="text-2xl font-bold text-slate-900">Mot de passe oublié</h1>
        <p class="text-sm text-slate-500 mt-1">Entrez votre adresse email pour générer un lien de réinitialisation.</p>
    </div>

    <?php if (!empty($resetLink)): ?>
        <div class="p-4 rounded-xl bg-blue-50 border border-blue-200 text-blue-900 space-y-2">
            <p class="text-xs font-bold uppercase tracking-wider text-blue-700">Simulation d'envoi d'email (Dev)</p>
            <p class="text-xs text-blue-800">En environnement local sans serveur SMTP, utilisez directement ce lien :</p>
            <a href="<?= htmlspecialchars($resetLink) ?>" class="block text-xs font-semibold text-blue-700 underline break-all">
                <?= htmlspecialchars($resetLink) ?>
            </a>
        </div>
    <?php endif; ?>

    <form method="POST" action="/forgot-password" data-guard="true" class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
        <?php if (isset($_SESSION['_csrf_token'])): ?>
            <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($_SESSION['_csrf_token']) ?>">
        <?php endif; ?>

        <div>
            <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Adresse email</label>
            <input type="email" id="email" name="email" required value="<?= htmlspecialchars($email) ?>"
                placeholder="ex : admin@gargote.local"
                class="w-full px-3.5 py-2.5 rounded-lg border <?= isset($errors['email']) ? 'border-rose-500 bg-rose-50/40' : 'border-slate-300' ?> text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <?php if (isset($errors['email'])): ?>
                <p class="mt-1.5 text-xs font-medium text-rose-600"><?= htmlspecialchars($errors['email']) ?></p>
            <?php endif; ?>
        </div>

        <button type="submit" class="w-full px-4 py-2.5 bg-emerald-600 text-white rounded-lg text-sm font-semibold hover:bg-emerald-700 transition shadow-sm">
            Envoyer le lien de réinitialisation
        </button>

        <div class="text-center pt-2">
            <a href="/login" class="text-xs font-semibold text-slate-600 hover:text-slate-900">Retour à la connexion</a>
        </div>
    </form>
</div>
