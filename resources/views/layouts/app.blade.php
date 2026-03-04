<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Tableau de bord') — SUIVI-DEC 2.0 | CEEAC</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>
    @stack('styles')
    <style>body { font-family: 'Inter', 'Segoe UI', ui-sans-serif, system-ui, sans-serif; }</style>
</head>
<body class="antialiased bg-ceeac-silver h-full">

<a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:px-4 focus:py-2 focus:bg-ceeac-yellow focus:text-ceeac-blue-dark focus:font-bold focus:rounded-lg">Aller au contenu</a>

<div class="min-h-full flex flex-col">

    {{-- ─── Barre de navigation interne ─── --}}
    <header class="bg-ceeac-blue shadow-md sticky top-0 z-40" role="banner">
        <div class="bg-ceeac-blue-dark">
            <div class="max-w-full px-4 py-1 flex items-center justify-between">
                <span class="text-xs text-blue-200">SUIVI-DEC 2.0 — Espace interne sécurisé</span>
                <span class="text-xs text-blue-300 hidden sm:block">Commission de la CEEAC</span>
            </div>
        </div>
        <nav class="max-w-full px-4 sm:px-6 lg:px-8" aria-label="Navigation interne">
            <div class="flex items-center justify-between h-14">
                {{-- Logo --}}
                <a href="{{ route('app.dashboard') }}" class="flex items-center gap-2.5 group" aria-label="Tableau de bord SUIVI-DEC">
                    <div class="h-8 w-8 rounded-full bg-ceeac-yellow flex items-center justify-center" aria-hidden="true">
                        <svg class="h-4 w-4 text-ceeac-blue-dark" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                        </svg>
                    </div>
                    <span class="text-white font-black text-base group-hover:text-yellow-300 transition-colors">SUIVI-DEC 2.0</span>
                </a>

                {{-- Nav liens principaux --}}
                <div class="hidden lg:flex items-center gap-1 text-sm">
                    <a href="{{ route('app.dashboard') }}"
                       class="nav-link-public px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs('app.dashboard') ? 'text-white bg-white/10' : '' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('app.decisions.index') }}"
                       class="nav-link-public px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs('app.decisions.*') ? 'text-white bg-white/10' : '' }}">
                        Décisions
                    </a>
                    <a href="{{ route('app.actions.index') }}"
                       class="nav-link-public px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs('app.actions.*') ? 'text-white bg-white/10' : '' }}">
                        Actions
                    </a>

                    {{-- Pilotage stratégique — dropdown --}}
                    <div class="relative" x-data="{ openStrat: false }">
                        <button @click="openStrat = !openStrat"
                                @click.away="openStrat = false"
                                class="nav-link-public flex items-center gap-1 px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs('app.strategie.*') || request()->routeIs('app.indicateurs-strategiques.*') ? 'text-white bg-white/10' : '' }}"
                                :aria-expanded="openStrat.toString()"
                                aria-haspopup="true">
                            Stratégie
                            <svg class="h-3.5 w-3.5 transition-transform duration-150" :class="openStrat ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-show="openStrat"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="absolute left-0 top-full mt-1 w-56 bg-white rounded-xl shadow-xl border border-gray-100 py-1 z-50">
                            <a href="{{ route('app.strategie.index') }}"
                               class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors {{ request()->routeIs('app.strategie.*') ? 'font-semibold text-ceeac-blue' : '' }}">
                                <svg class="h-4 w-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                                Cadres stratégiques
                            </a>
                        </div>
                    </div>

                    @can('viewAny', \App\Models\Budget::class)
                    <a href="{{ route('app.budgets.index') }}"
                       class="nav-link-public px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs('app.budgets.*') ? 'text-white bg-white/10' : '' }}">
                        Budget
                    </a>
                    @endcan
                    <a href="{{ route('app.documents.index') }}"
                       class="nav-link-public px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs('app.documents.*') ? 'text-white bg-white/10' : '' }}">
                        Documents
                    </a>
                    @if(auth()->user()->hasAnyRole(['admin', 'auditeur']))
                    <a href="{{ route('app.audit.index') }}"
                       class="nav-link-public px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs('app.audit.*') ? 'text-white bg-white/10' : '' }}">
                        Audit
                    </a>
                    @endif
                    @if(auth()->user()->hasRole('admin'))
                    <a href="{{ route('app.admin.index') }}"
                       class="nav-link-public px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs('app.admin.*') ? 'text-white bg-white/10' : '' }}">
                        Admin
                    </a>
                    @endif
                </div>

                {{-- Profil utilisateur --}}
                <div class="flex items-center gap-3" x-data="{ open: false }">
                    <button @click="open = !open"
                            class="flex items-center gap-2 text-blue-100 hover:text-white transition-colors text-sm"
                            :aria-expanded="open.toString()"
                            aria-haspopup="true"
                            aria-label="Menu profil">
                        <div class="h-8 w-8 rounded-full bg-white/20 flex items-center justify-center font-bold text-xs text-white" aria-hidden="true">
                            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 2)) }}
                        </div>
                        <span class="hidden sm:block font-medium max-w-32 truncate">{{ auth()->user()->name ?? 'Utilisateur' }}</span>
                        <svg class="h-4 w-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open"
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         @click.away="open = false"
                         class="absolute right-4 top-16 w-56 bg-white rounded-xl shadow-xl border border-gray-100 py-1 z-50">
                        <div class="px-4 py-2.5 border-b border-gray-50">
                            <p class="font-semibold text-sm text-gray-800 truncate">{{ auth()->user()->name ?? '' }}</p>
                            <p class="text-xs text-gray-400 truncate">{{ auth()->user()->email ?? '' }}</p>
                            @if(method_exists(auth()->user(), 'getRoleNames') && auth()->user()->getRoleNames()->isNotEmpty())
                            <p class="text-xs text-ceeac-blue font-medium mt-0.5">{{ auth()->user()->getRoleNames()->first() }}</p>
                            @endif
                        </div>
                        <a href="{{ route('app.profile.edit') }}"
                           class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                            <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Mon profil
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="flex items-center gap-2 px-4 py-2.5 text-sm text-ceeac-red hover:bg-red-50 w-full text-left transition-colors">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                Se déconnecter
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <div class="divider-ceeac" aria-hidden="true"></div>

    {{-- ─── Notifications flash ─── --}}
    @if (session('success') || session('error') || session('info') || session('warning'))
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 w-full space-y-2">
        @if (session('success'))
        <div class="flex items-center gap-3 bg-green-50 border border-ceeac-green text-ceeac-green px-4 py-3 rounded-xl text-sm" role="alert">
            <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ session('success') }}</span>
        </div>
        @endif
        @if (session('error'))
        <div class="flex items-center gap-3 bg-red-50 border border-ceeac-red text-ceeac-red px-4 py-3 rounded-xl text-sm" role="alert">
            <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ session('error') }}</span>
        </div>
        @endif
        @if (session('info'))
        <div class="flex items-center gap-3 bg-ceeac-blue-pale border border-ceeac-blue text-ceeac-blue px-4 py-3 rounded-xl text-sm" role="alert">
            <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ session('info') }}</span>
        </div>
        @endif
        @if (session('warning'))
        <div class="flex items-center gap-3 bg-ceeac-yellow-pale border border-ceeac-yellow text-yellow-800 px-4 py-3 rounded-xl text-sm" role="alert">
            <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <span>{{ session('warning') }}</span>
        </div>
        @endif
    </div>
    @endif

    {{-- ─── Contenu principal ─── --}}
    <main id="main-content" class="flex-1" role="main" tabindex="-1">
        @yield('content')
    </main>

    {{-- ─── Pied de page interne ─── --}}
    <footer class="bg-white border-t border-gray-100 py-3 mt-auto" role="contentinfo">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-1 text-xs text-gray-400">
            <span>&copy; {{ date('Y') }} Commission de la CEEAC — SUIVI-DEC 2.0</span>
            <span>Version {{ config('app.version', '2.0.0') }} — Espace interne sécurisé</span>
        </div>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
window.makeDonut = function(id, labels, data, colors) {
    var ctx = document.getElementById(id);
    if (!ctx) return;
    new Chart(ctx, {
        type: 'doughnut',
        data: { labels: labels, datasets: [{ data: data, backgroundColor: colors, borderWidth: 2, borderColor: '#fff' }] },
        options: { cutout: '65%', plugins: { legend: { position: 'bottom', labels: { font: { size: 11 }, padding: 12, boxWidth: 12 } } }, animation: { duration: 600 } }
    });
};
window.makeBar = function(id, labels, data, color) {
    var ctx = document.getElementById(id);
    if (!ctx) return;
    new Chart(ctx, {
        type: 'bar',
        data: { labels: labels, datasets: [{ data: data, backgroundColor: color || '#003F87', borderRadius: 4 }] },
        options: { indexAxis: 'y', plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { stepSize: 1 } } }, animation: { duration: 600 } }
    });
};
</script>
@stack('scripts')
</body>
</html>
