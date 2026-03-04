@extends('layouts.app')

@section('title', 'Administration')

@section('content')
<div class="py-6">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <div class="mb-6">
        <h1 class="text-2xl font-black text-ceeac-blue-dark">Administration</h1>
        <p class="text-gray-500 text-sm mt-0.5">Module M11 — Paramétrage institutionnel</p>
    </div>

    {{-- KPI --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-4 mb-8">
        @foreach ([
            ['label' => 'Utilisateurs',        'value' => $stats['utilisateurs'],        'color' => 'text-ceeac-blue'],
            ['label' => 'Rôles',               'value' => $stats['roles'],               'color' => 'text-ceeac-blue'],
            ['label' => 'Départements',        'value' => $stats['departements'],        'color' => 'text-ceeac-blue'],
            ['label' => 'Directions',          'value' => $stats['directions'],          'color' => 'text-ceeac-blue'],
            ['label' => 'Instances',           'value' => $stats['instances'],           'color' => 'text-ceeac-blue'],
            ['label' => "Types d'actes",       'value' => $stats['types_actes'],         'color' => 'text-ceeac-blue'],
            ['label' => 'Cadres stratégiques', 'value' => $stats['cadres_strategiques'], 'color' => 'text-purple-600'],
            ['label' => 'Sources financement', 'value' => $stats['sources_financement'], 'color' => 'text-ceeac-green'],
        ] as $kpi)
        <div class="card-ceeac text-center">
            <p class="text-2xl font-black {{ $kpi['color'] }}">{{ $kpi['value'] }}</p>
            <p class="text-xs text-gray-500 mt-0.5">{{ $kpi['label'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- Menu modules admin --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

        <a href="{{ route('app.admin.utilisateurs') }}"
           class="card-ceeac flex items-center gap-4 hover:border-ceeac-blue border-2 border-transparent transition-all group cursor-pointer">
            <div class="h-12 w-12 rounded-xl bg-ceeac-blue-pale flex items-center justify-center flex-shrink-0 group-hover:bg-ceeac-blue transition-colors" aria-hidden="true">
                <svg class="h-6 w-6 text-ceeac-blue group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>
            <div>
                <p class="font-bold text-ceeac-blue-dark group-hover:text-ceeac-blue transition-colors">Utilisateurs & Rôles</p>
                <p class="text-xs text-gray-500">Gestion des comptes et permissions RBAC</p>
            </div>
        </a>

        <a href="{{ route('app.admin.departements') }}"
           class="card-ceeac flex items-center gap-4 hover:border-ceeac-blue border-2 border-transparent transition-all group cursor-pointer">
            <div class="h-12 w-12 rounded-xl bg-ceeac-blue-pale flex items-center justify-center flex-shrink-0 group-hover:bg-ceeac-blue transition-colors" aria-hidden="true">
                <svg class="h-6 w-6 text-ceeac-blue group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            <div>
                <p class="font-bold text-ceeac-blue-dark group-hover:text-ceeac-blue transition-colors">Départements</p>
                <p class="text-xs text-gray-500">Regroupements des directions par commissariat/SG</p>
            </div>
        </a>

        <a href="{{ route('app.admin.directions') }}"
           class="card-ceeac flex items-center gap-4 hover:border-ceeac-blue border-2 border-transparent transition-all group cursor-pointer">
            <div class="h-12 w-12 rounded-xl bg-ceeac-green-pale flex items-center justify-center flex-shrink-0 group-hover:bg-ceeac-green transition-colors" aria-hidden="true">
                <svg class="h-6 w-6 text-ceeac-green group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <div>
                <p class="font-bold text-ceeac-blue-dark group-hover:text-ceeac-blue transition-colors">Directions</p>
                <p class="text-xs text-gray-500">Organigramme et unités organisationnelles</p>
            </div>
        </a>

        <a href="{{ route('app.admin.instances') }}"
           class="card-ceeac flex items-center gap-4 hover:border-ceeac-blue border-2 border-transparent transition-all group cursor-pointer">
            <div class="h-12 w-12 rounded-xl bg-ceeac-yellow-pale flex items-center justify-center flex-shrink-0 group-hover:bg-ceeac-yellow transition-colors" aria-hidden="true">
                <svg class="h-6 w-6 text-yellow-700 group-hover:text-ceeac-blue-dark transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/>
                </svg>
            </div>
            <div>
                <p class="font-bold text-ceeac-blue-dark group-hover:text-ceeac-blue transition-colors">Instances</p>
                <p class="text-xs text-gray-500">Sommets, Conseils des Ministres, instances techniques</p>
            </div>
        </a>

        <a href="{{ route('app.admin.types-actes') }}"
           class="card-ceeac flex items-center gap-4 hover:border-ceeac-blue border-2 border-transparent transition-all group cursor-pointer">
            <div class="h-12 w-12 rounded-xl bg-purple-50 flex items-center justify-center flex-shrink-0 group-hover:bg-purple-500 transition-colors" aria-hidden="true">
                <svg class="h-6 w-6 text-purple-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div>
                <p class="font-bold text-ceeac-blue-dark group-hover:text-ceeac-blue transition-colors">Types d'actes</p>
                <p class="text-xs text-gray-500">Règlements, Directives, Décisions, Recommandations</p>
            </div>
        </a>

        <a href="{{ route('app.admin.cadres-strategiques.index') }}"
           class="card-ceeac flex items-center gap-4 hover:border-purple-400 border-2 border-transparent transition-all group cursor-pointer">
            <div class="h-12 w-12 rounded-xl bg-purple-50 flex items-center justify-center flex-shrink-0 group-hover:bg-purple-600 transition-colors" aria-hidden="true">
                <svg class="h-6 w-6 text-purple-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <p class="font-bold text-ceeac-blue-dark group-hover:text-purple-700 transition-colors">Cadres stratégiques</p>
                <p class="text-xs text-gray-500">Plans pluriannuels, chaîne de résultats RBM</p>
            </div>
        </a>

        <a href="{{ route('app.admin.sources-financement.index') }}"
           class="card-ceeac flex items-center gap-4 hover:border-ceeac-green border-2 border-transparent transition-all group cursor-pointer">
            <div class="h-12 w-12 rounded-xl bg-ceeac-green-pale flex items-center justify-center flex-shrink-0 group-hover:bg-ceeac-green transition-colors" aria-hidden="true">
                <svg class="h-6 w-6 text-ceeac-green group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="font-bold text-ceeac-blue-dark group-hover:text-ceeac-green transition-colors">Sources de financement</p>
                <p class="text-xs text-gray-500">État, partenaires bilatéraux/multilatéraux, prêts</p>
            </div>
        </a>

    </div>

</div>
</div>
@endsection
