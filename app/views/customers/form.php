<?php
$action = $isEdit ? '/customers/' . (int) $customer['id'] . '/edit' : '/customers/create';
?>
<div class="max-w-xl mx-auto space-y-6">
    <?php
    $breadcrumbs = [
        ['label' => 'Clients', 'url' => '/customers'],
        ['label' => $isEdit ? 'Modifier' : 'Nouveau client', 'url' => null],
    ];
    include __DIR__ . '/../components/breadcrumb.php';
    ?>
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900"><?= $isEdit ? 'Modifier le client' : 'Nouveau client' ?></h1>
            <p class="text-sm text-slate-500 mt-1">Renseignez les coordonnées du client.</p>
        </div>
        <a href="/customers" class="text-sm font-medium text-slate-600 hover:text-slate-900">Retour</a>
    </div>

    <form method="POST" action="<?= $action ?>" data-guard="true" class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-5">
        <?php if (isset($_SESSION['_csrf_token'])): ?>
            <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($_SESSION['_csrf_token']) ?>">
        <?php endif; ?>

        <div>
            <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">Nom complet</label>
            <input type="text" id="name" name="name" required maxlength="120"
                value="<?= htmlspecialchars((string) ($customer['name'] ?? '')) ?>"
                placeholder="Ex : Rakoto Jean"
                class="w-full px-3.5 py-2.5 rounded-lg border <?= isset($errors['name']) ? 'border-rose-500 bg-rose-50/40' : 'border-slate-300' ?> text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <?php if (isset($errors['name'])): ?>
                <p class="mt-1.5 text-xs font-medium text-rose-600"><?= htmlspecialchars($errors['name']) ?></p>
            <?php endif; ?>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="phone" class="block text-sm font-semibold text-slate-700 mb-1.5">Téléphone</label>
                <input type="text" id="phone" name="phone" maxlength="40"
                    value="<?= htmlspecialchars((string) ($customer['phone'] ?? '')) ?>"
                    placeholder="Ex : 034 11 222 33"
                    class="w-full px-3.5 py-2.5 rounded-lg border <?= isset($errors['phone']) ? 'border-rose-500 bg-rose-50/40' : 'border-slate-300' ?> text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <?php if (isset($errors['phone'])): ?>
                    <p class="mt-1.5 text-xs font-medium text-rose-600"><?= htmlspecialchars($errors['phone']) ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Email</label>
                <input type="email" id="email" name="email" maxlength="191"
                    value="<?= htmlspecialchars((string) ($customer['email'] ?? '')) ?>"
                    placeholder="Ex : client@exemple.mg"
                    class="w-full px-3.5 py-2.5 rounded-lg border <?= isset($errors['email']) ? 'border-rose-500 bg-rose-50/40' : 'border-slate-300' ?> text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <?php if (isset($errors['email'])): ?>
                    <p class="mt-1.5 text-xs font-medium text-rose-600"><?= htmlspecialchars($errors['email']) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <div>
            <label for="address" class="block text-sm font-semibold text-slate-700 mb-1.5">Adresse</label>
            <input type="text" id="address" name="address" maxlength="255"
                value="<?= htmlspecialchars((string) ($customer['address'] ?? '')) ?>"
                placeholder="Ex : Lot II B 12 Ankatso"
                class="w-full px-3.5 py-2.5 rounded-lg border <?= isset($errors['address']) ? 'border-rose-500 bg-rose-50/40' : 'border-slate-300' ?> text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <?php if (isset($errors['address'])): ?>
                <p class="mt-1.5 text-xs font-medium text-rose-600"><?= htmlspecialchars($errors['address']) ?></p>
            <?php endif; ?>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2 border-t border-slate-100">
            <a href="/customers" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                Annuler
            </a>
            <button type="submit" class="px-5 py-2 bg-emerald-600 text-white rounded-lg text-sm font-semibold hover:bg-emerald-700 transition shadow-sm">
                <?= $isEdit ? 'Enregistrer' : 'Créer le client' ?>
            </button>
        </div>
    </form>
</div>
