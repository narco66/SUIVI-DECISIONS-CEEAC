@extends('layouts.app')

@section('title', 'Action — ' . $action->titre)

@section('content')
<div class="py-6">
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

    {{-- Fil d'Ariane --}}
    <nav class="flex items-center gap-2 text-sm text-gray-400 mb-4" aria-label="Fil d'Ariane">
        <a href="{{ route('app.decisions.index') }}" class="hover:text-ceeac-blue">Décisions</a>
        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <a href="{{ route('app.decisions.show', $action->decision) }}" class="hover:text-ceeac-blue">{{ $action->decision->numero_reference ?? '—' }}</a>
        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-ceeac-blue-dark font-semibold truncate max-w-xs">{{ $action->titre }}</span>
    </nav>

    @php
        $couleur = $action->statut_couleur;
        $classBadge = match($couleur) {
            'green'  => 'bg-ceeac-green-pale text-ceeac-green',
            'blue'   => 'bg-ceeac-blue-pale text-ceeac-blue',
            'yellow' => 'bg-ceeac-yellow-pale text-yellow-700',
            'red'    => 'bg-ceeac-red-pale text-ceeac-red',
            default  => 'bg-gray-100 text-gray-600',
        };
    @endphp

    {{-- En-tête action --}}
    <div class="card-ceeac mb-5">
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
            <div class="flex-1">
                <div class="flex items-center gap-3 mb-2 flex-wrap">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $classBadge }}">
                        {{ $action->statut_label }}
                    </span>
                    @if ($action->est_critique)
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-ceeac-red-pale text-ceeac-red rounded-full text-xs font-bold animate-pulse">
                        ⚠ Critique — +{{ $action->jours_retard }}j de retard
                    </span>
                    @elseif ($action->est_en_retard)
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-ceeac-yellow-pale text-yellow-700 rounded-full text-xs font-semibold">
                        ↗ +{{ $action->jours_retard }}j de retard
                    </span>
                    @endif
                    @if ($action->priorite === 'haute')
                    <span class="px-2 py-0.5 bg-orange-100 text-orange-700 rounded text-xs font-semibold">↑ Haute priorité</span>
                    @endif
                </div>
                <h1 class="text-xl font-black text-ceeac-blue-dark">{{ $action->titre }}</h1>
                @if ($action->description)
                <p class="text-sm text-gray-600 mt-1">{{ $action->description }}</p>
                @endif
            </div>
            @can('update', $action)
            <a href="{{ route('app.actions.edit', $action) }}"
               class="flex items-center gap-2 px-4 py-2 bg-ceeac-blue text-white rounded-lg text-sm font-semibold hover:bg-ceeac-blue-dark transition-colors flex-shrink-0">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Modifier
            </a>
            @endcan
        </div>

        {{-- Avancement --}}
        <div class="mt-4">
            <div class="flex items-center justify-between mb-1">
                <span class="text-xs font-semibold text-gray-600">Avancement</span>
                <span class="text-sm font-bold text-ceeac-blue">{{ $action->taux_avancement }}%</span>
            </div>
            <div class="h-2.5 bg-gray-100 rounded-full overflow-hidden" role="progressbar"
                 aria-valuenow="{{ $action->taux_avancement }}" aria-valuemin="0" aria-valuemax="100">
                <div class="h-full rounded-full transition-all duration-500
                    {{ $action->taux_avancement >= 100 ? 'bg-ceeac-green' : ($action->taux_avancement >= 50 ? 'bg-ceeac-blue' : 'bg-ceeac-yellow') }}"
                     style="width: {{ $action->taux_avancement }}%"></div>
            </div>
        </div>

        {{-- Méta-données --}}
        <dl class="mt-4 grid grid-cols-2 sm:grid-cols-4 gap-4 pt-4 border-t border-gray-100">
            <div>
                <dt class="text-xs text-gray-400">Direction</dt>
                <dd class="text-sm font-semibold text-gray-800">{{ $action->direction->code ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-xs text-gray-400">Responsable</dt>
                <dd class="text-sm font-semibold text-gray-800">{{ $action->responsable->name ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-xs text-gray-400">Début → Échéance</dt>
                <dd class="text-sm font-semibold text-gray-800">
                    {{ $action->date_debut?->format('d/m/Y') }} → {{ $action->date_fin_prevue?->format('d/m/Y') }}
                </dd>
            </div>
            <div>
                <dt class="text-xs text-gray-400">Budget prévisionnel</dt>
                <dd class="text-sm font-semibold text-gray-800">
                    {{ $action->budget_previsionnel ? number_format($action->budget_previsionnel, 0, ',', ' ') . ' FCFA' : '—' }}
                </dd>
            </div>
        </dl>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Colonne principale : Indicateurs RBM --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- M03 — Indicateurs SMART --}}
            <div class="card-ceeac">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-bold text-ceeac-blue-dark flex items-center gap-2">
                        <span class="h-6 w-6 rounded-lg bg-ceeac-green-pale flex items-center justify-center text-ceeac-green text-xs font-black" aria-hidden="true">RBM</span>
                        Indicateurs SMART
                    </h2>
                    @can('update', $action)
                    <button onclick="document.getElementById('form-indicateur').classList.toggle('hidden')"
                            class="text-xs text-ceeac-blue hover:text-ceeac-blue-dark font-semibold">
                        + Ajouter
                    </button>
                    @endcan
                </div>

                {{-- Formulaire ajout indicateur --}}
                @can('update', $action)
                <div id="form-indicateur" class="hidden mb-4 p-4 bg-gray-50 rounded-xl border border-gray-200">
                    <form action="{{ route('app.indicateurs.store', $action) }}" method="POST" class="space-y-3">
                        @csrf
                        <div class="grid grid-cols-2 gap-3">
                            <div class="col-span-2">
                                <input type="text" name="titre" placeholder="Intitulé de l'indicateur *" required
                                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                            </div>
                            <div>
                                <input type="text" name="unite" placeholder="Unité (%, nb, FCFA…)"
                                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                            </div>
                            <div>
                                <select name="type" class="w-full py-2 px-3 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                                    <option value="quantitatif">Quantitatif</option>
                                    <option value="qualitatif">Qualitatif</option>
                                </select>
                            </div>
                            <div>
                                <input type="number" name="baseline" placeholder="Baseline *" required step="0.01"
                                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                            </div>
                            <div>
                                <input type="number" name="cible" placeholder="Cible *" required step="0.01"
                                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                            </div>
                            <div>
                                <select name="frequence_mesure" class="w-full py-2 px-3 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                                    <option value="mensuelle">Mensuelle</option>
                                    <option value="trimestrielle" selected>Trimestrielle</option>
                                    <option value="semestrielle">Semestrielle</option>
                                    <option value="annuelle">Annuelle</option>
                                </select>
                            </div>
                        </div>
                        <div class="flex justify-end gap-2">
                            <button type="button" onclick="document.getElementById('form-indicateur').classList.add('hidden')"
                                    class="px-3 py-1.5 text-sm text-gray-500 hover:text-ceeac-blue transition-colors">
                                Annuler
                            </button>
                            <button type="submit" class="px-4 py-1.5 bg-ceeac-green text-white rounded-lg text-sm font-semibold hover:bg-green-700 transition-colors">
                                Ajouter l'indicateur
                            </button>
                        </div>
                    </form>
                </div>
                @endcan

                @if ($action->indicateurs->isEmpty())
                <p class="text-sm text-gray-400 text-center py-4">Aucun indicateur RBM défini. (Min. 2 recommandés selon OS3)</p>
                @else
                <div class="space-y-4">
                    @foreach ($action->indicateurs->where('actif', true) as $ind)
                    <div class="border border-gray-100 rounded-xl p-4 hover:border-ceeac-blue/30 transition-colors">
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-gray-800">{{ $ind->titre }}</p>
                                <p class="text-xs text-gray-400 mt-0.5">{{ $ind->type_libelle }} · {{ $ind->frequence_mesure }}</p>
                            </div>
                            @if ($ind->cible_atteint)
                            <span class="px-2 py-0.5 bg-ceeac-green-pale text-ceeac-green rounded-full text-xs font-bold">✓ Cible</span>
                            @endif
                        </div>
                        {{-- Barre de progression indicateur --}}
                        <div class="mt-3">
                            <div class="flex justify-between text-xs text-gray-500 mb-1">
                                <span>Baseline: {{ $ind->baseline }} {{ $ind->unite }}</span>
                                <span class="font-semibold text-ceeac-blue">{{ $ind->valeur_actuelle }} {{ $ind->unite }}</span>
                                <span>Cible: {{ $ind->cible }} {{ $ind->unite }}</span>
                            </div>
                            <div class="h-2 bg-gray-100 rounded-full overflow-hidden" role="progressbar"
                                 aria-valuenow="{{ $ind->taux_progression }}" aria-valuemin="0" aria-valuemax="100"
                                 aria-label="{{ $ind->taux_progression }}% vers la cible">
                                <div class="h-full rounded-full transition-all duration-500
                                    {{ $ind->taux_progression >= 100 ? 'bg-ceeac-green' : 'bg-ceeac-blue' }}"
                                     style="width: {{ $ind->taux_progression }}%"></div>
                            </div>
                            <p class="text-xs text-gray-400 mt-1 text-right">{{ $ind->taux_progression }}% vers la cible</p>
                        </div>

                        {{-- Mesurer l'indicateur --}}
                        @can('update', $action)
                        <details class="mt-3">
                            <summary class="text-xs text-ceeac-blue cursor-pointer hover:text-ceeac-blue-dark font-semibold select-none">
                                + Enregistrer une mesure
                            </summary>
                            <form action="{{ route('app.indicateurs.mesurer', $ind) }}" method="POST"
                                  class="mt-2 grid grid-cols-3 gap-2">
                                @csrf
                                <input type="number" name="valeur" placeholder="Valeur *" required step="0.01"
                                       class="px-2 py-1.5 border border-gray-200 rounded-lg text-xs focus:ring-1 focus:ring-ceeac-blue outline-none">
                                <input type="date" name="date_mesure" value="{{ now()->format('Y-m-d') }}" required
                                       class="px-2 py-1.5 border border-gray-200 rounded-lg text-xs focus:ring-1 focus:ring-ceeac-blue outline-none">
                                <button type="submit"
                                        class="px-3 py-1.5 bg-ceeac-blue text-white rounded-lg text-xs font-semibold hover:bg-ceeac-blue-dark transition-colors">
                                    Enregistrer
                                </button>
                            </form>
                        </details>
                        @endcan

                        {{-- Historique mesures --}}
                        @if ($ind->mesures->isNotEmpty())
                        <div class="mt-3 pt-3 border-t border-gray-100">
                            <p class="text-xs font-semibold text-gray-400 mb-2">Historique des mesures</p>
                            <div class="space-y-1">
                                @foreach ($ind->mesures->take(3) as $mesure)
                                <div class="flex items-center justify-between text-xs text-gray-600">
                                    <span class="font-semibold">{{ $mesure->valeur }} {{ $ind->unite }}</span>
                                    <span class="text-gray-400">{{ $mesure->date_mesure?->format('d/m/Y') }}</span>
                                    <span class="text-gray-400">{{ $mesure->mesurePar->name ?? '—' }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

        </div>

        {{-- Colonne latérale : Budget + Observations --}}
        <div class="space-y-5">

            {{-- M05 — Budget --}}
            <div class="card-ceeac">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-bold text-ceeac-blue-dark flex items-center gap-2">
                        <span class="h-5 w-5 rounded-lg bg-ceeac-yellow-pale flex items-center justify-center" aria-hidden="true">
                            <svg class="h-3 w-3 text-yellow-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </span>
                        Budget (M05)
                    </h2>
                    @can('create', \App\Models\Budget::class)
                    <button onclick="document.getElementById('form-budget').classList.toggle('hidden')"
                            class="text-xs text-ceeac-blue font-semibold hover:text-ceeac-blue-dark">+ Ajouter</button>
                    @endcan
                </div>

                @can('create', \App\Models\Budget::class)
                <div id="form-budget" class="hidden mb-4 p-3 bg-gray-50 rounded-xl border border-gray-200">
                    <form action="{{ route('app.budgets.store', $action) }}" method="POST" class="space-y-3">
                        @csrf
                        <input type="number" name="montant_previsionnel" placeholder="Montant prévisionnel (FCFA) *"
                               required min="0" step="1000"
                               class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                        <input type="text" name="ligne_budgetaire" placeholder="Code ligne budgétaire"
                               class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                        <input type="text" name="exercice" value="{{ date('Y') }}" placeholder="Exercice"
                               class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                        <div class="flex justify-end">
                            <button type="submit"
                                    class="px-4 py-1.5 bg-ceeac-yellow text-ceeac-blue-dark rounded-lg text-sm font-bold hover:bg-yellow-400 transition-colors">
                                Soumettre au CFC
                            </button>
                        </div>
                    </form>
                </div>
                @endcan

                @if ($action->budget->isEmpty())
                <p class="text-xs text-gray-400 text-center py-3">Aucune ligne budgétaire.</p>
                @else
                <div class="space-y-3">
                    @foreach ($action->budget as $bgt)
                    @php
                        $bc = $bgt->statut_couleur;
                        $bbadge = match($bc) {
                            'green'  => 'bg-ceeac-green-pale text-ceeac-green',
                            'yellow' => 'bg-ceeac-yellow-pale text-yellow-700',
                            'red'    => 'bg-ceeac-red-pale text-ceeac-red',
                            default  => 'bg-gray-100 text-gray-600',
                        };
                    @endphp
                    <div class="border border-gray-100 rounded-xl p-3">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-mono text-gray-500">{{ $bgt->exercice }}{{ $bgt->ligne_budgetaire ? ' · ' . $bgt->ligne_budgetaire : '' }}</span>
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $bbadge }}">{{ $bgt->statut_label }}</span>
                        </div>
                        <div class="grid grid-cols-3 gap-2 text-center">
                            <div>
                                <p class="text-xs text-gray-400">Prévisionnel</p>
                                <p class="text-sm font-bold text-gray-800">{{ number_format($bgt->montant_previsionnel, 0, ',', ' ') }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">Engagé</p>
                                <p class="text-sm font-bold text-ceeac-blue">{{ number_format($bgt->montant_engage, 0, ',', ' ') }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">Réalisé</p>
                                <p class="text-sm font-bold text-ceeac-green">{{ number_format($bgt->montant_realise, 0, ',', ' ') }}</p>
                            </div>
                        </div>
                        {{-- Barre exécution --}}
                        <div class="mt-2 h-1.5 bg-gray-100 rounded-full overflow-hidden" role="progressbar"
                             aria-valuenow="{{ $bgt->taux_execution }}" aria-valuemin="0" aria-valuemax="100">
                            <div class="h-full bg-ceeac-green rounded-full" style="width: {{ $bgt->taux_execution }}%"></div>
                        </div>
                        <p class="text-xs text-gray-400 text-right mt-0.5">{{ $bgt->taux_execution }}% réalisé</p>

                        {{-- Actions CFC --}}
                        @if ($bgt->statut_validation === 'en_attente')
                        @can('validerCfc', \App\Models\Budget::class)
                        <div class="flex gap-2 mt-2 pt-2 border-t border-gray-100">
                            <form action="{{ route('app.budgets.valider', $bgt) }}" method="POST" class="flex-1">
                                @csrf
                                <button type="submit"
                                        class="w-full py-1 px-2 bg-ceeac-green text-white rounded text-xs font-semibold hover:bg-green-700 transition-colors">
                                    ✓ Valider CFC
                                </button>
                            </form>
                            <form action="{{ route('app.budgets.rejeter', $bgt) }}" method="POST" class="flex-1"
                                  x-data="{ open: false }">
                                @csrf
                                <button type="button" @click="open = !open"
                                        class="w-full py-1 px-2 bg-ceeac-red-pale text-ceeac-red rounded text-xs font-semibold hover:bg-red-100 transition-colors">
                                    ✗ Rejeter
                                </button>
                                <div x-show="open" x-cloak class="mt-2 space-y-1">
                                    <input type="text" name="motif_rejet" placeholder="Motif de rejet *" required
                                           class="w-full px-2 py-1 border border-gray-200 rounded text-xs focus:ring-1 focus:ring-ceeac-red outline-none">
                                    <button type="submit"
                                            class="w-full py-1 bg-ceeac-red text-white rounded text-xs font-semibold">Confirmer rejet</button>
                                </div>
                            </form>
                        </div>
                        @endcan
                        @endif
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            {{-- Observations --}}
            @if ($action->observations)
            <div class="card-ceeac">
                <h3 class="text-sm font-bold text-ceeac-blue-dark mb-2">Observations</h3>
                <p class="text-sm text-gray-600 leading-relaxed">{{ $action->observations }}</p>
            </div>
            @endif

        </div>
    </div>

</div>
</div>
@endsection
