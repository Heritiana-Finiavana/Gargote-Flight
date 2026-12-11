<?php
$status = $status ?? 'pending';
$message = $message ?? '';
$verificationLink = $verificationLink ?? null;

$statusClasses = [
    'pending' => 'bg-blue-50 border-blue-200 text-blue-900',
    'verified' => 'bg-emerald-50 border-emerald-200 text-emerald-900',
    'invalid' => 'bg-rose-50 border-rose-200 text-rose-900',
    'error' => 'bg-amber-50 border-amber-200 text-amber-900',
];

$noticeClass = $statusClasses[$status] ?? $statusClasses['error'];
?>

<div class="max-w-md mx-auto py-8">
    <section class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-5">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Vérification de l’adresse email
            </h1>
        </div>

        <div class="p-4 rounded-lg border <?= htmlspecialchars($noticeClass) ?>">
            <p class="text-sm">
                <?= htmlspecialchars($message) ?>
            </p>
        </div>

        <?php if ($verificationLink !== null): ?>
        <div class="p-4 rounded-lg bg-slate-50 border border-slate-200 space-y-2">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-600">
                Lien de vérification
            </p>

            <a href="<?= htmlspecialchars($verificationLink, ENT_QUOTES, 'UTF-8') ?>"
                class="block text-sm font-semibold text-emerald-700 underline break-all">
                <?= htmlspecialchars($verificationLink, ENT_QUOTES, 'UTF-8') ?>
            </a>
        </div>
        <?php endif; ?>

        <div class="text-center">
            <a href="/login"
                class="inline-flex px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition">
                Aller à la connexion
            </a>
        </div>
    </section>
</div>