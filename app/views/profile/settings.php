<?php
use app\utils\I18n;
$currentLang = $settings['language'] ?? I18n::locale();
?>
<div class="max-w-2xl mx-auto space-y-6">
    <?php
    $breadcrumbs = [
        ['label' => I18n::t('nav.profile'), 'url' => I18n::url('/profile')],
        ['label' => I18n::t('nav.settings'), 'url' => null],
    ];
    include __DIR__ . '/../components/breadcrumb.php';
    ?>
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900"><?= htmlspecialchars(I18n::t('title.settings')) ?></h1>
            <p class="text-sm text-slate-500 mt-1">Personnalisez votre langue, vos notifications et vos préférences d'interface.</p>
        </div>
        <a href="<?= htmlspecialchars(I18n::url('/profile')) ?>" class="text-sm font-medium text-slate-600 hover:text-slate-900"><?= htmlspecialchars(I18n::t('nav.profile')) ?></a>
    </div>

    <form method="POST" action="<?= htmlspecialchars(I18n::url('/settings')) ?>" data-guard="true" class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-5">
        <?php if (isset($_SESSION['_csrf_token'])): ?>
            <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($_SESSION['_csrf_token']) ?>">
        <?php endif; ?>

        <div>
            <label for="language" class="block text-sm font-semibold text-slate-700 mb-1.5">Langue de l'interface / Interface Language</label>
            <select id="language" name="language" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <option value="fr" <?= ($currentLang === 'fr') ? 'selected' : '' ?>>Français (/fr)</option>
                <option value="en" <?= ($currentLang === 'en') ? 'selected' : '' ?>>English (/en)</option>
            </select>
        </div>

        <div class="space-y-3 pt-2 border-t border-slate-100">
            <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" name="notifications_enabled" value="1" <?= !empty($settings['notifications_enabled']) ? 'checked' : '' ?>
                    class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                <span class="text-sm text-slate-700 font-medium">Activer les notifications de confirmation / succès</span>
            </label>

            <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" name="compact_mode" value="1" <?= !empty($settings['compact_mode']) ? 'checked' : '' ?>
                    class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                <span class="text-sm text-slate-700 font-medium">Activer l'affichage compact dans les tableaux</span>
            </label>

            <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" name="confirm_actions" value="1" <?= !empty($settings['confirm_actions']) ? 'checked' : '' ?>
                    class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                <span class="text-sm text-slate-700 font-medium">Toujours demander confirmation avant suppression ou annulation</span>
            </label>
        </div>

        <div class="flex justify-end pt-3 border-t border-slate-100">
            <button type="submit" class="px-5 py-2 bg-emerald-600 text-white rounded-lg text-sm font-semibold hover:bg-emerald-700 transition shadow-sm">
                Enregistrer les préférences
            </button>
        </div>
    </form>
</div>
