<?php
$action = $isEdit ? '/plats/' . (int) $plat['id'] . '/edit' : '/plats/create';
?>
<div class="max-w-xl mx-auto space-y-6">
    <?php
    $breadcrumbs = [
        ['label' => 'Plats & Menu', 'url' => '/plats'],
        ['label' => $isEdit ? 'Modifier' : 'Nouveau plat', 'url' => null],
    ];
    include __DIR__ . '/../components/breadcrumb.php';
    ?>
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900"><?= $isEdit ? 'Modifier le plat' : 'Nouveau plat' ?></h1>
            <p class="text-sm text-slate-500 mt-1">Renseignez les informations du plat et son statut de disponibilité.</p>
        </div>
        <a href="/plats" class="text-sm font-medium text-slate-600 hover:text-slate-900">Retour</a>
    </div>

    <form method="POST" action="<?= $action ?>" data-guard="true" class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-5">
        <?php if (isset($_SESSION['_csrf_token'])): ?>
            <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($_SESSION['_csrf_token']) ?>">
        <?php endif; ?>

        <div>
            <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">Nom du plat</label>
            <input
                type="text"
                id="name"
                name="name"
                required
                maxlength="100"
                value="<?= htmlspecialchars((string) ($plat['name'] ?? '')) ?>"
                placeholder="Ex : Ravitoto sy Henakisoa"
                class="w-full px-3.5 py-2.5 rounded-lg border <?= isset($errors['name']) ? 'border-rose-500 bg-rose-50/40' : 'border-slate-300' ?> text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"
            >
            <?php if (isset($errors['name'])): ?>
                <p class="mt-1.5 text-xs font-medium text-rose-600"><?= htmlspecialchars($errors['name']) ?></p>
            <?php endif; ?>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="price" class="block text-sm font-semibold text-slate-700 mb-1.5">Prix unitaire (Ar)</label>
                <input
                    type="number"
                    id="price"
                    name="price"
                    step="100"
                    min="1"
                    required
                    value="<?= htmlspecialchars((string) ($plat['price'] ?? '')) ?>"
                    placeholder="12000"
                    class="w-full px-3.5 py-2.5 rounded-lg border <?= isset($errors['price']) ? 'border-rose-500 bg-rose-50/40' : 'border-slate-300' ?> text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"
                >
                <?php if (isset($errors['price'])): ?>
                    <p class="mt-1.5 text-xs font-medium text-rose-600"><?= htmlspecialchars($errors['price']) ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="category_id" class="block text-sm font-semibold text-slate-700 mb-1.5">Catégorie</label>
                <select
                    id="category_id"
                    name="category_id"
                    class="w-full px-3.5 py-2.5 rounded-lg border <?= isset($errors['category_id']) ? 'border-rose-500 bg-rose-50/40' : 'border-slate-300' ?> text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500"
                >
                    <option value="">-- Sans catégorie --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int) $cat['id'] ?>" <?= ((string) ($plat['category_id'] ?? '') === (string) $cat['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['category_id'])): ?>
                    <p class="mt-1.5 text-xs font-medium text-rose-600"><?= htmlspecialchars($errors['category_id']) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <div class="flex items-center gap-2.5 pt-1">
            <input
                type="checkbox"
                id="is_available"
                name="is_available"
                value="1"
                <?= !empty($plat['is_available']) ? 'checked' : '' ?>
                class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"
            >
            <label for="is_available" class="text-sm font-medium text-slate-700">Plat disponible à la commande</label>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2 border-t border-slate-100">
            <a href="/plats" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                Annuler
            </a>
            <button type="submit" class="inline-flex items-center gap-2 px-5 py-2 bg-emerald-600 text-white rounded-lg text-sm font-semibold hover:bg-emerald-700 transition shadow-sm">
                <span><?= $isEdit ? 'Enregistrer' : 'Ajouter le plat' ?></span>
            </button>
        </div>
    </form>
</div>
