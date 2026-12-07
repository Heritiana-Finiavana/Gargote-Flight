<div class="min-h-[55vh] flex flex-col items-center justify-center text-center px-4 py-12">
    <!-- Badge d'erreur -->
    <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-emerald-50 text-emerald-600 mb-6 shadow-sm border border-emerald-100">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
    </div>

    <!-- Code d'état et Titre -->
    <p class="text-xs font-bold tracking-widest text-emerald-600 uppercase">Erreur 404</p>
    <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
        Page introuvable
    </h1>

    <!-- Explication claire sans jargon technique -->
    <p class="mt-3 text-base text-slate-500 max-w-md">
        L'adresse demandée n'existe pas, a été déplacée ou le plat recherché n'est plus à la carte.
    </p>

    <!-- Raccourcis de redirection -->
    <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
        <a href="/" class="inline-flex items-center px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 shadow-sm transition">
            ← Revenir à l'accueil
        </a>
        <a href="/plats" class="inline-flex items-center px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50 transition">
            Consulter le menu
        </a>
    </div>
</div>