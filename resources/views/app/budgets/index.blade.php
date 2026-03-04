@extends('layouts.app')

@section('title', 'Contrôle budgétaire CFC')

@section('content')
<div class="py-6">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-black text-ceeac-blue-dark">Contrôle budgétaire</h1>
            <p class="text-gray-500 text-sm mt-0.5">Module M05 — Validation et suivi des lignes budgétaires (CFC)</p>
        </div>
    </div>

    {{-- KPI --}}
    <div class="grid grid-cols-2 lg:grid-cols-6 gap-4 mb-6">
        <div class="card-ceeac text-center col-span-1">
            <p class="text-2xl font-black text-ceeac-yellow">{{ $kpi['en_attente'] }}</p>
            <p class="text-xs text-gray-500 mt-0.5">En attente CFC</p>
        </div>
        <div class="card-ceeac text-center col-span-1">
            <p class="text-2xl font-black text-ceeac-green">{{ $kpi['valide_cfc'] }}</p>
            <p class="text-xs text-gray-500 mt-0.5">Validés CFC</p>
        </div>
        <div class="card-ceeac text-center col-span-1">
            <p class="text-2xl font-black text-ceeac-red">{{ $kpi['rejete'] }}</p>
            <p class="text-xs text-gray-500 mt-0.5">Rejetés</p>
        </div>
        <div class="card-ceeac col-span-1 sm:col-span-3 lg:col-span-3">
            <p class="text-xs text-gray-400 mb-2">Exécution budgétaire globale</p>
            @php $tauxGlobal = $kpi['total_previsionnel'] > 0 ? round(($kpi['total_realise'] / $kpi['total_previsionnel']) * 100, 1) : 0 @endphp
            <div class="flex items-center gap-2 mb-1">
                <span class="text-sm font-semibold text-ceeac-blue">{{ number_format($kpi['total_realise'] / 1000000, 1, ',', ' ') }}M</span>
                <span class="text-xs text-gray-400">/ {{ number_format($kpi['total_previsionnel'] / 1000000, 1, ',', ' ') }}M FCFA</span>
                <span class="ml-auto text-sm font-bold text-ceeac-green">{{ $tauxGlobal }}%</span>
            </div>
            <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                <div class="h-full bg-ceeac-green rounded-full transition-all" style="width: {{ $tauxGlobal }}%"></div>
            </div>
        </div>
    </div>

    {{-- Filtres --}}
    <div class="card-ceeac mb-6">
        <form method="GET" action="{{ route('app.budgets.index') }}" class="flex flex-wrap gap-3">
            <select name="statut_validation"
                    class="py-2 px-3 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none bg-gray-50">
                <option value="">Tous les statuts</option>
                @foreach ($statuts as $val => $label)
                <option value="{{ $val }}" {{ request('statut_validation') === $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit"
                    class="px-4 py-2 bg-ceeac-blue text-white rounded-lg text-sm font-semibold hover:bg-ceeac-blue-dark transition-colors">
                Filtrer
            </button>
            <a href="{{ route('app.budgets.index') }}"
               class="px-4 py-2 border border-gray-200 text-gray-500 rounded-lg text-sm hover:text-ceeac-blue hover:border-ceeac-blue transition-colors">
                Tout
            </a>
        </form>
    </div>

    {{-- Tableau --}}
    <div class="card-ceeac overflow-hidden p-0">
        @if ($budgets->isEmpty())
        <div class="text-center py-16">
            <p class="text-gray-400">Aucune ligne budgétaire trouvée.</p>
        </div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-ceeac-silver border-b border-gray-100">
                        <th scope="col" class="px-4 py-3 text-left text-xs font-bold text-ceeac-blue-dark uppercase tracking-wide">Action / Décision</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-bold text-ceeac-blue-dark uppercase tracking-wide hidden md:table-cell">Direction</th>
                        <th scope="col" class="px-4 py-3 text-right text-xs font-bold text-ceeac-blue-dark uppercase tracking-wide">Prévisionnel</th>
                        <th scope="col" class="px-4 py-3 text-right text-xs font-bold text-ceeac-blue-dark uppercase tracking-wide hidden lg:table-cell">Réalisé</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-bold text-ceeac-blue-dark uppercase tracking-wide">Statut CFC</th>
                        <th scope="col" class="px-4 py-3 text-right text-xs font-bold text-ceeac-blue-dark uppercase tracking-wide hidden lg:table-cell">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach ($budgets as $bgt)
                    @php
                        $bc = $bgt->statut_couleur;
                        $bbadge = match($bc) {
                            'green'  => 'bg-ceeac-green-pale text-ceeac-green',
                            'yellow' => 'bg-ceeac-yellow-pale text-yellow-700',
                            'red'    => 'bg-ceeac-red-pale text-ceeac-red',
                            default  => 'bg-gray-100 text-gray-600',
                        };
                    @endphp
                    <tr class="hover:bg-gray-50 transition-colors group">
                        <td class="px-4 py-3">
                            <div>
                                <a href="{{ route('app.actions.show', $bgt->action) }}"
                                   class="font-semibold text-gray-800 hover:text-ceeac-blue text-sm line-clamp-1">
                                    {{ $bgt->action->titre ?? '—' }}
                                </a>
                                @if ($bgt->action?->decision)
                                <a href="{{ route('app.decisions.show', $bgt->action->decision) }}"
                                   class="text-xs font-mono text-ceeac-blue hover:text-ceeac-blue-dark">
                                    {{ $bgt->action->decision->numero_reference }}
                                </a>
                                @endif
                                <p class="text-xs text-gray-400">{{ $bgt->exercice }}{{ $bgt->ligne_budgetaire ? ' · ' . $bgt->ligne_budgetaire : '' }}</p>
                            </div>
                        </td>
                        <td class="px-4 py-3 hidden md:table-cell text-xs text-gray-600">
                            {{ $bgt->action?->direction->code ?? '—' }}
                        </td>
                        <td class="px-4 py-3 text-right">
                            <span class="font-semibold text-sm text-gray-800">
                                {{ number_format($bgt->montant_previsionnel, 0, ',', ' ') }}
                            </span>
                            <span class="text-xs text-gray-400 block">FCFA</span>
                        </td>
                        <td class="px-4 py-3 text-right hidden lg:table-cell">
                            <span class="font-semibold text-sm text-ceeac-green">
                                {{ number_format($bgt->montant_realise, 0, ',', ' ') }}
                            </span>
                            <span class="text-xs text-gray-400 block">{{ $bgt->taux_execution }}%</span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $bbadge }}">
                                {{ $bgt->statut_label }}
                            </span>
                            @if ($bgt->valide_par && $bgt->date_validation)
                            <p class="text-xs text-gray-400 mt-0.5">{{ $bgt->validePar->name ?? '' }} · {{ $bgt->date_validation?->format('d/m/Y') }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right hidden lg:table-cell">
                            @if ($bgt->statut_validation === 'en_attente')
                            @can('validerCfc', \App\Models\Budget::class)
                            <div class="flex justify-end gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity">
                                <form action="{{ route('app.budgets.valider', $bgt) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                            class="px-2.5 py-1 bg-ceeac-green text-white rounded text-xs font-semibold hover:bg-green-700 transition-colors">
                                        ✓ Valider
                                    </button>
                                </form>
                                <a href="{{ route('app.actions.show', $bgt->action) }}"
                                   class="px-2.5 py-1 bg-ceeac-blue-pale text-ceeac-blue rounded text-xs font-semibold hover:bg-ceeac-blue hover:text-white transition-colors">
                                    Voir
                                </a>
                            </div>
                            @endcan
                            @else
                            <a href="{{ route('app.actions.show', $bgt->action) }}"
                               class="px-2.5 py-1 text-xs text-ceeac-blue hover:text-ceeac-blue-dark opacity-0 group-hover:opacity-100 transition-opacity">
                                Voir →
                            </a>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($budgets->hasPages())
        <div class="px-4 py-3 border-t border-gray-100">
            {{ $budgets->links() }}
        </div>
        @endif
        @endif
    </div>

</div>
</div>
@endsection
