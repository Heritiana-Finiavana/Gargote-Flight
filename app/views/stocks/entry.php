<div class="max-w-xl mx-auto space-y-6">
    <?php
    $breadcrumbs = [
        ['label' => 'Stocks', 'url' => '/stocks'],
        ['label' => 'Entrée de stock', 'url' => null],
    ];
    include __DIR__ . '/../components/breadcrumb.php';
    ?>
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Entrée de stock</h1>
            <p class="text-sm text-slate-500 mt-1">Ajoutez des quantités disponibles pour un plat de la carte.</p>
        </div>
        <a href="/stocks" class="text-sm font-medium text-slate-600 hover:text-slate-900">Retour aux stocks</a>
    </div>

    <form method="POST" action="/stocks/entry" data-guard="true" class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-5">
        <?php if (isset($_SESSION['_csrf_token'])): ?>
            <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($_SESSION['_csrf_token']) ?>">
        <?php endif; ?>

        <div>
            <label for="plat_id" class="block text-sm font-semibold text-slate-700 mb-1.5">Plat / Produit</label>
            <select id="plat_id" name="plat_id" required
                class="w-full px-3.5 py-2.5 rounded-lg border <?= isset($errors['plat_id']) ? 'border-rose-500 bg-rose-50/40' : 'border-slate-300' ?> text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <option value="">-- Sélectionner un plat --</option>
                <?php foreach ($plats as $plat): ?>
                    <option value="<?= (int) $plat['id'] ?>" <?= ((string) ($form['plat_id'] ?? '') === (string) $plat['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($plat['name']) ?> (Stock actuel : <?= (int) ($plat['stock_quantity'] ?? 0) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['plat_id'])): ?>
                <p class="mt-1.5 text-xs font-medium text-rose-600"><?= htmlspecialchars($errors['plat_id']) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="quantity" class="block text-sm font-semibold text-slate-700 mb-1.5">Quantité à ajouter</label>
            <input type="number" id="quantity" name="quantity" min="1" step="1" required
                value="<?= htmlspecialchars((string) ($form['quantity'] ?? '')) ?>"
                placeholder="Ex : 15"
                class="w-full px-3.5 py-2.5 rounded-lg border <?= isset($errors['quantity']) ? 'border-rose-500 bg-rose-50/40' : 'border-slate-300' ?> text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <?php if (isset($errors['quantity'])): ?>
                <p class="mt-1.5 text-xs font-medium text-rose-600"><?= htmlspecialchars($errors['quantity']) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="reason" class="block text-sm font-semibold text-slate-700 mb-1.5">Motif / Observation (optionnel)</label>
            <input type="text" id="reason" name="reason" maxlength="255"
                value="<?= htmlspecialchars((string) ($form['reason'] ?? '')) ?>"
                placeholder="Ex : Préparation du midi / Réapprovisionnement"
                class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
        </div>

        <div class="flex items-center justify-end gap-3 pt-2 border-t border-slate-100">
            <a href="/stocks" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                Annuler
            </a>
            <button type="submit" class="px-5 py-2 bg-emerald-600 text-white rounded-lg text-sm font-semibold hover:bg-emerald-700 transition shadow-sm">
                Enregistrer l'entrée
            </button>
        </div>
    </form>
</div>
