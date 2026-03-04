@extends('layouts.app')

@section('title', 'Plans d\'action')

@section('content')
<div class="py-6">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    {{-- En-tête --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-black text-ceeac-blue-dark">Plans d'action</h1>
            <p class="text-gray-500 text-sm mt-0.5">Suivi des actions issues des décisions communautaires</p>
        </div>
    </div>

    {{-- Filtres --}}
    <div class="card-ceeac mb-6">
        <form method="GET" action="{{ route('app.actions.index') }}"
              class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div class="lg:col-span-2">
                <label for="recherche" class="sr-only">Rechercher</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none" aria-hidden="true">
                        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input id="recherche" type="search" name="recherche" value="{{ request('recherche') }}"
                           placeholder="Rechercher une action…"
                           class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none bg-gray-50 focus:bg-white">
                </div>
            </div>
            <div>
                <label for="statut" class="sr-only">Statut</label>
                <select id="statut" name="statut"
                        class="w-full py-2 px-3 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none bg-gray-50">
                    <option value="">Tous les statuts</option>
                    @foreach ($statuts as $val => $label)
                    <option value="{{ $val }}" {{ request('statut') === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="direction" class="sr-only">Direction</label>
                <select id="direction" name="direction"
                        class="w-full py-2 px-3 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none bg-gray-50">
                    <option value="">Toutes les directions</option>
                    @foreach ($directions as $dir)
                    <option value="{{ $dir->id }}" {{ request('direction') == $dir->id ? 'selected' : '' }}>{{ $dir->code }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit"
                        class="flex-1 bg-ceeac-blue text-white rounded-lg text-sm font-semibold py-2 hover:bg-ceeac-blue-dark transition-colors">
                    Filtrer
                </button>
                <a href="{{ route('app.actions.index') }}"
                   class="flex items-center justify-center px-3 text-gray-500 border border-gray-200 rounded-lg hover:text-ceeac-blue hover:border-ceeac-blue transition-colors"
                   aria-label="Réinitialiser">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                </a>
            </div>
        </form>
    </div>

    {{-- Tableau --}}
    <div class="card-ceeac overflow-hidden p-0">
        @if ($actions->isEmpty())
        <div class="text-center py-16 px-4">
            <div class="h-14 w-14 rounded-2xl bg-ceeac-blue-pale flex items-center justify-center mx-auto mb-4" aria-hidden="true">
                <svg class="h-7 w-7 text-ceeac-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                </svg>
            </div>
            <h3 class="font-bold text-ceeac-blue-dark text-lg mb-1">Aucune action trouvée</h3>
            <p class="text-gray-400 text-sm">Les actions sont créées depuis les fiches de décision.</p>
        </div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm" aria-label="Liste des actions">
                <thead>
                    <tr class="bg-ceeac-silver border-b border-gray-100">
                        <th scope="col" class="px-4 py-3 text-left text-xs font-bold text-ceeac-blue-dark uppercase tracking-wide">Action</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-bold text-ceeac-blue-dark uppercase tracking-wide hidden md:table-cell">Décision</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-bold text-ceeac-blue-dark uppercase tracking-wide hidden lg:table-cell">Direction</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-bold text-ceeac-blue-dark uppercase tracking-wide">Statut</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-bold text-ceeac-blue-dark uppercase tracking-wide hidden lg:table-cell">Échéance</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-bold text-ceeac-blue-dark uppercase tracking-wide">Avancement</th>
                        <th scope="col" class="px-4 py-3 text-right text-xs font-bold text-ceeac-blue-dark uppercase tracking-wide">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach ($actions as $action)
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
                    <tr class="hover:bg-ceeac-blue-pale/30 transition-colors group">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                @if ($action->est_critique)
                                <span class="h-2 w-2 rounded-full bg-ceeac-red flex-shrink-0 animate-pulse" title="Retard critique > 30j"></span>
                                @elseif ($action->est_en_retard)
                                <span class="h-2 w-2 rounded-full bg-ceeac-yellow flex-shrink-0" title="En retard"></span>
                                @endif
                                <div>
                                    <a href="{{ route('app.actions.show', $action) }}"
                                       class="font-semibold text-gray-800 hover:text-ceeac-blue line-clamp-1">
                                        {{ $action->titre }}
                                    </a>
                                    @if ($action->priorite === 'haute')
                                    <span class="text-xs text-ceeac-red font-medium">↑ Haute priorité</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 hidden md:table-cell">
                            @if ($action->decision)
                            <a href="{{ route('app.decisions.show', $action->decision) }}"
                               class="text-xs font-mono text-ceeac-blue hover:text-ceeac-blue-dark">
                                {{ $action->decision->numero_reference }}
                            </a>
                            @else
                            <span class="text-gray-400 text-xs">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 hidden lg:table-cell text-xs text-gray-600">
                            {{ $action->direction->code ?? '—' }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $classBadge }}">
                                {{ $action->statut_label }}
                            </span>
                        </td>
                        <td class="px-4 py-3 hidden lg:table-cell">
                            <span class="text-xs {{ $action->est_en_retard ? 'text-ceeac-red font-semibold' : 'text-gray-500' }}">
                                {{ $action->date_fin_prevue?->format('d/m/Y') ?? '—' }}
                                @if ($action->est_en_retard)
                                <span class="block text-ceeac-red text-xs">+{{ $action->jours_retard }}j</span>
                                @endif
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2 min-w-[80px]">
                                <div class="flex-1 h-1.5 bg-gray-100 rounded-full overflow-hidden"
                                     role="progressbar" aria-valuenow="{{ $action->taux_avancement }}"
                                     aria-valuemin="0" aria-valuemax="100">
                                    <div class="h-full rounded-full transition-all
                                        {{ $action->taux_avancement >= 100 ? 'bg-ceeac-green' : ($action->taux_avancement >= 50 ? 'bg-ceeac-blue' : 'bg-ceeac-yellow') }}"
                                         style="width: {{ $action->taux_avancement }}%"></div>
                                </div>
                                <span class="text-xs text-gray-500 font-medium w-8 text-right">{{ $action->taux_avancement }}%</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex items-center justify-end gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity">
                                <a href="{{ route('app.actions.show', $action) }}"
                                   class="p-1.5 rounded-lg text-ceeac-blue hover:bg-ceeac-blue-pale transition-colors"
                                   aria-label="Voir l'action">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </a>
                                @can('update', $action)
                                <a href="{{ route('app.actions.edit', $action) }}"
                                   class="p-1.5 rounded-lg text-ceeac-yellow hover:bg-ceeac-yellow-pale transition-colors"
                                   aria-label="Modifier l'action">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($actions->hasPages())
        <div class="px-4 py-3 border-t border-gray-100">
            {{ $actions->links() }}
        </div>
        @endif
        @endif
    </div>

</div>
</div>
@endsection
