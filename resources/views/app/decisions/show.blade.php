@extends('layouts.app')

@section('title', $decision->numero_reference)

@section('content')
<div class="py-6">
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-5" aria-label="Fil d'Ariane">
        <a href="{{ route('app.decisions.index') }}" class="hover:text-ceeac-blue transition-colors">Décisions</a>
        <svg class="h-4 w-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
        <span class="text-ceeac-blue font-mono text-xs">{{ $decision->numero_reference }}</span>
    </nav>

    {{-- Stepper : cycle de vie (7 étapes) --}}
    @php
        $stepStatuts = [
            1 => ['label' => 'Enregistrement', 'statuts' => ['draft'],                                                                     'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
            2 => ['label' => 'Soumission',     'statuts' => ['soumis'],                                                                     'icon' => 'M12 19l9 2-9-18-9 18 9-2zm0 0v-8'],
            3 => ['label' => 'Validation',     'statuts' => ['valide_commissaire','consolide_cabinet','valide_vp','valide_president'],       'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
            4 => ['label' => 'Publication',   'statuts' => ['publie'],                                                                      'icon' => 'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064'],
            5 => ['label' => 'Contrôle CFC',  'statuts' => [],                                                                             'icon' => 'M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z'],
            6 => ['label' => 'Audit',         'statuts' => [],                                                                             'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
            7 => ['label' => 'Clôture',       'statuts' => ['cloture'],                                                                     'icon' => 'M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4'],
        ];

        $currentStep = 1;
        $isPubOrClosed = in_array($decision->statut, ['publie', 'cloture']);
        foreach ($stepStatuts as $num => $cfg) {
            if (in_array($decision->statut, $cfg['statuts'])) { $currentStep = $num; break; }
        }
        // Étapes CFC (5) et Audit (6) sont transversales — considérées "en cours" si publie ou cloture
        if ($isPubOrClosed) {
            if ($decision->statut === 'cloture') { $currentStep = 7; }
            else { $currentStep = 4; }
        }
    @endphp
    <div class="card-ceeac mb-5 overflow-x-auto">
        <ol class="flex items-start gap-0 min-w-max" aria-label="Cycle de vie de la décision">
            @foreach ($stepStatuts as $num => $cfg)
            @php
                $done    = $num < $currentStep || ($decision->statut === 'cloture');
                $active  = $num === $currentStep;
                $future  = $num > $currentStep;
                // CFC et Audit : toujours "accessible" une fois publie
                if (in_array($num, [5,6]) && $isPubOrClosed) { $done = false; $active = true; $future = false; }
            @endphp
            <li class="flex flex-col items-center flex-1 min-w-[80px]">
                <div class="flex items-center w-full">
                    @if ($num > 1)
                    <div class="flex-1 h-0.5 {{ $done ? 'bg-ceeac-blue' : ($active ? 'bg-ceeac-blue/40' : 'bg-gray-200') }} transition-all"></div>
                    @endif
                    <div class="flex-shrink-0 h-9 w-9 rounded-full flex items-center justify-center border-2 transition-all
                        {{ $done  ? 'bg-ceeac-blue border-ceeac-blue text-white' : '' }}
                        {{ $active ? 'bg-white border-ceeac-blue text-ceeac-blue shadow-md ring-2 ring-ceeac-blue/20' : '' }}
                        {{ $future ? 'bg-white border-gray-200 text-gray-300' : '' }}"
                        aria-current="{{ $active ? 'step' : 'false' }}">
                        @if ($done)
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                        @else
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $cfg['icon'] }}"/>
                        </svg>
                        @endif
                    </div>
                    @if ($num < count($stepStatuts))
                    <div class="flex-1 h-0.5 {{ $done ? 'bg-ceeac-blue' : 'bg-gray-200' }} transition-all"></div>
                    @endif
                </div>
                <span class="text-[10px] font-medium mt-1.5 text-center leading-tight
                    {{ $done ? 'text-ceeac-blue' : ($active ? 'text-ceeac-blue font-bold' : 'text-gray-400') }}">
                    {{ $cfg['label'] }}
                </span>
                @if ($active && $decision->prochainValideurRole())
                <span class="text-[9px] text-gray-400 mt-0.5">→ {{ $decision->prochainValideurRole() }}</span>
                @endif
            </li>
            @endforeach
        </ol>
    </div>

    {{-- En-tête décision --}}
    <div class="card-ceeac mb-5">
        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
            <div class="flex-1 min-w-0">
                {{-- Badge statut --}}
                @php
                    $classBg = match($decision->statut_couleur) {
                        'green'  => 'bg-ceeac-green-pale text-ceeac-green',
                        'blue'   => 'bg-ceeac-blue-pale text-ceeac-blue',
                        'yellow' => 'bg-ceeac-yellow-pale text-yellow-700',
                        'red'    => 'bg-ceeac-red-pale text-ceeac-red',
                        default  => 'bg-gray-100 text-gray-600',
                    };
                @endphp
                <div class="flex flex-wrap items-center gap-2 mb-3">
                    <span class="badge-blue font-mono text-xs">{{ $decision->numero_reference }}</span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $classBg }}">
                        {{ $decision->statut_label }}
                    </span>
                    @if ($decision->priorite === 'urgente')
                    <span class="badge-yellow text-xs">⚡ Urgente</span>
                    @elseif ($decision->priorite === 'haute')
                    <span class="badge-blue text-xs">↑ Haute</span>
                    @endif
                    @if ($decision->confidentiel)
                    <span class="inline-flex items-center gap-1 bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full text-xs font-medium">
                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        Confidentiel
                    </span>
                    @endif
                    @if ($decision->est_en_retard)
                    <span class="inline-flex items-center gap-1 bg-red-50 text-ceeac-red px-2 py-0.5 rounded-full text-xs font-semibold animate-pulse">
                        ⚠ En retard
                    </span>
                    @endif
                </div>

                <h1 class="text-xl font-black text-ceeac-blue-dark leading-snug mb-2">{{ $decision->titre }}</h1>

                @if ($decision->objet)
                <p class="text-gray-600 text-sm leading-relaxed">{{ $decision->objet }}</p>
                @endif

                {{-- Thématiques --}}
                @if ($decision->thematiques->isNotEmpty())
                <div class="flex flex-wrap gap-1.5 mt-3">
                    @foreach ($decision->thematiques as $th)
                    <span class="text-xs px-2 py-0.5 rounded-full font-medium"
                          style="background-color: {{ $th->couleur }}18; color: {{ $th->couleur }}; border: 1px solid {{ $th->couleur }}40;">
                        {{ $th->libelle }}
                    </span>
                    @endforeach
                </div>
                @endif
            </div>

            {{-- Actions rapides --}}
            <div class="flex flex-wrap gap-2 flex-shrink-0">
                @can('update', $decision)
                @if ($decision->est_modifiable)
                <a href="{{ route('app.decisions.edit', $decision) }}" class="btn-ceeac-outline text-sm px-4 py-2">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Modifier
                </a>
                @endif
                @endcan

                {{-- Soumettre (draft) ou Re-soumettre (rejete) --}}
                @can('soumettre', $decision)
                @if (in_array($decision->statut, ['draft', 'rejete']))
                <form method="POST" action="{{ route('app.decisions.soumettre', $decision) }}" class="inline">
                    @csrf
                    <button type="submit"
                            onclick="return confirm('{{ $decision->statut === 'rejete' ? 'Re-soumettre cette décision après correction ?' : 'Soumettre cette décision pour validation ?' }}')"
                            class="{{ $decision->statut === 'rejete' ? 'bg-ceeac-yellow text-white hover:bg-yellow-600' : 'btn-ceeac-primary' }} text-sm px-4 py-2 rounded-lg font-semibold flex items-center gap-1.5 transition-colors">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        {{ $decision->statut === 'rejete' ? 'Re-soumettre' : 'Soumettre' }}
                    </button>
                </form>
                @endif
                @endcan

                {{-- Valider (workflow avancement) --}}
                @can('valider', $decision)
                @if (!in_array($decision->statut, ['draft', 'rejete', 'publie', 'cloture']))
                <div x-data="{ open: false }">
                    <button @click="open = true" class="bg-ceeac-green text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-ceeac-green-light transition-colors flex items-center gap-1.5">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Valider → {{ \App\Models\Decision::STATUTS_LABELS[$decision->prochainStatut()] ?? '' }}
                    </button>
                    {{-- Modal de validation --}}
                    <div x-show="open" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40" @click.self="open = false">
                        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6">
                            <h2 class="text-lg font-bold text-ceeac-blue-dark mb-3">Confirmer la validation</h2>
                            <p class="text-sm text-gray-500 mb-4">
                                Vous allez faire passer la décision au statut
                                <strong>{{ \App\Models\Decision::STATUTS_LABELS[$decision->prochainStatut()] ?? '' }}</strong>.
                            </p>
                            <form method="POST" action="{{ route('app.decisions.valider', $decision) }}">
                                @csrf
                                <div class="mb-4">
                                    <label for="commentaire_val" class="block text-sm font-semibold text-gray-700 mb-1.5">Commentaire (optionnel)</label>
                                    <textarea id="commentaire_val" name="commentaire" rows="3"
                                              class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none"
                                              placeholder="Commentaire de validation…"></textarea>
                                </div>
                                <div class="flex gap-3 justify-end">
                                    <button type="button" @click="open = false" class="btn-ceeac-outline text-sm px-4 py-2">Annuler</button>
                                    <button type="submit" class="bg-ceeac-green text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-ceeac-green-light">Confirmer</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endif
                @endcan

                {{-- Rejeter --}}
                @can('rejeter', $decision)
                @if (!in_array($decision->statut, ['draft', 'rejete', 'publie', 'cloture']))
                <div x-data="{ open: false }">
                    <button @click="open = true" class="bg-red-50 text-ceeac-red border border-ceeac-red px-4 py-2 rounded-lg text-sm font-semibold hover:bg-red-100 transition-colors flex items-center gap-1.5">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        Rejeter
                    </button>
                    <div x-show="open" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40" @click.self="open = false">
                        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6">
                            <h2 class="text-lg font-bold text-ceeac-red mb-3">Rejeter la décision</h2>
                            <form method="POST" action="{{ route('app.decisions.rejeter', $decision) }}">
                                @csrf
                                <div class="mb-4">
                                    <label for="motif_rejet" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                        Motif du rejet <span class="text-ceeac-red">*</span>
                                    </label>
                                    <textarea id="motif_rejet" name="motif_rejet" rows="4" required minlength="10"
                                              class="w-full px-3 py-2 border border-ceeac-red rounded-lg text-sm focus:ring-2 focus:ring-ceeac-red outline-none"
                                              placeholder="Expliquez le motif du rejet (min. 10 caractères)…"></textarea>
                                </div>
                                <div class="flex gap-3 justify-end">
                                    <button type="button" @click="open = false" class="btn-ceeac-outline text-sm px-4 py-2">Annuler</button>
                                    <button type="submit" class="bg-ceeac-red text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-red-800">Confirmer le rejet</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endif
                @endcan
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Colonne principale --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- Méta-infos --}}
            <div class="card-ceeac">
                <h2 class="font-bold text-ceeac-blue-dark text-sm uppercase tracking-wide mb-4">Informations générales</h2>
                <dl class="grid grid-cols-2 gap-x-6 gap-y-4 text-sm">
                    <div>
                        <dt class="text-gray-400 text-xs mb-0.5">Instance émettrice</dt>
                        <dd class="font-semibold text-gray-800">{{ $decision->instance->libelle ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-400 text-xs mb-0.5">Type d'acte</dt>
                        <dd class="font-semibold text-gray-800">{{ $decision->typeActe->libelle ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-400 text-xs mb-0.5">Date d'adoption</dt>
                        <dd class="font-semibold text-gray-800">{{ $decision->date_adoption?->format('d/m/Y') ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-400 text-xs mb-0.5">Échéance</dt>
                        <dd class="font-semibold {{ $decision->est_en_retard ? 'text-ceeac-red' : 'text-gray-800' }}">
                            {{ $decision->date_echeance?->format('d/m/Y') ?? '—' }}
                            @if ($decision->est_en_retard) <span class="text-xs">(En retard)</span> @endif
                        </dd>
                    </div>
                    @if ($decision->session_reference)
                    <div class="col-span-2">
                        <dt class="text-gray-400 text-xs mb-0.5">Session de référence</dt>
                        <dd class="font-semibold text-gray-800">{{ $decision->session_reference }}</dd>
                    </div>
                    @endif
                    @if ($decision->lieu_adoption)
                    <div>
                        <dt class="text-gray-400 text-xs mb-0.5">Lieu d'adoption</dt>
                        <dd class="font-semibold text-gray-800">{{ $decision->lieu_adoption }}</dd>
                    </div>
                    @endif
                    <div>
                        <dt class="text-gray-400 text-xs mb-0.5">Langue</dt>
                        <dd class="font-semibold text-gray-800">{{ strtoupper($decision->langue) }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Avancement --}}
            <div class="card-ceeac">
                <h2 class="font-bold text-ceeac-blue-dark text-sm uppercase tracking-wide mb-4">Taux d'exécution global</h2>
                <div class="flex items-center gap-4">
                    <div class="flex-1">
                        <div class="h-3 bg-gray-100 rounded-full overflow-hidden" role="progressbar"
                             aria-valuenow="{{ $decision->taux_execution }}" aria-valuemin="0" aria-valuemax="100"
                             aria-label="{{ $decision->taux_execution }}% d'avancement">
                            <div class="h-full rounded-full transition-all duration-500
                                {{ $decision->taux_execution >= 100 ? 'bg-ceeac-green' : ($decision->taux_execution >= 50 ? 'bg-ceeac-blue' : 'bg-ceeac-yellow') }}"
                                 style="width: {{ $decision->taux_execution }}%"></div>
                        </div>
                        <p class="text-xs text-gray-400 mt-1">Calculé depuis les plans d'action associés</p>
                    </div>
                    <span class="text-2xl font-black {{ $decision->taux_execution >= 100 ? 'text-ceeac-green' : 'text-ceeac-blue-dark' }}">
                        {{ $decision->taux_execution }}%
                    </span>
                </div>
            </div>

            {{-- Plans d'action (M02) --}}
            <div class="card-ceeac">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-ceeac-blue-dark text-sm uppercase tracking-wide">
                        Plans d'action
                        @if ($decision->actions->isNotEmpty())
                        <span class="ml-1.5 inline-flex items-center justify-center h-5 w-5 rounded-full bg-ceeac-blue text-white text-xs font-bold">{{ $decision->actions->count() }}</span>
                        @endif
                    </h2>
                    @can('create', \App\Models\Action::class)
                    <a href="{{ route('app.actions.create', ['decision_id' => $decision->id]) }}"
                       class="text-xs font-semibold text-ceeac-blue hover:text-ceeac-blue-dark transition-colors">
                        + Ajouter une action
                    </a>
                    @endcan
                </div>

                @if ($decision->actions->isEmpty())
                <div class="text-center py-6">
                    <p class="text-sm text-gray-400 mb-2">Aucune action planifiée</p>
                    @can('create', \App\Models\Action::class)
                    <a href="{{ route('app.actions.create', ['decision_id' => $decision->id]) }}"
                       class="btn-ceeac-primary text-xs px-4 py-1.5">Créer le premier plan d'action</a>
                    @endcan
                </div>
                @else
                <div class="space-y-2">
                    @foreach ($decision->actions as $action)
                    @php
                        $ac = $action->statut_couleur;
                        $abadge = match($ac) {
                            'green'  => 'bg-ceeac-green-pale text-ceeac-green',
                            'blue'   => 'bg-ceeac-blue-pale text-ceeac-blue',
                            'yellow' => 'bg-ceeac-yellow-pale text-yellow-700',
                            'red'    => 'bg-ceeac-red-pale text-ceeac-red',
                            default  => 'bg-gray-100 text-gray-600',
                        };
                    @endphp
                    <div class="flex items-center gap-3 p-3 border border-gray-100 rounded-lg hover:border-ceeac-blue-pale hover:bg-gray-50 transition-colors group">
                        {{-- Avancement circulaire --}}
                        <div class="flex-shrink-0 relative h-10 w-10" title="{{ $action->taux_avancement }}%">
                            <svg class="h-10 w-10 -rotate-90" viewBox="0 0 36 36" aria-hidden="true">
                                <circle cx="18" cy="18" r="15.9" fill="none" stroke="#e5e7eb" stroke-width="3"/>
                                <circle cx="18" cy="18" r="15.9" fill="none"
                                        stroke="{{ $ac === 'green' ? '#2E7D32' : ($ac === 'red' ? '#C62828' : '#003F87') }}"
                                        stroke-width="3"
                                        stroke-dasharray="{{ round($action->taux_avancement * 100 / 100, 0) }} 100"
                                        stroke-linecap="round"/>
                            </svg>
                            <span class="absolute inset-0 flex items-center justify-center text-[9px] font-bold text-gray-700">
                                {{ $action->taux_avancement }}%
                            </span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <a href="{{ route('app.actions.show', $action) }}"
                               class="font-semibold text-sm text-gray-800 hover:text-ceeac-blue line-clamp-1 transition-colors">
                                {{ $action->titre }}
                            </a>
                            <div class="flex items-center gap-2 mt-0.5 flex-wrap">
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-semibold {{ $abadge }}">
                                    {{ $action->statut_label }}
                                </span>
                                @if ($action->est_critique)
                                <span class="text-xs text-ceeac-red font-semibold animate-pulse">⚠ Critique</span>
                                @elseif ($action->est_en_retard)
                                <span class="text-xs text-yellow-700 font-semibold">⏱ En retard</span>
                                @endif
                                <span class="text-xs text-gray-400">{{ $action->direction->code ?? '—' }}</span>
                                @if ($action->date_fin_prevue)
                                <span class="text-xs text-gray-400">· {{ $action->date_fin_prevue->format('d/m/Y') }}</span>
                                @endif
                            </div>
                        </div>
                        <a href="{{ route('app.actions.show', $action) }}"
                           class="flex-shrink-0 text-ceeac-blue opacity-0 group-hover:opacity-100 transition-opacity text-xs font-semibold"
                           aria-label="Voir l'action {{ $action->titre }}">
                            →
                        </a>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            {{-- Scan du document signé --}}
            @if ($decision->has_scan)
            <div class="card-ceeac">
                <h2 class="font-bold text-ceeac-blue-dark text-sm uppercase tracking-wide mb-4">Scan du document signé</h2>
                <div class="flex items-center gap-4 p-3 bg-gray-50 rounded-lg border border-gray-200">
                    <svg class="h-10 w-10 text-ceeac-blue flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-800 truncate">{{ $decision->scan_original_name }}</p>
                        <p class="text-xs text-gray-400">
                            {{ $decision->scan_mime }}
                            @if ($decision->scan_size) · {{ number_format($decision->scan_size / 1024, 0) }} Ko @endif
                            @if ($decision->scan_uploaded_at) · Uploadé le {{ $decision->scan_uploaded_at->format('d/m/Y') }} @endif
                        </p>
                    </div>
                    @can('viewScan', $decision)
                    <a href="{{ route('app.decisions.scan.download', $decision) }}"
                       class="btn-ceeac-outline text-xs px-3 py-1.5 flex-shrink-0"
                       aria-label="Télécharger le scan">
                        <svg class="h-4 w-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Télécharger
                    </a>
                    @endcan
                </div>
            </div>
            @endif

            {{-- Documents (GED M06) --}}
            <div class="card-ceeac" x-data="{ uploadOpen: false }">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-ceeac-blue-dark text-sm uppercase tracking-wide">
                        Documents (GED)
                        @if ($decision->documents->isNotEmpty())
                        <span class="ml-1.5 inline-flex items-center justify-center h-5 w-5 rounded-full bg-ceeac-blue text-white text-xs font-bold">{{ $decision->documents->count() }}</span>
                        @endif
                    </h2>
                    @can('update', $decision)
                    <button @click="uploadOpen = true"
                            class="text-xs font-semibold text-ceeac-blue hover:text-ceeac-blue-dark transition-colors flex items-center gap-1"
                            aria-label="Ajouter un document">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Ajouter
                    </button>
                    @endcan
                </div>

                {{-- Modal upload --}}
                @can('update', $decision)
                <div x-show="uploadOpen"
                     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40"
                     @click.self="uploadOpen = false"
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100">
                    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-base font-bold text-ceeac-blue-dark">Ajouter un document</h3>
                            <button @click="uploadOpen = false" class="text-gray-400 hover:text-gray-600" aria-label="Fermer">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                        <form method="POST"
                              action="{{ route('app.documents.store', $decision) }}"
                              enctype="multipart/form-data"
                              class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Titre <span class="text-ceeac-red">*</span></label>
                                <input type="text" name="titre" required maxlength="255"
                                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none"
                                       placeholder="Nom descriptif du document">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Catégorie <span class="text-ceeac-red">*</span></label>
                                <select name="categorie" required
                                        class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                                    @foreach (\App\Http\Controllers\App\DocumentController::CATEGORIES as $key => $label)
                                    <option value="{{ $key }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Fichier <span class="text-ceeac-red">*</span></label>
                                <input type="file" name="fichier" required
                                       accept=".pdf,.doc,.docx,.odt,.xls,.xlsx,.ods,.ppt,.pptx,.odp,.jpg,.jpeg,.png,.zip"
                                       class="w-full text-sm text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-ceeac-blue-pale file:text-ceeac-blue hover:file:bg-ceeac-blue hover:file:text-white file:transition-colors">
                                <p class="text-xs text-gray-400 mt-1">PDF, Word, Excel, PPT, image, ZIP — max 20 Mo</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <input type="checkbox" name="confidentiel" id="doc_conf" value="1"
                                       class="rounded border-gray-300 text-ceeac-blue focus:ring-ceeac-blue">
                                <label for="doc_conf" class="text-sm text-gray-600">Document confidentiel</label>
                            </div>
                            <div class="flex gap-3 justify-end pt-2">
                                <button type="button" @click="uploadOpen = false" class="btn-ceeac-outline text-sm px-4 py-2">Annuler</button>
                                <button type="submit" class="btn-ceeac-primary text-sm px-4 py-2">
                                    <svg class="h-4 w-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                    </svg>
                                    Téléverser
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                @endcan

                @if ($decision->documents->isEmpty())
                <div class="text-center py-6">
                    <svg class="h-10 w-10 text-gray-200 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <p class="text-sm text-gray-400">Aucun document attaché</p>
                </div>
                @else
                <ul class="space-y-2">
                    @foreach ($decision->documents as $doc)
                    <li class="flex items-center gap-3 p-2.5 border border-gray-100 rounded-lg hover:border-ceeac-blue-pale hover:bg-ceeac-blue-pale/20 transition-colors group">
                        <svg class="h-8 w-8 text-ceeac-blue flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-gray-800 truncate">{{ $doc->titre }}</p>
                            <p class="text-xs text-gray-400">{{ $doc->taille_formatee }} · v{{ $doc->version }}
                                @if ($doc->confidentiel) · <span class="text-gray-500">🔒 Confidentiel</span> @endif
                            </p>
                        </div>
                        <div class="flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            <a href="{{ $doc->urlTelechargement() }}"
                               class="text-xs text-ceeac-blue hover:text-ceeac-blue-dark font-semibold flex-shrink-0"
                               aria-label="Télécharger {{ $doc->titre }}">
                                Télécharger
                            </a>
                            @can('update', $decision)
                            <form method="POST" action="{{ route('app.documents.destroy', $doc) }}"
                                  onsubmit="return confirm('Supprimer ce document ?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="text-xs text-ceeac-red hover:text-red-800 font-semibold"
                                        aria-label="Supprimer {{ $doc->titre }}">
                                    Supprimer
                                </button>
                            </form>
                            @endcan
                        </div>
                    </li>
                    @endforeach
                </ul>
                @endif
            </div>

            {{-- Historique workflow --}}
            <div class="card-ceeac">
                <h2 class="font-bold text-ceeac-blue-dark text-sm uppercase tracking-wide mb-4">Historique du workflow</h2>
                @if ($decision->historique->isEmpty())
                <p class="text-sm text-gray-400 text-center py-4">Aucun historique</p>
                @else
                <ol class="relative border-l-2 border-ceeac-blue-pale ml-4 space-y-0" aria-label="Historique du workflow">
                    @foreach ($decision->historique as $h)
                    <li class="pl-5 pb-5 relative">
                        <div class="absolute -left-[9px] top-0 h-4 w-4 rounded-full bg-ceeac-blue border-2 border-white shadow" aria-hidden="true"></div>
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 mb-1">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="text-xs font-bold text-ceeac-blue-dark">{{ $h->statut_apres_label }}</span>
                                @if ($h->statut_avant)
                                <span class="text-xs text-gray-400">← {{ $h->statut_avant_label }}</span>
                                @endif
                            </div>
                            <time class="text-xs text-gray-400" datetime="{{ $h->created_at->toISOString() }}">
                                {{ $h->created_at->format('d/m/Y à H:i') }}
                            </time>
                        </div>
                        <p class="text-xs text-gray-600">
                            <span class="font-semibold">{{ $h->user->name ?? 'Système' }}</span>
                            @if ($h->commentaire) — {{ $h->commentaire }} @endif
                        </p>
                    </li>
                    @endforeach
                </ol>
                @endif
            </div>
        </div>

        {{-- Colonne latérale --}}
        <div class="space-y-5">

            {{-- Responsabilités --}}
            <div class="card-ceeac">
                <h2 class="font-bold text-ceeac-blue-dark text-sm uppercase tracking-wide mb-4">Responsabilités</h2>
                <ul class="space-y-3 text-sm">
                    <li>
                        <span class="text-gray-400 text-xs block mb-0.5">Créé par</span>
                        <span class="font-semibold text-gray-800">{{ $decision->auteur?->name ?? '—' }}</span>
                        <span class="text-gray-400 text-xs block">{{ $decision->created_at?->format('d/m/Y') }}</span>
                    </li>
                    @if ($decision->directionPilote)
                    <li>
                        <span class="text-gray-400 text-xs block mb-0.5">Direction pilote</span>
                        <span class="font-semibold text-gray-800">{{ $decision->directionPilote->sigle ?? $decision->directionPilote->libelle }}</span>
                    </li>
                    @endif
                    @if ($decision->commissaire)
                    <li>
                        <span class="text-gray-400 text-xs block mb-0.5">Commissaire</span>
                        <span class="font-semibold text-gray-800">{{ $decision->commissaire->nom_complet }}</span>
                    </li>
                    @endif
                    @if ($decision->validePar)
                    <li>
                        <span class="text-gray-400 text-xs block mb-0.5">Dernière validation</span>
                        <span class="font-semibold text-gray-800">{{ $decision->validePar->name }}</span>
                        <span class="text-gray-400 text-xs block">{{ $decision->valide_a?->format('d/m/Y à H:i') }}</span>
                    </li>
                    @endif
                </ul>
            </div>

            {{-- Périmètre organisationnel (Départements + Directions) --}}
            @if ($decision->departements->isNotEmpty())
            <div class="card-ceeac">
                <h2 class="font-bold text-ceeac-blue-dark text-sm uppercase tracking-wide mb-4">Périmètre organisationnel</h2>
                <div class="space-y-3">
                    @foreach ($decision->departements as $dept)
                    @php
                        $dirsOfDept = $decision->directions->filter(fn($d) => $d->pivot->departement_id == $dept->id);
                    @endphp
                    <div class="border border-gray-100 rounded-lg overflow-hidden">
                        <div class="bg-ceeac-silver px-3 py-2 flex items-center gap-2">
                            <span class="text-xs font-bold text-ceeac-blue-dark uppercase tracking-wide">{{ $dept->libelle }}</span>
                            <span class="px-1.5 py-0.5 bg-ceeac-blue-pale text-ceeac-blue rounded text-xs">{{ $dept->type_label }}</span>
                        </div>
                        @if ($dirsOfDept->isNotEmpty())
                        <ul class="divide-y divide-gray-50 px-3">
                            @foreach ($dirsOfDept as $dir)
                            <li class="flex items-center justify-between py-2 text-sm">
                                <span class="font-medium text-gray-700">{{ $dir->sigle ? "[{$dir->sigle}] " : '' }}{{ $dir->libelle }}</span>
                                @if ($dir->pivot->role)
                                <span class="text-xs px-2 py-0.5 rounded-full {{ $dir->pivot->role === 'pilote' ? 'badge-blue' : 'badge-green' }}">
                                    {{ $dir->pivot->role }}
                                </span>
                                @endif
                            </li>
                            @endforeach
                        </ul>
                        @else
                        <p class="px-3 py-2 text-xs text-gray-400 italic">Aucune direction sélectionnée dans ce département.</p>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            @elseif ($decision->directions->isNotEmpty())
            {{-- Fallback : affichage simple si pas de départements --}}
            <div class="card-ceeac">
                <h2 class="font-bold text-ceeac-blue-dark text-sm uppercase tracking-wide mb-4">Directions impliquées</h2>
                <ul class="space-y-2">
                    @foreach ($decision->directions as $dir)
                    <li class="flex items-center justify-between text-sm">
                        <span class="font-medium text-gray-700">{{ $dir->sigle ?? $dir->libelle }}</span>
                        @if ($dir->pivot->role)
                        <span class="text-xs px-2 py-0.5 rounded-full {{ $dir->pivot->role === 'pilote' ? 'badge-blue' : 'badge-green' }}">
                            {{ $dir->pivot->role }}
                        </span>
                        @endif
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif

            {{-- Objectifs stratégiques liés --}}
            @if ($decision->objectifsStrategiques->isNotEmpty())
            <div class="card-ceeac">
                <h2 class="font-bold text-ceeac-blue-dark text-sm uppercase tracking-wide mb-3">Objectifs stratégiques</h2>
                <ul class="space-y-2">
                    @foreach ($decision->objectifsStrategiques as $obj)
                    @php
                    $niveauCouleurs = ['impact'=>'purple','effet'=>'blue','produit'=>'green','activite'=>'yellow','sous_activite'=>'gray'];
                    $c = $niveauCouleurs[$obj->niveau] ?? 'gray';
                    @endphp
                    <li class="flex items-start gap-2 text-sm">
                        <span class="mt-0.5 bg-{{ $c }}-100 text-{{ $c }}-700 text-xs font-semibold px-2 py-0.5 rounded-full shrink-0">
                            {{ $obj->niveau_label }}
                        </span>
                        <div>
                            <span class="font-mono text-xs text-gray-400">{{ $obj->code }}</span>
                            <span class="ml-2 font-medium text-gray-700">{{ $obj->libelle }}</span>
                            <span class="ml-2 text-xs text-gray-400">— {{ $obj->cadre->libelle }}</span>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif

            {{-- Prochaine étape de validation --}}
            @if ($decision->prochainValideurRole() && !in_array($decision->statut, ['draft', 'rejete']))
            <div class="card-ceeac bg-ceeac-blue-pale/50 border border-ceeac-blue/20">
                <h2 class="font-bold text-ceeac-blue text-xs uppercase tracking-wide mb-2">Prochaine validation</h2>
                <div class="flex items-center gap-2">
                    <div class="h-7 w-7 rounded-full bg-ceeac-blue flex items-center justify-center flex-shrink-0" aria-hidden="true">
                        <svg class="h-3.5 w-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-ceeac-blue-dark">{{ $decision->prochainValideurRole() }}</p>
                        <p class="text-xs text-gray-500">En attente de validation</p>
                    </div>
                </div>
            </div>
            @endif

            {{-- Rejet --}}
            @if ($decision->statut === 'rejete' && $decision->motif_rejet)
            <div class="card-ceeac border-ceeac-red bg-red-50">
                <h2 class="font-bold text-ceeac-red text-sm uppercase tracking-wide mb-2">Motif du rejet</h2>
                <p class="text-sm text-gray-700">{{ $decision->motif_rejet }}</p>
            </div>
            @endif

            {{-- Actions destructives --}}
            @if ($decision->statut === 'publie')
            @can('cloturer', $decision)
            @php
                $actionsEnCours = $decision->actions->filter(fn($a) => !in_array($a->statut, ['terminee','annulee']))->count();
            @endphp
            <div class="card-ceeac border-ceeac-green-light bg-green-50" x-data="{ open: false }">
                <h2 class="font-bold text-ceeac-green text-sm mb-2">Clôture</h2>
                @if ($actionsEnCours > 0)
                <div class="bg-yellow-50 border border-ceeac-yellow rounded-lg p-2.5 mb-3 flex items-start gap-2">
                    <svg class="h-4 w-4 text-ceeac-yellow flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <p class="text-xs text-yellow-800">
                        <strong>{{ $actionsEnCours }} action(s)</strong> non terminée(s). La clôture archivera la décision dans son état actuel.
                    </p>
                </div>
                @else
                <p class="text-xs text-gray-600 mb-3">Toutes les actions sont terminées. La décision peut être clôturée et archivée.</p>
                @endif
                <button @click="open = true"
                        class="w-full bg-ceeac-green text-white py-2 rounded-lg text-sm font-semibold hover:bg-ceeac-green-light transition-colors">
                    Clôturer la décision
                </button>
                <div x-show="open" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40" @click.self="open = false">
                    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6">
                        <h2 class="text-lg font-bold text-ceeac-blue-dark mb-3">Clôturer la décision</h2>
                        @if ($actionsEnCours > 0)
                        <p class="text-sm text-yellow-700 bg-yellow-50 rounded-lg p-3 mb-4">
                            ⚠ {{ $actionsEnCours }} action(s) non terminée(s) seront archivées en l'état.
                        </p>
                        @endif
                        <form method="POST" action="{{ route('app.decisions.cloturer', $decision) }}">
                            @csrf
                            <textarea name="commentaire" rows="3"
                                      class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none mb-4"
                                      placeholder="Commentaire de clôture (optionnel)…"></textarea>
                            <div class="flex gap-3 justify-end">
                                <button type="button" @click="open = false" class="btn-ceeac-outline text-sm px-4 py-2">Annuler</button>
                                <button type="submit" class="bg-ceeac-green text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-ceeac-green-light">
                                    Confirmer la clôture
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endcan
            @endif
        </div>
    </div>

</div>
</div>
@endsection
