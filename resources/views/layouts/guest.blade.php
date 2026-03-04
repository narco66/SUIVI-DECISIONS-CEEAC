<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SUIVI-DEC 2.0') }} — {{ $title ?? 'Authentification' }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,900&display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-ceeac-silver min-h-screen">

    {{-- Fond institutionnel --}}
    <div class="min-h-screen flex flex-col lg:flex-row">

        {{-- Panneau gauche : branding CEEAC --}}
        <div class="hidden lg:flex lg:w-1/2 xl:w-2/5 bg-ceeac-blue flex-col items-center justify-center p-12 relative overflow-hidden">
            {{-- Motif décoratif --}}
            <div class="absolute inset-0 opacity-10">
                <div class="absolute -top-24 -left-24 h-96 w-96 rounded-full bg-white"></div>
                <div class="absolute -bottom-32 -right-32 h-[30rem] w-[30rem] rounded-full bg-ceeac-blue-dark"></div>
            </div>
            <div class="relative z-10 text-center max-w-xs">
                {{-- Logo --}}
                <div class="mb-8 flex justify-center">
                    @if (file_exists(public_path('images/logo-ceeac.png')))
                        <img src="{{ asset('images/logo-ceeac.png') }}" alt="Logo CEEAC" class="h-24 w-auto">
                    @else
                        <div class="h-24 w-24 rounded-2xl bg-white/20 flex items-center justify-center">
                            <svg class="h-14 w-14 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/>
                            </svg>
                        </div>
                    @endif
                </div>
                <h1 class="text-3xl font-black text-white mb-2 tracking-tight">SUIVI-DEC 2.0</h1>
                <p class="text-white/70 text-sm leading-relaxed mb-8">
                    Système de suivi des décisions institutionnelles de la Commission de la CEEAC
                </p>
                <div class="space-y-3">
                    <div class="flex items-center gap-3 bg-white/10 rounded-lg px-4 py-2.5 text-left">
                        <svg class="h-4 w-4 text-ceeac-yellow flex-shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                            <path fill-rule="evenodd" d="M10 1a4.5 4.5 0 00-4.5 4.5V9H5a2 2 0 00-2 2v6a2 2 0 002 2h10a2 2 0 002-2v-6a2 2 0 00-2-2h-.5V5.5A4.5 4.5 0 0010 1zm3 8V5.5a3 3 0 10-6 0V9h6z" clip-rule="evenodd"/>
                        </svg>
                        <span class="text-white/90 text-xs">Accès sécurisé & contrôle des rôles</span>
                    </div>
                    <div class="flex items-center gap-3 bg-white/10 rounded-lg px-4 py-2.5 text-left">
                        <svg class="h-4 w-4 text-ceeac-green flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-white/90 text-xs">Workflow institutionnel validé</span>
                    </div>
                    <div class="flex items-center gap-3 bg-white/10 rounded-lg px-4 py-2.5 text-left">
                        <svg class="h-4 w-4 text-ceeac-yellow flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span class="text-white/90 text-xs">Tableau de bord & rapports RBM</span>
                    </div>
                </div>
                <p class="mt-10 text-white/40 text-xs">
                    CEEAC &copy; {{ date('Y') }} — Tous droits réservés
                </p>
            </div>
        </div>

        {{-- Panneau droit : formulaire --}}
        <div class="flex-1 flex flex-col items-center justify-center px-4 sm:px-8 py-12">
            {{-- Logo mobile --}}
            <div class="lg:hidden mb-8 text-center">
                <a href="{{ route('home') }}" class="inline-flex flex-col items-center gap-2">
                    @if (file_exists(public_path('images/logo-ceeac.png')))
                        <img src="{{ asset('images/logo-ceeac.png') }}" alt="Logo CEEAC" class="h-14 w-auto">
                    @else
                        <div class="h-14 w-14 rounded-xl bg-ceeac-blue flex items-center justify-center">
                            <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/>
                            </svg>
                        </div>
                    @endif
                    <span class="text-xl font-black text-ceeac-blue">SUIVI-DEC 2.0</span>
                </a>
            </div>

            <div class="w-full max-w-md">
                <div class="card-ceeac">
                    {{ $slot }}
                </div>
                <p class="text-center text-xs text-gray-400 mt-6">
                    <a href="{{ route('home') }}" class="hover:text-ceeac-blue transition-colors">← Retour à l'accueil</a>
                </p>
            </div>
        </div>
    </div>

</body>
</html>
