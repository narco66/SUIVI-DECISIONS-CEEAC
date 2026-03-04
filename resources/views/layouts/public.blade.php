<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="{{ $metaDescription ?? 'SUIVI-DEC 2.0 — Plateforme institutionnelle de suivi des décisions communautaires de la Commission de la CEEAC.' }}">
    <meta name="robots" content="index, follow">
    {{-- Sécurité : aucune donnée interne exposée --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'SUIVI-DEC 2.0') }} — Commission de la CEEAC</title>

    {{-- Favicon --}}
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">

    {{-- Google Fonts: Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    {{-- Vite: CSS + JS compilés --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Alpine.js --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>

    {{-- Stack pour styles supplémentaires par page --}}
    @stack('styles')

    <style>
        /* Interop: forcer la police Inter chargée depuis Google */
        body { font-family: 'Inter', 'Segoe UI', ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body class="antialiased bg-white text-gray-900">

    {{-- ═══════════════════════════════════════════
         BARRE DE SAUT AU CONTENU (accessibilité)
    ═══════════════════════════════════════════ --}}
    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:px-4 focus:py-2 focus:bg-ceeac-yellow focus:text-ceeac-blue-dark focus:font-bold focus:rounded-lg focus:shadow-lg">
        Aller au contenu principal
    </a>

    {{-- ═══════════════════════════════════════════
         EN-TÊTE INSTITUTIONNEL
    ═══════════════════════════════════════════ --}}
    <header class="bg-ceeac-blue shadow-lg sticky top-0 z-40" role="banner">

        {{-- Bandeau CEEAC supérieur --}}
        <div class="bg-ceeac-blue-dark">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-1.5 flex items-center justify-between">
                <span class="text-xs text-blue-200 font-medium tracking-wide">
                    Commission Économique des États de l'Afrique Centrale (CEEAC)
                </span>
                <span class="text-xs text-blue-300 hidden sm:block">
                    Plateforme officielle — Usage réservé aux agents accrédités
                </span>
            </div>
        </div>

        {{-- Navigation principale — x-data sur le nav pour englober burger + menu mobile --}}
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"
             aria-label="Navigation principale"
             x-data="{ menuOuvert: false }">
            <div class="flex items-center justify-between h-16">

                {{-- Logo + Titre --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3 group focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ceeac-yellow rounded-lg" aria-label="SUIVI-DEC 2.0 — Accueil">
                    <div class="flex-shrink-0">
                        @if (file_exists(public_path('images/logo-ceeac.png')))
                            <img src="{{ asset('images/logo-ceeac.png') }}" alt="Logo CEEAC" width="44" height="44" class="h-11 w-auto object-contain">
                        @else
                            <div class="h-11 w-11 rounded-full bg-ceeac-yellow flex items-center justify-center shadow-md" aria-hidden="true">
                                <svg class="h-6 w-6 text-ceeac-blue-dark" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div class="leading-tight">
                        <div class="text-white font-black text-lg tracking-tight group-hover:text-yellow-300 transition-colors">SUIVI-DEC 2.0</div>
                        <div class="text-blue-200 text-xs font-medium hidden sm:block">Suivi des Décisions CEEAC</div>
                    </div>
                </a>

                {{-- Navigation liens (desktop) --}}
                <div class="hidden md:flex items-center gap-6" role="navigation">
                    <a href="{{ route('home') }}"
                       class="nav-link-public {{ request()->routeIs('home') ? 'active' : '' }}"
                       aria-current="{{ request()->routeIs('home') ? 'page' : 'false' }}">Accueil</a>
                    <a href="{{ route('home') }}#apropos" class="nav-link-public">À propos</a>
                    <a href="{{ route('home') }}#modules"  class="nav-link-public">Modules</a>
                    <a href="{{ route('home') }}#securite" class="nav-link-public">Sécurité</a>
                    <a href="{{ route('home') }}#contact"  class="nav-link-public">Contact</a>
                </div>

                {{-- CTA + Burger --}}
                <div class="flex items-center gap-3">
                    <a href="{{ route('login') }}"
                       class="btn-ceeac-primary text-sm hidden sm:inline-flex"
                       aria-label="Accéder à l'espace sécurisé">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                        </svg>
                        Se connecter
                    </a>

                    {{-- Burger mobile — x-data est maintenant sur le nav parent --}}
                    <button type="button"
                            class="md:hidden inline-flex items-center justify-center p-2 rounded-lg text-blue-200 hover:text-white hover:bg-ceeac-blue-mid transition-colors"
                            @click="menuOuvert = !menuOuvert"
                            :aria-expanded="menuOuvert.toString()"
                            aria-controls="mobile-menu"
                            aria-label="Ouvrir le menu de navigation">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Menu mobile déroulant — x-show dans le même scope Alpine --}}
            <div id="mobile-menu"
                 x-show="menuOuvert"
                 x-transition
                 style="display:none;"
                 class="md:hidden pb-3 border-t border-blue-700/40 pt-3 space-y-1">
                <a href="{{ route('home') }}"          class="block px-3 py-2 text-blue-100 hover:text-white hover:bg-ceeac-blue-mid rounded-lg text-sm font-medium transition-colors">Accueil</a>
                <a href="{{ route('home') }}#apropos"  class="block px-3 py-2 text-blue-100 hover:text-white hover:bg-ceeac-blue-mid rounded-lg text-sm font-medium transition-colors">À propos</a>
                <a href="{{ route('home') }}#modules"  class="block px-3 py-2 text-blue-100 hover:text-white hover:bg-ceeac-blue-mid rounded-lg text-sm font-medium transition-colors">Modules</a>
                <a href="{{ route('home') }}#securite" class="block px-3 py-2 text-blue-100 hover:text-white hover:bg-ceeac-blue-mid rounded-lg text-sm font-medium transition-colors">Sécurité</a>
                <a href="{{ route('home') }}#contact"  class="block px-3 py-2 text-blue-100 hover:text-white hover:bg-ceeac-blue-mid rounded-lg text-sm font-medium transition-colors">Contact</a>
                <div class="pt-2 border-t border-blue-700/40">
                    <a href="{{ route('login') }}"
                       class="flex items-center gap-2 px-3 py-2 bg-ceeac-yellow text-ceeac-blue-dark rounded-lg text-sm font-bold w-full justify-center mt-1 hover:bg-yellow-400 transition-colors">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                        </svg>
                        Se connecter
                    </a>
                </div>
            </div>
        </nav>
    </header>

    {{-- Fil CEEAC coloré --}}
    <div class="divider-ceeac" role="presentation" aria-hidden="true"></div>

    {{-- ═══════════════════════════════════════════
         CONTENU PRINCIPAL
    ═══════════════════════════════════════════ --}}
    <main id="main-content" role="main" tabindex="-1">
        @yield('content')
    </main>

    {{-- ═══════════════════════════════════════════
         PIED DE PAGE INSTITUTIONNEL
    ═══════════════════════════════════════════ --}}
    <footer class="bg-ceeac-blue-dark text-blue-100" role="contentinfo" id="contact">
        {{-- Fil coloré --}}
        <div class="divider-ceeac" aria-hidden="true"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

                {{-- Colonne 1 : Identité --}}
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="h-10 w-10 rounded-full bg-ceeac-yellow flex items-center justify-center flex-shrink-0" aria-hidden="true">
                            <svg class="h-5 w-5 text-ceeac-blue-dark" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-white font-black text-base">SUIVI-DEC 2.0</div>
                            <div class="text-blue-300 text-xs">Commission de la CEEAC</div>
                        </div>
                    </div>
                    <p class="text-sm text-blue-200 leading-relaxed">
                        Plateforme institutionnelle de suivi des décisions communautaires, des plans d'actions et de la performance organisationnelle de la Commission de la CEEAC.
                    </p>
                </div>

                {{-- Colonne 2 : Liens rapides --}}
                <div>
                    <h3 class="text-white font-semibold text-sm uppercase tracking-widest mb-4">Liens rapides</h3>
                    <ul class="space-y-2" role="list">
                        <li><a href="{{ route('home') }}#apropos"    class="text-blue-200 hover:text-white text-sm transition-colors">À propos de la plateforme</a></li>
                        <li><a href="{{ route('home') }}#modules"    class="text-blue-200 hover:text-white text-sm transition-colors">Modules fonctionnels</a></li>
                        <li><a href="{{ route('home') }}#securite"   class="text-blue-200 hover:text-white text-sm transition-colors">Sécurité & conformité</a></li>
                        <li><a href="{{ route('home') }}#processus"  class="text-blue-200 hover:text-white text-sm transition-colors">Processus institutionnel</a></li>
                        <li><a href="{{ route('login') }}"            class="text-ceeac-yellow hover:text-yellow-300 text-sm font-semibold transition-colors">Accès sécurisé →</a></li>
                    </ul>
                </div>

                {{-- Colonne 3 : Informations légales --}}
                <div>
                    <h3 class="text-white font-semibold text-sm uppercase tracking-widest mb-4">Informations</h3>
                    <ul class="space-y-2 text-sm text-blue-200" role="list">
                        <li class="flex items-start gap-2">
                            <svg class="h-4 w-4 mt-0.5 text-ceeac-yellow flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>Siège de la Commission CEEAC, Libreville, Gabon</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="h-4 w-4 mt-0.5 text-ceeac-yellow flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            <span>Plateforme à accès restreint — Usage interne exclusivement</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="h-4 w-4 mt-0.5 text-ceeac-yellow flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Version {{ config('app.version', '2.0.0') }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Ligne de séparation --}}
            <div class="mt-10 pt-6 border-t border-blue-700/40 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-blue-300 text-xs text-center sm:text-left">
                    &copy; {{ date('Y') }} Commission de la CEEAC — Tous droits réservés.
                    Aucune donnée n'est accessible publiquement sur cette page.
                </p>
                <div class="flex items-center gap-4 text-xs">
                    <a href="#" class="text-blue-300 hover:text-white transition-colors">Politique de confidentialité</a>
                    <span class="text-blue-600" aria-hidden="true">|</span>
                    <a href="#contact" class="text-blue-300 hover:text-white transition-colors">Contact</a>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
