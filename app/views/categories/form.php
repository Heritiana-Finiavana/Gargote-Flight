<?php
$action = $isEdit ? '/categories/' . (int) $category['id'] . '/edit' : '/categories/create';
?>
<div class="max-w-xl mx-auto space-y-6">
    <?php
    $breadcrumbs = [
        ['label' => 'Catégories', 'url' => '/categories'],
        ['label' => $isEdit ? 'Modifier' : 'Nouvelle catégorie', 'url' => null],
    ];
    include __DIR__ . '/../components/breadcrumb.php';
    ?>
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900"><?= $isEdit ? 'Modifier la catégorie' : 'Nouvelle catégorie' ?></h1>
            <p class="text-sm text-slate-500 mt-1">Définissez un libellé clair pour classer les plats de la gargote.</p>
        </div>
        <a href="/categories" class="text-sm font-medium text-slate-600 hover:text-slate-900">Retour</a>
    </div>

    <form method="POST" action="<?= $action ?>" data-guard="true" class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-5">
        <?php if (isset($_SESSION['_csrf_token'])): ?>
            <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($_SESSION['_csrf_token']) ?>">
        <?php endif; ?>

        <div>
            <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">Nom de la catégorie</label>
            <input
                type="text"
                id="name"
                name="name"
                required
                maxlength="80"
                value="<?= htmlspecialchars((string) ($category['name'] ?? '')) ?>"
                placeholder="Ex : Plats Traditionnels"
                class="w-full px-3.5 py-2.5 rounded-lg border <?= isset($errors['name']) ? 'border-rose-500 bg-rose-50/40' : 'border-slate-300' ?> text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
            >
            <?php if (isset($errors['name'])): ?>
                <p class="mt-1.5 text-xs font-medium text-rose-600"><?= htmlspecialchars($errors['name']) ?></p>
            <?php endif; ?>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2 border-t border-slate-100">
            <a href="/categories" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                Annuler
            </a>
            <button type="submit" class="inline-flex items-center gap-2 px-5 py-2 bg-emerald-600 text-white rounded-lg text-sm font-semibold hover:bg-emerald-700 transition shadow-sm">
                <span><?= $isEdit ? 'Enregistrer' : 'Créer la catégorie' ?></span>
            </button>
        </div>
    </form>
</div>
