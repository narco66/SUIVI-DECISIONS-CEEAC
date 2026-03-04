@extends('layouts.public')

@section('content')

{{-- ════════════════════════════════════════════════════════════
     A) HERO SECTION
════════════════════════════════════════════════════════════ --}}
<section class="relative overflow-hidden"
         style="background: linear-gradient(135deg, #003F87 0%, #00296B 55%, #1A5CAD 100%);"
         aria-labelledby="hero-title">

    {{-- Décorations d'arrière-plan --}}
    <div class="absolute inset-0 overflow-hidden pointer-events-none" aria-hidden="true">
        <div class="absolute -top-20 -right-20 w-96 h-96 rounded-full" style="background:rgba(255,255,255,0.04); filter:blur(60px);"></div>
        <div class="absolute bottom-10 -left-10 w-72 h-72 rounded-full" style="background:rgba(249,168,37,0.12); filter:blur(48px);"></div>
        {{-- Motif pointillé --}}
        <div class="absolute inset-0" style="background-image:radial-gradient(circle at 1px 1px, rgba(255,255,255,0.06) 1px, transparent 0); background-size:28px 28px;"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-28 lg:py-32">
        <div class="max-w-3xl">

            {{-- Badge officiel --}}
            <div class="inline-flex items-center gap-2 rounded-full px-4 py-1.5 mb-6"
                 style="background:rgba(255,255,255,0.15); border:1px solid rgba(255,255,255,0.3);">
                <span class="h-2 w-2 rounded-full bg-ceeac-yellow animate-pulse" aria-hidden="true"></span>
                <span class="text-white text-sm font-medium">Commission de la CEEAC — Plateforme officielle</span>
            </div>

            {{-- Titre principal --}}
            <h1 id="hero-title" class="text-4xl sm:text-5xl lg:text-6xl font-black text-white leading-tight mb-5">
                Piloter.<br>
                Suivre.<br>
                <span class="text-ceeac-yellow">Rendre compte.</span>
            </h1>

            {{-- Description --}}
            <p class="text-lg sm:text-xl leading-relaxed mb-8 max-w-2xl" style="color:rgba(255,255,255,0.88);">
                SUIVI-DEC 2.0 est la plateforme institutionnelle de la Commission de la CEEAC pour le suivi des décisions communautaires, la gestion par résultats (RBM), le contrôle budgétaire et l'audit de conformité.
            </p>

            {{-- Boutons CTA --}}
            <div class="flex flex-wrap gap-4 mb-14">
                <a href="{{ route('login') }}"
                   class="inline-flex items-center gap-2 px-7 py-3 rounded-lg text-base font-bold shadow-xl transition-all hover:shadow-2xl active:scale-95"
                   style="background:#F9A825; color:#003F87;"
                   aria-label="Accéder à l'espace sécurisé SUIVI-DEC 2.0">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                    </svg>
                    Se connecter
                </a>
                <a href="#modules"
                   class="inline-flex items-center gap-2 px-7 py-3 rounded-lg text-base font-semibold text-white transition-all"
                   style="background:rgba(255,255,255,0.15); border:2px solid rgba(255,255,255,0.5);"
                   aria-label="Voir les modules de la plateforme">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                    Voir les modules
                </a>
            </div>

            {{-- Encarts valeurs clés --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4" role="list" aria-label="Valeurs clés de la plateforme">
                @foreach ([
                    ['icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'label' => 'Traçabilité', 'desc' => 'Journal d\'audit complet, horodaté et inaltérable'],
                    ['icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', 'label' => 'Pilotage RBM', 'desc' => 'Indicateurs, cibles, avancement en temps réel'],
                    ['icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'label' => 'Redevabilité', 'desc' => 'Tableaux de bord par rôle, rapports et exports'],
                ] as $encart)
                <div class="rounded-xl p-4 flex items-start gap-3" role="listitem"
                     style="background:rgba(255,255,255,0.12); border:1px solid rgba(255,255,255,0.22);">
                    <div class="h-10 w-10 rounded-lg flex items-center justify-center flex-shrink-0"
                         style="background:rgba(249,168,37,0.25);" aria-hidden="true">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color:#F9A825;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $encart['icon'] }}"/>
                        </svg>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-white">{{ $encart['label'] }}</div>
                        <div class="text-xs leading-relaxed mt-0.5" style="color:rgba(255,255,255,0.78);">{{ $encart['desc'] }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Vague de transition vers la section suivante --}}
    <div class="absolute bottom-0 left-0 right-0 overflow-hidden leading-none pointer-events-none" aria-hidden="true">
        <svg viewBox="0 0 1440 60" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" class="w-full h-12">
            <path d="M0,60 C360,0 1080,0 1440,60 L1440,60 L0,60 Z" fill="#F5F7FA"/>
        </svg>
    </div>
</section>


{{-- ════════════════════════════════════════════════════════════
     B) POURQUOI SUIVI-DEC ? (Contexte + Bénéfices)
════════════════════════════════════════════════════════════ --}}
<section class="bg-ceeac-silver section-py" id="apropos" aria-labelledby="apropos-title">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- En-tête de section --}}
        <div class="text-center mb-12">
            <span class="badge-blue mb-3 inline-block">À propos</span>
            <h2 id="apropos-title" class="section-title">Pourquoi SUIVI-DEC 2.0 ?</h2>
            <p class="section-subtitle mx-auto text-center mt-3">
                La Commission de la CEEAC gère un volume croissant de décisions institutionnelles. SUIVI-DEC 2.0 centralise, structure et sécurise ce suivi pour garantir la redevabilité et l'efficacité organisationnelle.
            </p>
        </div>

        {{-- Problème → Solution --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-14">
            <div class="card-ceeac border-l-4 border-ceeac-red">
                <div class="flex items-center gap-3 mb-4">
                    <div class="h-10 w-10 rounded-lg bg-red-50 flex items-center justify-center flex-shrink-0" aria-hidden="true">
                        <svg class="h-5 w-5 text-ceeac-red" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-ceeac-blue-dark">Problématique actuelle</h3>
                </div>
                <ul class="space-y-2.5 text-sm text-gray-600" role="list">
                    @foreach ([
                        'Décisions dispersées sans traçabilité centralisée',
                        'Suivi manuel des plans d\'action, risque d\'omissions',
                        'Absence d\'indicateurs RBM consolidés par instance',
                        'Contrôle budgétaire fragmenté, validation non horodatée',
                        'Documents justificatifs non sécurisés, pas de versioning',
                        'Aucun tableau de bord consolidé pour les décideurs',
                    ] as $prob)
                    <li class="flex items-start gap-2">
                        <svg class="h-4 w-4 mt-0.5 text-ceeac-red flex-shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                        <span>{{ $prob }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>

            <div class="card-ceeac border-l-4 border-ceeac-green">
                <div class="flex items-center gap-3 mb-4">
                    <div class="h-10 w-10 rounded-lg bg-green-50 flex items-center justify-center flex-shrink-0" aria-hidden="true">
                        <svg class="h-5 w-5 text-ceeac-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-ceeac-blue-dark">Ce que SUIVI-DEC apporte</h3>
                </div>
                <ul class="space-y-2.5 text-sm text-gray-600" role="list">
                    @foreach ([
                        'Registre centralisé et sécurisé de toutes les décisions',
                        'Plans d\'action décomposés, affectés et suivis en temps réel',
                        'RBM intégré : indicateurs, cibles, avancement automatique',
                        'Workflow institutionnel validé jusqu\'à la Présidence',
                        'Visa CFC obligatoire avant engagement budgétaire',
                        'GED sécurisée avec versioning et contrôle d\'accès',
                    ] as $sol)
                    <li class="flex items-start gap-2">
                        <svg class="h-4 w-4 mt-0.5 text-ceeac-green flex-shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        <span>{{ $sol }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>

        {{-- Cartes bénéfices --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" role="list" aria-label="Bénéfices de la plateforme">
            @foreach ([
                ['color' => 'blue',   'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'titre' => 'Conformité', 'texte' => 'Chaque action, validation et décision est auditée et conforme aux normes institutionnelles.'],
                ['color' => 'green',  'icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'titre' => 'Performance', 'texte' => 'Indicateurs RBM en temps réel pour mesurer l\'impact de chaque décision sur les objectifs stratégiques.'],
                ['color' => 'yellow', 'icon' => 'M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z', 'titre' => 'Visibilité', 'texte' => 'Tableaux de bord personnalisés par rôle : Président, Commissaires, Directions, Auditeur, CFC.'],
                ['color' => 'blue',   'icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z', 'titre' => 'Sécurité', 'texte' => 'Accès contrôlé par rôle, GED hors webroot, chiffrement, et journalisation de chaque action sensible.'],
            ] as $benefit)
            <div class="card-ceeac text-center group" role="listitem">
                <div class="h-14 w-14 rounded-2xl bg-ceeac-{{ $benefit['color'] }}-pale flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform" aria-hidden="true">
                    <svg class="h-7 w-7 text-ceeac-{{ $benefit['color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $benefit['icon'] }}"/>
                    </svg>
                </div>
                <h3 class="font-bold text-ceeac-blue-dark mb-2">{{ $benefit['titre'] }}</h3>
                <p class="text-sm text-gray-500 leading-relaxed">{{ $benefit['texte'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ════════════════════════════════════════════════════════════
     C) MODULES CLÉS
════════════════════════════════════════════════════════════ --}}
<section class="bg-white section-py" id="modules" aria-labelledby="modules-title">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-12">
            <span class="badge-blue mb-3 inline-block">Fonctionnalités</span>
            <h2 id="modules-title" class="section-title">Modules clés de la plateforme</h2>
            <p class="section-subtitle mx-auto text-center mt-3">
                Une suite intégrée de modules couvrant l'ensemble du cycle de vie des décisions institutionnelles.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5" role="list" aria-label="Modules fonctionnels">
            @foreach ([
                [
                    'num'   => '01',
                    'color' => 'blue',
                    'icon'  => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
                    'titre' => 'Référentiel Décisions',
                    'desc'  => 'Enregistrement, classification et suivi de toutes les décisions par instance et type d\'acte.',
                ],
                [
                    'num'   => '02',
                    'color' => 'green',
                    'icon'  => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01',
                    'titre' => 'Plans d\'action',
                    'desc'  => 'Déclinaison des décisions en actions, affectation des responsables, jalons et livrables.',
                ],
                [
                    'num'   => '03',
                    'color' => 'yellow',
                    'icon'  => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
                    'titre' => 'RBM & KPI',
                    'desc'  => 'Indicateurs, baseline, cibles et calcul automatique du taux d\'avancement par période.',
                ],
                [
                    'num'   => '04',
                    'color' => 'blue',
                    'icon'  => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15',
                    'titre' => 'Workflow institutionnel',
                    'desc'  => 'Circuit de validation : Directions → Commissaires → Cabinet → Vice-Président → Président.',
                ],
                [
                    'num'   => '05',
                    'color' => 'green',
                    'icon'  => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
                    'titre' => 'Contrôle budgétaire',
                    'desc'  => 'Visa CFC obligatoire, suivi engagement/exécution, rapports d\'écarts budgétaires.',
                ],
                [
                    'num'   => '06',
                    'color' => 'blue',
                    'icon'  => 'M5 19a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5a2 2 0 00-2-2H9a2 2 0 00-2 2v5a2 2 0 01-2 2z',
                    'titre' => 'GED sécurisée',
                    'desc'  => 'Documents justificatifs avec versioning, métadonnées et accès contrôlé hors webroot.',
                ],
                [
                    'num'   => '07',
                    'color' => 'yellow',
                    'icon'  => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                    'titre' => 'Tableaux de bord',
                    'desc'  => 'Dashboards personnalisés par rôle avec graphiques Chart.js et exports PDF/Excel.',
                ],
                [
                    'num'   => '08',
                    'color' => 'blue',
                    'icon'  => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
                    'titre' => 'Audit & traçabilité',
                    'desc'  => 'Journal d\'audit complet : toutes les actions, utilisateurs, IP et horodatages conservés.',
                ],
            ] as $module)
            <article class="card-ceeac group" role="listitem" aria-labelledby="module-{{ $module['num'] }}-title">
                <div class="flex items-start gap-3 mb-3">
                    <div class="h-11 w-11 rounded-xl bg-ceeac-{{ $module['color'] }}-pale flex items-center justify-center flex-shrink-0 group-hover:bg-ceeac-{{ $module['color'] }} transition-colors" aria-hidden="true">
                        <svg class="h-5 w-5 text-ceeac-{{ $module['color'] }} group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $module['icon'] }}"/>
                        </svg>
                    </div>
                    <span class="text-xs font-black text-gray-300 mt-1">M{{ $module['num'] }}</span>
                </div>
                <h3 id="module-{{ $module['num'] }}-title" class="font-bold text-ceeac-blue-dark text-sm mb-1.5">
                    {{ $module['titre'] }}
                </h3>
                <p class="text-xs text-gray-500 leading-relaxed">{{ $module['desc'] }}</p>
            </article>
            @endforeach
        </div>

        {{-- CTA vers connexion --}}
        <div class="text-center mt-12">
            <p class="text-gray-500 text-sm mb-4">Accédez à tous ces modules depuis votre espace sécurisé</p>
            <a href="{{ route('login') }}"
               class="btn-ceeac-outline inline-flex"
               aria-label="Se connecter pour accéder aux modules">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                </svg>
                Accéder à la plateforme
            </a>
        </div>
    </div>
</section>


{{-- ════════════════════════════════════════════════════════════
     D) SÉCURITÉ & CONFORMITÉ
════════════════════════════════════════════════════════════ --}}
<section class="bg-ceeac-blue section-py" id="securite" aria-labelledby="securite-title">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-12">
            <span class="inline-block bg-white/15 text-white text-xs font-semibold px-3 py-1 rounded-full mb-3">
                Sécurité & conformité
            </span>
            <h2 id="securite-title" class="text-3xl font-black text-white mb-3">
                Une architecture conçue pour la sécurité institutionnelle
            </h2>
            <p class="text-blue-100 text-base max-w-2xl mx-auto leading-relaxed">
                SUIVI-DEC 2.0 applique les standards de sécurité les plus stricts pour protéger les données institutionnelles de la Commission de la CEEAC.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
            @foreach ([
                [
                    'icon'  => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z',
                    'titre' => 'Contrôle d\'accès RBAC',
                    'desc'  => 'Rôles granulaires : Président, VP, Commissaires, SG, Directions, Auditeur, CFC. Chaque action est conditionnée par des permissions précises.',
                ],
                [
                    'icon'  => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
                    'titre' => 'Journal d\'audit immuable',
                    'desc'  => 'Toutes les actions critiques (création, modification, validation, téléchargement) sont journalisées avec IP, agent, horodatage et valeurs avant/après.',
                ],
                [
                    'icon'  => 'M5 19a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5a2 2 0 00-2-2H9a2 2 0 00-2 2v5a2 2 0 01-2 2z',
                    'titre' => 'GED hors webroot',
                    'desc'  => 'Les documents sont stockés en dehors du dossier public, servis uniquement via des routes protégées après vérification d\'autorisation.',
                ],
                [
                    'icon'  => 'M13 10V3L4 14h7v7l9-11h-7z',
                    'titre' => 'Protection CSRF & XSS',
                    'desc'  => 'Tous les formulaires sont protégés par jetons CSRF. Les entrées utilisateur sont validées et assainies via FormRequest Laravel.',
                ],
                [
                    'icon'  => 'M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z',
                    'titre' => 'Isolation du périmètre public',
                    'desc'  => 'Cette page ne contient aucune donnée interne, aucune API sensible, aucune statistique réelle. La séparation public/privé est strictement enforced.',
                ],
                [
                    'icon'  => 'M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z',
                    'titre' => 'Politiques d\'accès (Policies)',
                    'desc'  => 'Laravel Policies et Gates définissent qui peut voir, créer, modifier ou supprimer chaque ressource. Spatie Permission pour la gestion des rôles.',
                ],
            ] as $item)
            <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-xl p-5">
                <div class="flex items-start gap-3">
                    <div class="h-10 w-10 rounded-lg bg-ceeac-yellow/20 flex items-center justify-center flex-shrink-0" aria-hidden="true">
                        <svg class="h-5 w-5 text-ceeac-yellow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-white font-bold text-sm mb-1.5">{{ $item['titre'] }}</h3>
                        <p class="text-blue-100 text-xs leading-relaxed">{{ $item['desc'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Disclaimer de sécurité --}}
        <div class="bg-white/10 backdrop-blur-sm border border-ceeac-yellow/30 rounded-xl p-5 flex items-start gap-4 max-w-3xl mx-auto" role="note" aria-label="Avertissement de confidentialité">
            <div class="h-10 w-10 rounded-full bg-ceeac-yellow/20 flex items-center justify-center flex-shrink-0" aria-hidden="true">
                <svg class="h-5 w-5 text-ceeac-yellow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-ceeac-yellow font-bold text-sm mb-1">Avertissement de confidentialité</p>
                <p class="text-blue-100 text-sm leading-relaxed">
                    <strong>Aucune donnée institutionnelle n'est accessible sur cette page publique.</strong>
                    Toutes les décisions, plans d'action, indicateurs, documents et rapports sont exclusivement accessibles aux agents accrédités, après authentification et vérification de leurs droits d'accès.
                </p>
            </div>
        </div>
    </div>
</section>


{{-- ════════════════════════════════════════════════════════════
     E) PROCESSUS INSTITUTIONNEL (Timeline)
════════════════════════════════════════════════════════════ --}}
<section class="bg-ceeac-silver section-py" id="processus" aria-labelledby="processus-title">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-12">
            <span class="badge-blue mb-3 inline-block">Circuit institutionnel</span>
            <h2 id="processus-title" class="section-title">Cycle de vie d'une décision</h2>
            <p class="section-subtitle mx-auto text-center mt-3">
                Du Sommet des Chefs d'État à la clôture : chaque étape du processus est tracée, validée et archivée.
            </p>
        </div>

        {{-- Timeline horizontale (desktop) / verticale (mobile) --}}
        <div class="relative">

            {{-- Ligne de connexion (desktop) --}}
            <div class="hidden lg:block absolute top-10 left-0 right-0 h-0.5 bg-gradient-to-r from-ceeac-blue via-ceeac-yellow to-ceeac-green mx-28" aria-hidden="true"></div>

            <ol class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-7 gap-6 lg:gap-3 relative" aria-label="Étapes du processus institutionnel">
                @foreach ([
                    ['num' => 1, 'color' => 'blue',   'bg' => 'bg-ceeac-blue',  'titre' => 'Enregistrement',      'desc' => 'Saisie de la décision, classification et affectation des responsables'],
                    ['num' => 2, 'color' => 'blue',   'bg' => 'bg-ceeac-blue-mid', 'titre' => 'Déclinaison',     'desc' => 'Création du plan d\'action avec actions, jalons et livrables'],
                    ['num' => 3, 'color' => 'yellow', 'bg' => 'bg-ceeac-yellow','titre' => 'Validation',          'desc' => 'Circuit de validation : Commissaires → Cabinet → VP → Président'],
                    ['num' => 4, 'color' => 'green',  'bg' => 'bg-ceeac-green', 'titre' => 'Exécution',           'desc' => 'Mise en œuvre par les Directions, mise à jour des indicateurs RBM'],
                    ['num' => 5, 'color' => 'blue',   'bg' => 'bg-ceeac-blue',  'titre' => 'Contrôle CFC',        'desc' => 'Visa obligatoire du Contrôleur Financier pour tout engagement budgétaire'],
                    ['num' => 6, 'color' => 'yellow', 'bg' => 'bg-ceeac-yellow','titre' => 'Audit',               'desc' => 'Contrôle de conformité et revue du journal d\'audit par l\'Auditeur interne'],
                    ['num' => 7, 'color' => 'green',  'bg' => 'bg-ceeac-green', 'titre' => 'Clôture',             'desc' => 'Archivage final, rapport de clôture et capitalisation des leçons apprises'],
                ] as $step)
                <li class="flex flex-col items-center text-center relative" role="listitem">
                    {{-- Numéro d'étape --}}
                    <div class="h-10 w-10 rounded-full {{ $step['bg'] }} text-white flex items-center justify-center font-black text-sm shadow-lg mb-3 ring-4 ring-white relative z-10"
                         aria-label="Étape {{ $step['num'] }}">
                        {{ $step['num'] }}
                    </div>

                    {{-- Flèche mobile --}}
                    @if (!$loop->last)
                    <div class="lg:hidden h-6 w-0.5 bg-ceeac-blue-pale mx-auto mb-2" aria-hidden="true"></div>
                    @endif

                    <h3 class="font-bold text-ceeac-blue-dark text-sm mb-1.5">{{ $step['titre'] }}</h3>
                    <p class="text-xs text-gray-500 leading-relaxed px-1">{{ $step['desc'] }}</p>
                </li>
                @endforeach
            </ol>
        </div>

        {{-- Note processus --}}
        <div class="mt-10 text-center">
            <p class="text-sm text-gray-500 italic">
                À chaque étape, les documents justificatifs sont joints via la GED sécurisée et toutes les actions sont journalisées automatiquement.
            </p>
        </div>
    </div>
</section>


{{-- ════════════════════════════════════════════════════════════
     F) ACTEURS INSTITUTIONNELS
════════════════════════════════════════════════════════════ --}}
<section class="bg-white section-py" aria-labelledby="acteurs-title">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="badge-blue mb-3 inline-block">Gouvernance</span>
            <h2 id="acteurs-title" class="section-title">Acteurs institutionnels</h2>
            <p class="section-subtitle mx-auto text-center mt-3">
                SUIVI-DEC 2.0 est conçu autour de la gouvernance réelle de la Commission de la CEEAC, avec un profil adapté pour chaque acteur.
            </p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4" role="list" aria-label="Acteurs institutionnels de la plateforme">
            @foreach ([
                ['role' => 'Président de la Commission',         'desc' => 'Supervision stratégique & validation finale',    'badge' => 'blue'],
                ['role' => 'Vice-Président',                     'desc' => 'Assistance à la supervision stratégique',         'badge' => 'blue'],
                ['role' => 'Commissaires',                       'desc' => 'Coordination des départements techniques',         'badge' => 'green'],
                ['role' => 'Cabinet du Président',               'desc' => 'Coordination institutionnelle',                   'badge' => 'yellow'],
                ['role' => 'Secrétaire Général',                 'desc' => 'Coordination appui & soutien',                   'badge' => 'green'],
                ['role' => 'Directions techniques',              'desc' => 'Mise en œuvre des décisions',                    'badge' => 'blue'],
                ['role' => 'Directions appui & soutien',         'desc' => 'Mise en œuvre des actions transversales',        'badge' => 'blue'],
                ['role' => 'Auditeur interne',                   'desc' => 'Contrôle & conformité',                          'badge' => 'yellow'],
                ['role' => 'Contrôleur Financier (CFC)',         'desc' => 'Contrôle budgétaire & visa',                     'badge' => 'green'],
                ['role' => 'Administrateur système',             'desc' => 'Paramétrage & gestion globale',                  'badge' => 'blue'],
            ] as $acteur)
            <div class="card-ceeac text-center p-4" role="listitem">
                <div class="h-10 w-10 rounded-full bg-ceeac-{{ $acteur['badge'] }}-pale flex items-center justify-center mx-auto mb-2" aria-hidden="true">
                    <svg class="h-5 w-5 text-ceeac-{{ $acteur['badge'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <p class="font-bold text-ceeac-blue-dark text-xs mb-1">{{ $acteur['role'] }}</p>
                <p class="text-gray-400 text-xs leading-snug">{{ $acteur['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ════════════════════════════════════════════════════════════
     G) CTA FINAL
════════════════════════════════════════════════════════════ --}}
<section class="py-16 relative overflow-hidden"
         style="background: linear-gradient(135deg, #003F87 0%, #00296B 55%, #1A5CAD 100%);"
         aria-labelledby="cta-title">
    <div class="max-w-3xl mx-auto px-4 text-center">
        <div class="h-14 w-14 rounded-2xl flex items-center justify-center mx-auto mb-5"
             style="background:rgba(249,168,37,0.25);" aria-hidden="true">
            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color:#F9A825;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
            </svg>
        </div>
        <h2 id="cta-title" class="text-3xl font-black text-white mb-4">
            Accédez à votre espace sécurisé
        </h2>
        <p class="text-base mb-8 leading-relaxed" style="color:rgba(255,255,255,0.85);">
            SUIVI-DEC 2.0 est réservé aux agents accrédités de la Commission de la CEEAC. Connectez-vous avec vos identifiants institutionnels.
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('login') }}"
               class="inline-flex items-center gap-2 px-8 py-3 rounded-lg text-base font-bold shadow-xl transition-all hover:shadow-2xl active:scale-95"
               style="background:#F9A825; color:#003F87;"
               aria-label="Se connecter à SUIVI-DEC 2.0">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                </svg>
                Se connecter
            </a>
            <a href="#modules"
               class="inline-flex items-center gap-2 px-8 py-3 rounded-lg text-base font-semibold text-white transition-all"
               style="background:rgba(255,255,255,0.15); border:2px solid rgba(255,255,255,0.5);"
               aria-label="Retour aux modules">
                Explorer les modules
            </a>
        </div>
        <p class="text-blue-300 text-xs mt-6">
            Problème de connexion ? Contactez votre administrateur système.
        </p>
    </div>
</section>

@endsection
