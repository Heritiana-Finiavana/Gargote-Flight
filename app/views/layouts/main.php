<?php
// Variables optionnelles injectées depuis le contrôleur / route
$pageTitle = $title ?? 'Gargote Manager';
$currentUser = $_SESSION['user'] ?? null;
$currentUri = $_SERVER['REQUEST_URI'] ?? '/';
?>
<!DOCTYPE html>
<html lang="fr" class="h-full bg-slate-50">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <!-- Tailwind CSS CDN pour démarrage rapide -->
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

    <!-- BARRE DE NAVIGATION PRINCIPALE -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Logo & Liens navigation -->
                <div class="flex items-center space-x-8">
                    <a href="/" class="flex items-center gap-2.5 font-bold text-xl text-slate-900 tracking-tight">
                        <span class="p-2 bg-emerald-600 text-white rounded-lg inline-flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                        </span>
                        <span>Gargote<span class="text-emerald-600">App</span></span>
                    </a>

                    <?php
                    $navLinks = [];
                    if ($currentUser) {
                        $navLinks = [
                            '/' => 'Accueil',
                            '/plats' => 'Plats & Menu',
                            '/stocks' => 'Stocks',
                            '/categories' => 'Catégories',
                            '/orders' => 'Commandes',
                            '/customers' => 'Clients',
                            '/audit-logs' => 'Audit'
                        ];
                    }
                    ?>
                    <?php if (!empty($navLinks)): ?>
                        <nav class="hidden md:flex space-x-2">
                            <?php
                            foreach ($navLinks as $url => $label):
                                $isActive = ($currentUri === $url || ($url !== '/' && str_starts_with($currentUri, $url)));
                                $class = $isActive
                                    ? 'bg-slate-100 text-slate-900 font-semibold px-3 py-2 rounded-md text-sm'
                                    : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 px-3 py-2 rounded-md text-sm font-medium transition';
                            ?>
                                <a href="<?= $url ?>" class="<?= $class ?>"><?= $label ?></a>
                            <?php endforeach; ?>
                        </nav>
                    <?php endif; ?>
                </div>

                <!-- Espace Utilisateur & Session -->
                <div class="flex items-center space-x-3">
                    <?php if ($currentUser): ?>
                        <a href="/profile" class="text-right hidden sm:block hover:opacity-80 transition">
                            <p class="text-sm font-semibold text-slate-800"><?= htmlspecialchars($currentUser['name'] ?? 'Utilisateur') ?></p>
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-emerald-100 text-emerald-800">
                                <?= htmlspecialchars($currentUser['role'] ?? 'USER') ?>
                            </span>
                        </a>
                        <a href="/settings" title="Paramètres" class="p-2 text-slate-500 hover:text-slate-800 hover:bg-slate-100 rounded-md transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </a>
                        <a href="/logout" class="text-sm font-medium text-rose-600 hover:text-rose-700 hover:bg-rose-50 px-3 py-2 rounded-md transition">
                            Déconnexion
                        </a>
                    <?php else: ?>
                        <a href="/login" class="text-sm font-medium text-slate-700 hover:text-slate-900 px-3 py-2">Connexion</a>
                        <a href="/register" class="text-sm font-medium bg-emerald-600 text-white px-3 py-2 rounded-md hover:bg-emerald-700 shadow-sm transition">Inscription</a>
                    <?php endif; ?>
                    <button type="button" onclick="document.getElementById('mobileMenu').classList.toggle('hidden')" class="md:hidden p-2 rounded-md text-slate-500 hover:bg-slate-100" aria-label="Menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <!-- Menu Mobile -->
        <div id="mobileMenu" class="hidden md:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-1">
            <?php if (!empty($navLinks)): ?>
                <?php foreach ($navLinks as $url => $label): ?>
                    <a href="<?= $url ?>" class="block px-3 py-2 rounded-md text-sm font-medium text-slate-700 hover:bg-slate-100"><?= $label ?></a>
                <?php endforeach; ?>
            <?php else: ?>
                <a href="/login" class="block px-3 py-2 rounded-md text-sm font-medium text-slate-700 hover:bg-slate-100">Connexion</a>
                <a href="/register" class="block px-3 py-2 rounded-md text-sm font-medium text-emerald-700 hover:bg-emerald-50">Inscription</a>
            <?php endif; ?>
        </div>
    </header>

    <!-- ZONE DE CONTENU PRINCIPALE -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Messages Flash / Alertes -->
        <?php if (isset($_SESSION['flash_success'])): ?>
            <div class="mb-6 p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <span><?= htmlspecialchars($_SESSION['flash_success']) ?></span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 font-bold">&times;</button>
            </div>
            <?php unset($_SESSION['flash_success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['flash_error'])): ?>
            <div class="mb-6 p-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-rose-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                    </svg>
                    <span><?= htmlspecialchars($_SESSION['flash_error']) ?></span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700 font-bold">&times;</button>
            </div>
            <?php unset($_SESSION['flash_error']); ?>
        <?php endif; ?>

        <!-- Injection dynamique de la vue enfant -->
        <?= $content ?>
    </main>

    <?php include __DIR__ . '/../components/confirm_modal.php'; ?>

    <!-- FOOTER -->
    <footer class="bg-white border-t border-slate-200 py-6 mt-auto">
        <div class="max-w-7xl mx-auto px-4 text-center text-sm text-slate-500">
            &copy; <?= date('Y') ?> Gargote Flight — Projet Web Avancé ITUniversity
        </div>
    </footer>

    <!-- SCRIPT DE GESTION DE LA MODALE -->
    <script>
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

        // Fermer la modale avec la touche Echap
        window.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeConfirmModal();
        });
    </script>
    <script src="/js/form-guard.js" defer></script>
    <script src="/js/list-search.js" defer></script>
</body>

</html>