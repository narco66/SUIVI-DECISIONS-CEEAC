@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<div class="py-6">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    {{-- En-tête --}}
    <div class="mb-6">
        <h1 class="text-2xl font-black text-ceeac-blue-dark">Tableau de bord</h1>
        <p class="text-gray-500 text-sm mt-0.5">
            Bienvenue, <span class="font-semibold text-ceeac-blue">{{ auth()->user()->name }}</span>
            @if(auth()->user()->getRoleNames()->isNotEmpty())
            — <span class="text-ceeac-blue">{{ auth()->user()->getRoleNames()->first() }}</span>
            @endif
        </p>
    </div>

    {{-- ══════════════════════════════════════════════════════════
         VUE EXÉCUTIF (admin, président, vice-président)
    ══════════════════════════════════════════════════════════ --}}
    @if ($role_type === 'executif')

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
        <div class="card-ceeac text-center">
            <p class="text-3xl font-black text-ceeac-blue">{{ $kpi['total_decisions'] }}</p>
            <p class="text-xs text-gray-500 mt-0.5">Décisions totales</p>
        </div>
        <div class="card-ceeac text-center">
            <p class="text-3xl font-black text-ceeac-blue">{{ $kpi['en_cours'] }}</p>
            <p class="text-xs text-gray-500 mt-0.5">En cours</p>
        </div>
        <div class="card-ceeac text-center">
            <p class="text-3xl font-black text-ceeac-green">{{ $kpi['publiees'] }}</p>
            <p class="text-xs text-gray-500 mt-0.5">Publiées</p>
        </div>
        <div class="card-ceeac text-center">
            <p class="text-3xl font-black text-gray-400">{{ $kpi['cloturees'] }}</p>
            <p class="text-xs text-gray-500 mt-0.5">Clôturées</p>
        </div>
        <div class="card-ceeac text-center">
            <p class="text-3xl font-black text-ceeac-red {{ $kpi['en_retard'] > 0 ? 'animate-pulse' : '' }}">{{ $kpi['en_retard'] }}</p>
            <p class="text-xs text-gray-500 mt-0.5">En retard</p>
        </div>
        <div class="card-ceeac text-center">
            <p class="text-3xl font-black {{ $kpi['taux_global'] >= 75 ? 'text-ceeac-green' : ($kpi['taux_global'] >= 50 ? 'text-ceeac-blue' : 'text-ceeac-yellow') }}">
                {{ $kpi['taux_global'] }}%
            </p>
            <p class="text-xs text-gray-500 mt-0.5">Taux global</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-5">
        <div class="card-ceeac lg:col-span-1 flex flex-col items-center">
            <h2 class="text-sm font-bold text-ceeac-blue-dark mb-3 self-start">Répartition par statut</h2>
            <canvas id="chartDecisionsStatut" height="200" aria-label="Graphique répartition des décisions par statut"></canvas>
        </div>
        <div class="card-ceeac lg:col-span-2">
            <div class="flex items-center justify-between mb-2">
                <h2 class="text-sm font-bold text-ceeac-blue-dark">Récapitulatif budgétaire</h2>
                <a href="{{ route('app.budgets.index') }}" class="text-xs text-ceeac-blue">Voir →</a>
            </div>
            <div class="grid grid-cols-3 gap-3 text-center">
                <div class="bg-ceeac-blue-pale/40 rounded-xl p-3">
                    <p class="text-xs text-gray-500 mb-1">Prévisionnel</p>
                    <p class="text-base font-black text-ceeac-blue">{{ number_format($kpi['budget_previsionnel'] / 1000000, 1, ',', ' ') }}<span class="text-xs font-normal">M</span></p>
                </div>
                <div class="bg-ceeac-yellow-pale/40 rounded-xl p-3">
                    <p class="text-xs text-gray-500 mb-1">Réalisé</p>
                    <p class="text-base font-black text-yellow-700">{{ number_format($kpi['budget_realise'] / 1000000, 1, ',', ' ') }}<span class="text-xs font-normal">M</span></p>
                </div>
                <div class="bg-ceeac-green-pale/40 rounded-xl p-3">
                    <p class="text-xs text-gray-500 mb-1">Taux</p>
                    <p class="text-base font-black text-ceeac-green">{{ $kpi['taux_budget'] }}<span class="text-xs font-normal">%</span></p>
                </div>
            </div>
            <div class="mt-4">
                <p class="text-xs text-gray-500 mb-1">Progression</p>
                <div class="h-2.5 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full bg-ceeac-green rounded-full transition-all" style="width: {{ $kpi['taux_budget'] }}%"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

        <div class="card-ceeac">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-ceeac-blue-dark">Décisions récentes</h2>
                <a href="{{ route('app.decisions.index') }}" class="text-xs text-ceeac-blue">Tout voir →</a>
            </div>
            @if ($decisions_recentes->isEmpty())
            <p class="text-sm text-gray-400 text-center py-4">Aucune décision enregistrée.</p>
            @else
            <div class="space-y-3">
                @foreach ($decisions_recentes as $dec)
                @php
                    $couleur = $dec->statut_couleur;
                    $badge = match($couleur) {
                        'green'  => 'bg-ceeac-green-pale text-ceeac-green',
                        'blue'   => 'bg-ceeac-blue-pale text-ceeac-blue',
                        'yellow' => 'bg-ceeac-yellow-pale text-yellow-700',
                        'red'    => 'bg-ceeac-red-pale text-ceeac-red',
                        default  => 'bg-gray-100 text-gray-600',
                    };
                @endphp
                <div class="flex items-center gap-3 p-3 border border-gray-100 rounded-xl hover:border-ceeac-blue/30 transition-colors">
                    <div class="flex-1 min-w-0">
                        <a href="{{ route('app.decisions.show', $dec) }}"
                           class="text-sm font-semibold text-gray-800 hover:text-ceeac-blue line-clamp-1">
                            {{ $dec->titre }}
                        </a>
                        <p class="text-xs text-gray-400 font-mono">{{ $dec->numero_reference }}</p>
                    </div>
                    <div class="text-right flex-shrink-0">
                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold {{ $badge }}">
                            {{ $dec->statut_label }}
                        </span>
                        <p class="text-xs text-gray-400 mt-0.5">{{ $dec->taux_execution }}%</p>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        <div class="card-ceeac">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-ceeac-blue-dark flex items-center gap-2">
                    <span class="h-5 w-5 rounded-full bg-ceeac-red-pale flex items-center justify-center" aria-hidden="true">
                        <span class="h-2 w-2 rounded-full bg-ceeac-red animate-pulse"></span>
                    </span>
                    Actions critiques (retard &gt; 30j)
                </h2>
                <a href="{{ route('app.actions.index', ['retard' => 1]) }}" class="text-xs text-ceeac-blue">Tout voir →</a>
            </div>
            @if ($actions_critiques->isEmpty())
            <div class="text-center py-6">
                <p class="text-sm text-ceeac-green font-semibold">✓ Aucune action en retard critique</p>
            </div>
            @else
            <div class="space-y-2">
                @foreach ($actions_critiques as $act)
                <div class="flex items-center gap-3 p-3 bg-ceeac-red-pale/30 border border-ceeac-red/20 rounded-xl">
                    <div class="flex-1 min-w-0">
                        <a href="{{ route('app.actions.show', $act) }}"
                           class="text-sm font-semibold text-gray-800 hover:text-ceeac-red line-clamp-1">
                            {{ $act->titre }}
                        </a>
                        <p class="text-xs text-gray-500">{{ $act->direction->code ?? '—' }} · {{ $act->responsable->name ?? '—' }}</p>
                    </div>
                    <span class="text-xs font-bold text-ceeac-red flex-shrink-0">+{{ $act->jours_retard }}j</span>
                </div>
                @endforeach
            </div>
            @endif
        </div>

    </div>

    {{-- ══════════════════════════════════════════════════════════
         VUE COORDINATION (commissaire, SG, cabinet)
    ══════════════════════════════════════════════════════════ --}}
    @elseif ($role_type === 'coordination')

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
        <div class="card-ceeac text-center">
            <p class="text-3xl font-black text-ceeac-blue">{{ $kpi['actions_planifiees'] }}</p>
            <p class="text-xs text-gray-500 mt-0.5">Planifiées</p>
        </div>
        <div class="card-ceeac text-center">
            <p class="text-3xl font-black text-ceeac-yellow">{{ $kpi['actions_en_cours'] }}</p>
            <p class="text-xs text-gray-500 mt-0.5">En cours</p>
        </div>
        <div class="card-ceeac text-center">
            <p class="text-3xl font-black text-ceeac-red {{ $kpi['actions_retard'] > 0 ? 'animate-pulse' : '' }}">{{ $kpi['actions_retard'] }}</p>
            <p class="text-xs text-gray-500 mt-0.5">En retard</p>
        </div>
        <div class="card-ceeac text-center">
            <p class="text-3xl font-black text-ceeac-green">{{ $kpi['actions_terminees'] }}</p>
            <p class="text-xs text-gray-500 mt-0.5">Terminées</p>
        </div>
        <div class="card-ceeac text-center">
            <p class="text-3xl font-black text-ceeac-blue">{{ $kpi['decisions_total'] }}</p>
            <p class="text-xs text-gray-500 mt-0.5">Décisions</p>
        </div>
        <div class="card-ceeac text-center">
            <p class="text-3xl font-black {{ $kpi['taux_global'] >= 75 ? 'text-ceeac-green' : 'text-ceeac-yellow' }}">{{ $kpi['taux_global'] }}%</p>
            <p class="text-xs text-gray-500 mt-0.5">Taux global</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <div class="card-ceeac">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-ceeac-blue-dark">Actions urgentes</h2>
                <a href="{{ route('app.actions.index', ['retard' => 1]) }}" class="text-xs text-ceeac-blue">Tout voir →</a>
            </div>
            @if ($actions_urgentes->isEmpty())
            <p class="text-sm text-ceeac-green font-semibold text-center py-4">✓ Aucune action en retard</p>
            @else
            <div class="space-y-2">
                @foreach ($actions_urgentes as $act)
                <div class="flex items-center gap-3 p-3 border border-ceeac-red/20 bg-ceeac-red-pale/20 rounded-xl">
                    <div class="flex-1 min-w-0">
                        <a href="{{ route('app.actions.show', $act) }}"
                           class="text-sm font-semibold text-gray-800 hover:text-ceeac-blue line-clamp-1">
                            {{ $act->titre }}
                        </a>
                        <p class="text-xs text-gray-500">{{ $act->direction->code ?? '—' }}</p>
                    </div>
                    <span class="text-xs font-bold text-ceeac-red">+{{ $act->jours_retard }}j</span>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        <div class="card-ceeac">
            <h2 class="text-base font-bold text-ceeac-blue-dark mb-4">Charge par direction</h2>
            @if ($par_direction->isEmpty())
            <p class="text-sm text-gray-400 text-center py-4">Aucune action active.</p>
            @else
            <canvas id="chartParDirection" height="180" aria-label="Graphique charge par direction"></canvas>
            @endif
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════
         VUE CFC
    ══════════════════════════════════════════════════════════ --}}
    @elseif ($role_type === 'cfc')

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
        <div class="card-ceeac text-center">
            <p class="text-3xl font-black text-ceeac-yellow {{ $kpi['en_attente'] > 0 ? 'animate-pulse' : '' }}">{{ $kpi['en_attente'] }}</p>
            <p class="text-xs text-gray-500 mt-0.5">En attente</p>
        </div>
        <div class="card-ceeac text-center">
            <p class="text-3xl font-black text-ceeac-green">{{ $kpi['valide_cfc'] }}</p>
            <p class="text-xs text-gray-500 mt-0.5">Validés</p>
        </div>
        <div class="card-ceeac text-center">
            <p class="text-3xl font-black text-ceeac-red">{{ $kpi['rejete'] }}</p>
            <p class="text-xs text-gray-500 mt-0.5">Rejetés</p>
        </div>
        <div class="card-ceeac col-span-2 sm:col-span-3">
            <p class="text-xs text-gray-400 mb-2">Exécution budgétaire</p>
            @php $tB = $kpi['budget_previsionnel'] > 0 ? round(($kpi['budget_realise'] / $kpi['budget_previsionnel']) * 100, 1) : 0 @endphp
            <div class="flex justify-between text-xs text-gray-500 mb-1">
                <span>{{ number_format($kpi['budget_realise'] / 1000000, 1) }}M réalisés</span>
                <span class="font-bold text-ceeac-green">{{ $tB }}%</span>
                <span>/ {{ number_format($kpi['budget_previsionnel'] / 1000000, 1) }}M prévus (FCFA)</span>
            </div>
            <div class="h-2.5 bg-gray-100 rounded-full overflow-hidden">
                <div class="h-full bg-ceeac-green rounded-full" style="width: {{ $tB }}%"></div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-5">
        <div class="card-ceeac flex flex-col items-center">
            <h2 class="text-sm font-bold text-ceeac-blue-dark mb-3 self-start">Budgets par statut</h2>
            <canvas id="chartBudgetStatut" height="200" aria-label="Graphique budgets par statut validation"></canvas>
        </div>
        <div class="card-ceeac lg:col-span-2">
            <h2 class="text-sm font-bold text-ceeac-blue-dark mb-4">Synthèse engagements (FCFA)</h2>
            <div class="space-y-3">
                <div>
                    <div class="flex justify-between text-xs text-gray-500 mb-1">
                        <span>Prévisionnel</span>
                        <span class="font-bold">{{ number_format($kpi['budget_previsionnel'], 0, ',', ' ') }}</span>
                    </div>
                    <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-ceeac-blue rounded-full" style="width: 100%"></div>
                    </div>
                </div>
                <div>
                    @php $tEngage = $kpi['budget_previsionnel'] > 0 ? round(($kpi['budget_engage'] / $kpi['budget_previsionnel']) * 100) : 0; @endphp
                    <div class="flex justify-between text-xs text-gray-500 mb-1">
                        <span>Engagé</span>
                        <span class="font-bold text-ceeac-yellow">{{ number_format($kpi['budget_engage'], 0, ',', ' ') }} ({{ $tEngage }}%)</span>
                    </div>
                    <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-ceeac-yellow rounded-full" style="width: {{ $tEngage }}%"></div>
                    </div>
                </div>
                <div>
                    @php $tReal = $kpi['budget_previsionnel'] > 0 ? round(($kpi['budget_realise'] / $kpi['budget_previsionnel']) * 100) : 0; @endphp
                    <div class="flex justify-between text-xs text-gray-500 mb-1">
                        <span>Réalisé</span>
                        <span class="font-bold text-ceeac-green">{{ number_format($kpi['budget_realise'], 0, ',', ' ') }} ({{ $tReal }}%)</span>
                    </div>
                    <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-full bg-ceeac-green rounded-full" style="width: {{ $tReal }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card-ceeac">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-bold text-ceeac-blue-dark">Budgets en attente de validation CFC</h2>
            <a href="{{ route('app.budgets.index', ['statut_validation' => 'en_attente']) }}"
               class="text-xs text-ceeac-blue">Tout voir →</a>
        </div>
        @if ($budgets_en_attente->isEmpty())
        <p class="text-sm text-ceeac-green font-semibold text-center py-4">✓ Aucun budget en attente</p>
        @else
        <div class="space-y-2">
            @foreach ($budgets_en_attente as $bgt)
            <div class="flex items-center gap-3 p-3 bg-ceeac-yellow-pale/30 border border-ceeac-yellow/20 rounded-xl">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-800 line-clamp-1">{{ $bgt->action->titre ?? '—' }}</p>
                    <p class="text-xs text-gray-500">{{ $bgt->action?->direction->code ?? '—' }} · {{ $bgt->exercice }}</p>
                </div>
                <div class="text-right flex-shrink-0">
                    <p class="text-sm font-bold text-gray-800">{{ number_format($bgt->montant_previsionnel, 0, ',', ' ') }}</p>
                    <p class="text-xs text-gray-400">FCFA</p>
                </div>
                @if ($bgt->action)
                <a href="{{ route('app.actions.show', $bgt->action) }}"
                   class="px-3 py-1.5 bg-ceeac-blue text-white rounded-lg text-xs font-semibold hover:bg-ceeac-blue-dark transition-colors flex-shrink-0">
                    Valider
                </a>
                @endif
            </div>
            @endforeach
        </div>
        @endif
    </div>

    {{-- ══════════════════════════════════════════════════════════
         VUE AUDITEUR
    ══════════════════════════════════════════════════════════ --}}
    @elseif ($role_type === 'auditeur')

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 mb-6">
        <div class="card-ceeac text-center">
            <p class="text-3xl font-black text-ceeac-blue">{{ number_format($kpi['logs_total']) }}</p>
            <p class="text-xs text-gray-500 mt-0.5">Entrées audit</p>
        </div>
        <div class="card-ceeac text-center">
            <p class="text-3xl font-black text-ceeac-green">{{ $kpi['logs_today'] }}</p>
            <p class="text-xs text-gray-500 mt-0.5">Aujourd'hui</p>
        </div>
        <div class="card-ceeac text-center">
            <p class="text-3xl font-black text-gray-600">{{ $kpi['logs_semaine'] }}</p>
            <p class="text-xs text-gray-500 mt-0.5">Cette semaine</p>
        </div>
        <div class="card-ceeac text-center">
            <p class="text-3xl font-black text-ceeac-blue">{{ $kpi['decisions'] }}</p>
            <p class="text-xs text-gray-500 mt-0.5">Décisions</p>
        </div>
        <div class="card-ceeac text-center">
            <p class="text-3xl font-black text-ceeac-blue">{{ $kpi['actions'] }}</p>
            <p class="text-xs text-gray-500 mt-0.5">Actions</p>
        </div>
    </div>

    <div class="card-ceeac">
        <h2 class="text-base font-bold text-ceeac-blue-dark mb-4">Journal d'audit récent</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="pb-2 text-left text-xs font-bold text-gray-400 uppercase">Date</th>
                        <th class="pb-2 text-left text-xs font-bold text-gray-400 uppercase">Utilisateur</th>
                        <th class="pb-2 text-left text-xs font-bold text-gray-400 uppercase">Action</th>
                        <th class="pb-2 text-left text-xs font-bold text-gray-400 uppercase hidden md:table-cell">Description</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach ($derniers_logs as $log)
                    <tr class="hover:bg-gray-50">
                        <td class="py-2 text-xs text-gray-500">{{ $log->created_at->format('d/m H:i') }}</td>
                        <td class="py-2 text-xs font-medium text-gray-700">{{ $log->user->name ?? '—' }}</td>
                        <td class="py-2">
                            <span class="px-2 py-0.5 bg-ceeac-blue-pale text-ceeac-blue rounded text-xs font-mono">{{ $log->action }}</span>
                        </td>
                        <td class="py-2 text-xs text-gray-500 hidden md:table-cell max-w-xs truncate">{{ $log->description }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════
         VUE DIRECTION
    ══════════════════════════════════════════════════════════ --}}
    @else

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <div class="card-ceeac text-center">
            <p class="text-3xl font-black text-ceeac-blue">{{ $kpi['mes_actions'] }}</p>
            <p class="text-xs text-gray-500 mt-0.5">Mes actions</p>
        </div>
        <div class="card-ceeac text-center">
            <p class="text-3xl font-black text-ceeac-yellow">{{ $kpi['mes_actions_cours'] }}</p>
            <p class="text-xs text-gray-500 mt-0.5">En cours</p>
        </div>
        <div class="card-ceeac text-center">
            <p class="text-3xl font-black text-ceeac-red {{ $kpi['mes_actions_retard'] > 0 ? 'animate-pulse' : '' }}">{{ $kpi['mes_actions_retard'] }}</p>
            <p class="text-xs text-gray-500 mt-0.5">En retard</p>
        </div>
        <div class="card-ceeac text-center">
            <p class="text-3xl font-black text-ceeac-green">{{ $kpi['mes_actions_term'] }}</p>
            <p class="text-xs text-gray-500 mt-0.5">Terminées</p>
        </div>
    </div>

    <div class="card-ceeac">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-bold text-ceeac-blue-dark">Mes actions actives</h2>
            <a href="{{ route('app.actions.index') }}" class="text-xs text-ceeac-blue">Tout voir →</a>
        </div>
        @if ($mes_actions->isEmpty())
        <p class="text-sm text-gray-400 text-center py-6">Aucune action active assignée à votre direction.</p>
        @else
        <div class="space-y-3">
            @foreach ($mes_actions as $act)
            @php
                $c = $act->statut_couleur;
                $badge = match($c) {
                    'green'  => 'bg-ceeac-green-pale text-ceeac-green',
                    'blue'   => 'bg-ceeac-blue-pale text-ceeac-blue',
                    'yellow' => 'bg-ceeac-yellow-pale text-yellow-700',
                    'red'    => 'bg-ceeac-red-pale text-ceeac-red',
                    default  => 'bg-gray-100 text-gray-600',
                };
            @endphp
            <div class="p-3 border border-gray-100 rounded-xl hover:border-ceeac-blue/30 transition-colors">
                <div class="flex items-start justify-between gap-2">
                    <div class="flex-1 min-w-0">
                        <a href="{{ route('app.actions.show', $act) }}"
                           class="text-sm font-semibold text-gray-800 hover:text-ceeac-blue line-clamp-1">
                            {{ $act->titre }}
                        </a>
                        <p class="text-xs text-gray-400">
                            Échéance : {{ $act->date_fin_prevue?->format('d/m/Y') }}
                            @if ($act->est_en_retard)
                            <span class="text-ceeac-red font-semibold">(+{{ $act->jours_retard }}j)</span>
                            @endif
                        </p>
                    </div>
                    <div class="flex flex-col items-end gap-1">
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $badge }}">{{ $act->statut_label }}</span>
                        <span class="text-xs font-bold {{ $act->taux_avancement >= 75 ? 'text-ceeac-green' : 'text-ceeac-blue' }}">
                            {{ $act->taux_avancement }}%
                        </span>
                    </div>
                </div>
                <div class="mt-2 h-1.5 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full rounded-full transition-all
                        {{ $act->taux_avancement >= 100 ? 'bg-ceeac-green' : ($act->taux_avancement >= 50 ? 'bg-ceeac-blue' : 'bg-ceeac-yellow') }}"
                         style="width: {{ $act->taux_avancement }}%"></div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
    @endif

</div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    @if ($role_type === 'executif')
    // Donut : décisions par statut
    (function() {
        var statuts = @json($par_statut ?? []);
        var labels = [], data = [], colors = [];
        var colorMap = {
            draft: '#9ca3af', soumis: '#60a5fa', valide_commissaire: '#3b82f6',
            consolide_cabinet: '#8b5cf6', valide_vp: '#a78bfa', valide_president: '#6366f1',
            publie: '#22c55e', rejete: '#ef4444', cloture: '#6b7280'
        };
        var labelMap = {
            draft: 'Brouillon', soumis: 'Soumis', valide_commissaire: 'Val. Commissaire',
            consolide_cabinet: 'Consolidé Cabinet', valide_vp: 'Val. VP', valide_president: 'Val. Président',
            publie: 'Publié', rejete: 'Rejeté', cloture: 'Clôturé'
        };
        Object.entries(statuts).forEach(function([key, val]) {
            labels.push(labelMap[key] || key);
            data.push(val);
            colors.push(colorMap[key] || '#93c5fd');
        });
        if (data.length) makeDonut('chartDecisionsStatut', labels, data, colors);
    })();
    @endif

    @if ($role_type === 'coordination')
    // Bar : charge par direction
    (function() {
        var dirs = @json($par_direction->map(fn($d) => ['code' => $d->code ?? $d->sigle ?? 'N/A', 'val' => $d->actions_actives]));
        var labels = dirs.map(d => d.code);
        var data   = dirs.map(d => d.val);
        makeBar('chartParDirection', labels, data, '#003F87');
    })();
    @endif

    @if ($role_type === 'cfc')
    // Donut : budgets par statut validation
    (function() {
        var raw = @json($par_statut_budget ?? []);
        var labelMap = { en_attente: 'En attente', valide_cfc: 'Validé', rejete: 'Rejeté' };
        var colorMap = { en_attente: '#F9A825', valide_cfc: '#2E7D32', rejete: '#C62828' };
        var labels = [], data = [], colors = [];
        Object.entries(raw).forEach(function([key, val]) {
            labels.push(labelMap[key] || key);
            data.push(val);
            colors.push(colorMap[key] || '#93c5fd');
        });
        if (data.length) makeDonut('chartBudgetStatut', labels, data, colors);
    })();
    @endif
});
</script>
@endpush
