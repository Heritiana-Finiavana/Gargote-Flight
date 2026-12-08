<div class="max-w-3xl mx-auto space-y-6">
    <?php
    $breadcrumbs = [
        ['label' => 'Commandes', 'url' => '/orders'],
        ['label' => 'Nouvelle commande', 'url' => null],
    ];
    include __DIR__ . '/../components/breadcrumb.php';
    ?>
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Nouvelle commande</h1>
            <p class="text-sm text-slate-500 mt-1">La création d'une commande déduit automatiquement les quantités du
                stock.</p>
        </div>
        <a href="/orders" class="text-sm font-medium text-slate-600 hover:text-slate-900">Retour aux commandes</a>
    </div>

    <?php if (!empty($errors['lines'])): ?>
    <div class="p-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-sm font-medium">
        <?= htmlspecialchars($errors['lines']) ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="/orders/create" data-guard="true"
        class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-6">
        <?php if (isset($_SESSION['_csrf_token'])): ?>
        <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($_SESSION['_csrf_token']) ?>">
        <?php endif; ?>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="table_number" class="block text-sm font-semibold text-slate-700 mb-1.5">Table /
                    Comptoir</label>
                <input type="text" id="table_number" name="table_number" required maxlength="100"
                    value="<?= htmlspecialchars((string) ($form['table_number'] ?? '')) ?>" placeholder="Ex : Table 02"
                    class="w-full px-3.5 py-2.5 rounded-lg border <?= isset($errors['table_number']) ? 'border-rose-500 bg-rose-50/40' : 'border-slate-300' ?> text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <?php if (isset($errors['table_number'])): ?>
                <p class="mt-1 text-xs font-medium text-rose-600"><?= htmlspecialchars($errors['table_number']) ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="customer_id" class="block text-sm font-semibold text-slate-700 mb-1.5">Client</label>
                <select id="customer_id" name="customer_id"
                    class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="">Client de passage</option>
                    <?php foreach ($customers as $cust): ?>
                    <option value="<?= (int) $cust['id'] ?>"
                        <?= ((string) ($form['customer_id'] ?? '') === (string) $cust['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cust['name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="date_order" class="block text-sm font-semibold text-slate-700 mb-1.5">Date</label>
                <input type="date" id="date_order" name="date_order" required
                    value="<?= htmlspecialchars((string) ($form['date_order'] ?? date('Y-m-d'))) ?>"
                    class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
        </div>

        <!-- Lignes de commande -->
        <div class="space-y-3 border-t border-slate-100 pt-5">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Plats commandés</h2>
                <button type="button" onclick="addOrderLine()"
                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-semibold transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Ajouter une ligne
                </button>
            </div>

            <div id="orderLinesContainer" class="space-y-2.5">
                <?php $formLines = !empty($form['lines']) ? $form['lines'] : [['plat_id' => '', 'quantity' => 1, 'unit_price' => '']]; ?>
                <?php foreach ($formLines as $fLine): ?>
                <div class="order-line grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-center">
                    <div class="sm:col-span-7">
                        <select name="plat_id[]" required onchange="updateDefaultPrice(this); recalcOrderTotal()"
                            class="plat-select w-full px-3 py-2 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <option value="" data-price="0">-- Choisir un plat --</option>
                            <?php foreach ($plats as $plat): ?>
                            <?php $stockQty = (int) ($plat['stock_quantity'] ?? 0); ?>
                            <option value="<?= (int) $plat['id'] ?>" data-price="<?= (float) $plat['price'] ?>"
                                <?= ((string) ($fLine['plat_id'] ?? '') === (string) $plat['id']) ? 'selected' : '' ?>
                                <?= $stockQty <= 0 ? 'disabled' : '' ?>>
                                <?= htmlspecialchars($plat['name']) ?> —
                                <?= number_format((float) $plat['price'], 0, ',', ' ') ?> Ar (Stock : <?= $stockQty ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <!-- Prix modifiable -->
                    <div class="sm:col-span-3">
                        <input type="number" name="unit_price[]" min="0.01" step="0.01" required
                            value="<?= htmlspecialchars((string) ($fLine['unit_price'] ?? '')) ?>"
                            oninput="recalcOrderTotal()"
                            class="unit-price-input w-full px-3 py-2 rounded-lg border border-slate-300 text-sm"
                            placeholder="Prix du plat">
                    </div>

                    <!-- Quantité -->
                    <div class="sm:col-span-2">
                        <input type="number" name="quantity[]" min="1" step="1"
                            value="<?= (int) ($fLine['quantity'] ?? 1) ?>" required oninput="recalcOrderTotal()"
                            class="qty-input w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
                    </div>

                    <!-- Retirer -->
                    <div class="sm:col-span-2 text-right">
                        <button type="button" onclick="removeOrderLine(this)"
                            class="px-2.5 py-2 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-semibold">
                            Retirer
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="flex items-center justify-end pt-3 border-t border-slate-100">
                <p class="text-sm font-semibold text-slate-600">
                    Total estimé : <span id="orderEstimatedTotal" class="text-lg font-extrabold text-emerald-700 ml-1">0
                        Ar</span>
                </p>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2 border-t border-slate-100">
            <a href="/orders"
                class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                Annuler
            </a>
            <button type="submit"
                class="px-5 py-2.5 bg-emerald-600 text-white rounded-lg text-sm font-semibold hover:bg-emerald-700 transition shadow-sm">
                Valider la commande
            </button>
        </div>
    </form>
</div>

<script>
function addOrderLine() {
    const container = document.getElementById('orderLinesContainer');
    const first = container.querySelector('.order-line');

    if (!first) {
        return;
    }

    const clone = first.cloneNode(true);
    const select = clone.querySelector('.plat-select');
    const priceInput = clone.querySelector('.unit-price-input');
    const quantityInput = clone.querySelector('.qty-input');

    select.selectedIndex = 0;
    priceInput.value = '';
    quantityInput.value = 1;

    container.appendChild(clone);
    recalcOrderTotal();
}

function removeOrderLine(btn) {
    const container = document.getElementById('orderLinesContainer');

    if (container.querySelectorAll('.order-line').length <= 1) {
        return;
    }

    btn.closest('.order-line').remove();
    recalcOrderTotal();
}

function updateDefaultPrice(select) {
    const row = select.closest('.order-line');
    const option = select.options[select.selectedIndex];
    const priceInput = row.querySelector('.unit-price-input');

    if (!option || !option.value) {
        priceInput.value = '';
        recalcOrderTotal();
        return;
    }

    priceInput.value = option.dataset.price || '';
    recalcOrderTotal();
}

function recalcOrderTotal() {
    let total = 0;

    document.querySelectorAll('#orderLinesContainer .order-line').forEach((row) => {
        const quantity = parseInt(
            row.querySelector('.qty-input').value || '0',
            10
        );

        const price = parseFloat(
            row.querySelector('.unit-price-input').value || '0'
        );

        if (quantity > 0 && price > 0) {
            total += quantity * price;
        }
    });

    document.getElementById('orderEstimatedTotal').textContent =
        total.toLocaleString('fr-FR') + ' Ar';
}

document.querySelectorAll('.plat-select').forEach((select) => {
    if (!select.value) {
        return;
    }

    const priceInput = select.closest('.order-line').querySelector('.unit-price-input');

    // Remplit automatiquement seulement si aucune valeur personnalisée n'est déjà présente.
    if (!priceInput.value) {
        updateDefaultPrice(select);
    }
});

recalcOrderTotal();
</script>