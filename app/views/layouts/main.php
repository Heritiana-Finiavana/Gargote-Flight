<?php
use app\utils\I18n;

$pageTitle = $title ?? 'Gargote Manager';
$currentUser = $_SESSION['user'] ?? null;
$userRole = $currentUser['role_code'] ?? ($currentUser['role'] ?? '');
$currentUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$notificationsEnabled = $_SESSION['user_settings']['notifications_enabled'] ?? true;
$currentLang = I18n::locale();

$sidebarSections = [];
if ($currentUser) {
    $sidebarSections[I18n::t('nav.section.navigation')] = [
        ['rawUrl' => '/', 'url' => I18n::url('/'), 'label' => I18n::t('nav.home'), 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
        ['rawUrl' => '/plats', 'url' => I18n::url('/plats'), 'label' => I18n::t('nav.plats'), 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
        ['rawUrl' => '/categories', 'url' => I18n::url('/categories'), 'label' => I18n::t('nav.categories'), 'icon' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z'],
        ['rawUrl' => '/orders', 'url' => I18n::url('/orders'), 'label' => I18n::t('nav.orders'), 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01'],
    ];

    if (in_array($userRole, ['MANAGER', 'ADMIN'], true)) {
        $sidebarSections[I18n::t('nav.section.management')] = [
            ['rawUrl' => '/stocks', 'url' => I18n::url('/stocks'), 'label' => I18n::t('nav.stocks'), 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
        ];
    }

    if ($userRole === 'ADMIN') {
        $sidebarSections[I18n::t('nav.section.administration')] = [
            ['rawUrl' => '/customers', 'url' => I18n::url('/customers'), 'label' => I18n::t('nav.customers'), 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
            ['rawUrl' => '/admin/users', 'url' => I18n::url('/admin/users'), 'label' => I18n::t('nav.users'), 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'],
            ['rawUrl' => '/admin/journal', 'url' => I18n::url('/admin/journal'), 'label' => I18n::t('nav.audit'), 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
        ];
    }

    $sidebarSections[I18n::t('nav.section.account')] = [
        ['rawUrl' => '/profile', 'url' => I18n::url('/profile'), 'label' => I18n::t('nav.profile'), 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
        ['rawUrl' => '/settings', 'url' => I18n::url('/settings'), 'label' => I18n::t('nav.settings'), 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z'],
    ];
}
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($currentLang) ?>" class="h-full bg-slate-50">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0fdf4',
                            600: '#16a34a',
                            700: '#15803d',
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="h-full flex flex-col text-slate-800 antialiased">

<?php if ($currentUser): ?>
    <!-- LAYOUT AVEC SIDEBAR POUR UTILISATEUR CONNECTÉ -->
    <div class="min-h-screen flex flex-1">
        <!-- Backdrop mobile -->
        <div id="sidebarBackdrop" onclick="toggleSidebar(false)" class="fixed inset-0 z-40 bg-slate-900/50 hidden lg:hidden"></div>

        <!-- Sidebar fixe -->
        <aside id="appSidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200 flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200">
            <!-- Logo -->
            <div class="h-16 px-5 flex items-center justify-between border-b border-slate-200 shrink-0">
                <a href="/" class="flex items-center gap-2.5 font-bold text-lg text-slate-900 tracking-tight">
                    <span class="p-1.5 bg-emerald-600 text-white rounded-lg inline-flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                    </span>
                    <span>Gargote<span class="text-emerald-600">App</span></span>
                </a>
                <button type="button" onclick="toggleSidebar(false)" class="lg:hidden p-1.5 rounded-md text-slate-500 hover:bg-slate-100" aria-label="Fermer le menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Liens filtrés par rôle -->
            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-5" aria-label="Navigation principale">
                <?php foreach ($sidebarSections as $sectionTitle => $items): ?>
                    <div>
                        <p class="px-3 mb-1.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                            <?= htmlspecialchars($sectionTitle) ?>
                        </p>
                        <div class="space-y-1">
                            <?php foreach ($items as $item):
                                $url = $item['url'];
                                $rawUrl = $item['rawUrl'];
                                $isActive = ($currentUri === $rawUrl || ($rawUrl !== '/' && str_starts_with($currentUri, $rawUrl)));
                                $linkClass = $isActive
                                    ? 'bg-emerald-50 text-emerald-700 font-semibold'
                                    : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100 font-medium';
                            ?>
                                <a href="<?= htmlspecialchars($url) ?>" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition <?= $linkClass ?>">
                                    <svg class="w-4 h-4 shrink-0 <?= $isActive ? 'text-emerald-600' : 'text-slate-400' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="<?= $item['icon'] ?>" />
                                    </svg>
                                    <span><?= htmlspecialchars($item['label']) ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </nav>

            <!-- Pied de sidebar : langue, utilisateur & déconnexion -->
            <div class="p-3 border-t border-slate-200 space-y-2 shrink-0 bg-slate-50/70">
                <div class="flex items-center justify-between px-2">
                    <span class="text-xs font-medium text-slate-500">Lang</span>
                    <div class="inline-flex rounded-md border border-slate-200 bg-white overflow-hidden text-[11px] font-bold">
                        <a href="/fr<?= htmlspecialchars($currentUri) ?>" class="px-2 py-0.5 <?= $currentLang === 'fr' ? 'bg-emerald-600 text-white' : 'text-slate-600 hover:bg-slate-100' ?>">FR</a>
                        <a href="/en<?= htmlspecialchars($currentUri) ?>" class="px-2 py-0.5 <?= $currentLang === 'en' ? 'bg-emerald-600 text-white' : 'text-slate-600 hover:bg-slate-100' ?>">EN</a>
                    </div>
                </div>
                <div class="px-2 py-1">
                    <p class="text-sm font-semibold text-slate-900 truncate"><?= htmlspecialchars($currentUser['name'] ?? 'Utilisateur') ?></p>
                    <span class="inline-flex items-center mt-0.5 px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-100 text-emerald-800">
                        <?= htmlspecialchars($userRole ?: 'USER') ?>
                    </span>
                </div>
                <a href="/logout" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-semibold text-rose-600 hover:bg-rose-50 transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span><?= htmlspecialchars(I18n::t('nav.logout')) ?></span>
                </a>
            </div>
        </aside>

        <!-- Colonne principale -->
        <div class="flex-1 flex flex-col min-w-0 lg:pl-64">
            <header class="h-16 bg-white border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between sticky top-0 z-30 lg:hidden">
                <button type="button" onclick="toggleSidebar(true)" class="p-2 rounded-md text-slate-600 hover:bg-slate-100" aria-label="Ouvrir le menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <span class="font-bold text-base text-slate-900">Gargote<span class="text-emerald-600">App</span></span>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-emerald-100 text-emerald-800">
                    <?= htmlspecialchars($userRole ?: 'USER') ?>
                </span>
            </header>

            <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
<?php else: ?>
    <!-- HEADER MINIMALISTE POUR VISITEUR NON CONNECTÉ -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="/" class="flex items-center gap-2.5 font-bold text-xl text-slate-900 tracking-tight">
                <span class="p-2 bg-emerald-600 text-white rounded-lg inline-flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                </span>
                <span>Gargote<span class="text-emerald-600">App</span></span>
            </a>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
<?php endif; ?>

                <!-- Messages Flash / Alertes -->
                <?php if (isset($_SESSION['flash_success'])): ?>
                    <?php if ($notificationsEnabled): ?>
                        <div class="mb-6 p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                <span><?= htmlspecialchars($_SESSION['flash_success']) ?></span>
                            </div>
                            <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 font-bold">&times;</button>
                        </div>
                    <?php endif; ?>
                    <?php unset($_SESSION['flash_success']); ?>
                <?php endif; ?>

                <?php if (isset($_SESSION['flash_error'])): ?>
                    <?php if ($notificationsEnabled): ?>
                        <div class="mb-6 p-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-rose-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                </svg>
                                <span><?= htmlspecialchars($_SESSION['flash_error']) ?></span>
                            </div>
                            <button onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700 font-bold">&times;</button>
                        </div>
                    <?php endif; ?>
                    <?php unset($_SESSION['flash_error']); ?>
                <?php endif; ?>

                <!-- Injection dynamique de la vue enfant -->
                <?= $content ?>
            </main>

            <footer class="bg-white border-t border-slate-200 py-5 mt-auto">
                <div class="max-w-7xl mx-auto px-4 text-center text-sm text-slate-500">
                    &copy; <?= date('Y') ?> Gargote Flight — Projet Web Avancé ITUniversity
                </div>
            </footer>
<?php if ($currentUser): ?>
        </div>
    </div>
<?php endif; ?>

    <?php include __DIR__ . '/../components/confirm_modal.php'; ?>

    <script>
        function toggleSidebar(open) {
            const sidebar = document.getElementById('appSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            if (!sidebar || !backdrop) return;
            if (open) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }

        function openConfirmModal(actionUrl, title, message) {
            const modal = document.getElementById('confirmModal');
            const form = document.getElementById('modalForm');
            const titleEl = document.getElementById('modalTitle');
            const descEl = document.getElementById('modalDescription');

            if (form && actionUrl) form.action = actionUrl;
            if (titleEl && title) titleEl.textContent = title;
            if (descEl && message) descEl.textContent = message;

            modal.classList.remove('hidden');
        }

        function closeConfirmModal() {
            document.getElementById('confirmModal').classList.add('hidden');
        }

        window.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeConfirmModal();
        });
    </script>
    <script src="/js/form-guard.js" defer></script>
    <script src="/js/list-search.js" defer></script>
</body>

</html>
