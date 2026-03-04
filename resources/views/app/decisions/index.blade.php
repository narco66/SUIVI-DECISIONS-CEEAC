@extends('layouts.app')

@section('title', 'Décisions')

@section('content')
<div class="py-6">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    {{-- En-tête de page --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-black text-ceeac-blue-dark">Référentiel des décisions</h1>
            <p class="text-gray-500 text-sm mt-0.5">Suivi des décisions des instances de la CEEAC</p>
        </div>
        @can('create', \App\Models\Decision::class)
        <a href="{{ route('app.decisions.create') }}"
           class="btn-ceeac-primary"
           aria-label="Créer une nouvelle décision">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nouvelle décision
        </a>
        @endcan
    </div>

    {{-- Panneau de filtres --}}
    <div class="card-ceeac mb-6">
        <form method="GET" action="{{ route('app.decisions.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3" aria-label="Filtres de recherche">
            {{-- Recherche textuelle --}}
            <div class="lg:col-span-2">
                <label for="recherche" class="sr-only">Rechercher</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none" aria-hidden="true">
                        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input id="recherche" type="search" name="recherche" value="{{ request('recherche') }}"
                           placeholder="Rechercher par titre, référence, objet…"
                           class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue focus:border-ceeac-blue outline-none transition-colors bg-gray-50 focus:bg-white">
                </div>
            </div>

            {{-- Filtre statut --}}
            <div>
                <label for="statut" class="sr-only">Statut</label>
                <select id="statut" name="statut"
                        class="w-full py-2 px-3 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none bg-gray-50 focus:bg-white">
                    <option value="">Tous les statuts</option>
                    @foreach ($statuts as $val => $label)
                    <option value="{{ $val }}" {{ request('statut') === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Filtre instance --}}
            <div>
                <label for="instance" class="sr-only">Instance</label>
                <select id="instance" name="instance"
                        class="w-full py-2 px-3 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none bg-gray-50 focus:bg-white">
                    <option value="">Toutes les instances</option>
                    @foreach ($instances as $inst)
                    <option value="{{ $inst->id }}" {{ request('instance') == $inst->id ? 'selected' : '' }}>{{ $inst->libelle }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Boutons --}}
            <div class="flex gap-2">
                <button type="submit"
                        class="flex-1 bg-ceeac-blue text-white rounded-lg text-sm font-semibold py-2 hover:bg-ceeac-blue-dark transition-colors">
                    Filtrer
                </button>
                <a href="{{ route('app.decisions.index') }}"
                   class="flex items-center justify-center px-3 text-gray-500 hover:text-ceeac-blue border border-gray-200 rounded-lg hover:border-ceeac-blue transition-colors"
                   aria-label="Réinitialiser les filtres">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                </a>
            </div>
        </form>
    </div>

    {{-- Tableau des décisions --}}
    <div class="card-ceeac overflow-hidden p-0">
        @if ($decisions->isEmpty())
        <div class="text-center py-16 px-4">
            <div class="h-14 w-14 rounded-2xl bg-ceeac-blue-pale flex items-center justify-center mx-auto mb-4" aria-hidden="true">
                <svg class="h-7 w-7 text-ceeac-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <h3 class="font-bold text-ceeac-blue-dark text-lg mb-1">Aucune décision trouvée</h3>
            <p class="text-gray-400 text-sm">Ajustez vos filtres ou créez une nouvelle décision.</p>
        </div>
        @else
        <div class="overflow-x-auto" role="region" aria-label="Liste des décisions">
            <table class="w-full text-sm" aria-label="Tableau des décisions">
                <thead>
                    <tr class="bg-ceeac-silver border-b border-gray-100">
                        <th scope="col" class="px-4 py-3 text-left text-xs font-bold text-ceeac-blue-dark uppercase tracking-wide">Référence</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-bold text-ceeac-blue-dark uppercase tracking-wide">Titre</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-bold text-ceeac-blue-dark uppercase tracking-wide hidden md:table-cell">Instance</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-bold text-ceeac-blue-dark uppercase tracking-wide hidden lg:table-cell">Adoption</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-bold text-ceeac-blue-dark uppercase tracking-wide">Statut</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-bold text-ceeac-blue-dark uppercase tracking-wide hidden lg:table-cell">Priorité</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-bold text-ceeac-blue-dark uppercase tracking-wide hidden xl:table-cell">Avancement</th>
                        <th scope="col" class="px-4 py-3 text-right text-xs font-bold text-ceeac-blue-dark uppercase tracking-wide">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach ($decisions as $decision)
                    <tr class="hover:bg-ceeac-blue-pale/30 transition-colors group">
                        {{-- Référence --}}
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                @if ($decision->est_en_retard)
                                <span class="h-2 w-2 rounded-full bg-ceeac-red flex-shrink-0 animate-pulse" aria-label="En retard" title="En retard"></span>
                                @endif
                                <a href="{{ route('app.decisions.show', $decision) }}"
                                   class="font-mono font-semibold text-ceeac-blue hover:text-ceeac-blue-dark text-xs">
                                    {{ $decision->numero_reference }}
                                </a>
                            </div>
                        </td>

                        {{-- Titre --}}
                        <td class="px-4 py-3">
                            <a href="{{ route('app.decisions.show', $decision) }}"
                               class="font-medium text-gray-800 hover:text-ceeac-blue line-clamp-2 max-w-xs block">
                                {{ $decision->titre }}
                            </a>
                            @if ($decision->thematiques->isNotEmpty())
                            <div class="flex flex-wrap gap-1 mt-1">
                                @foreach ($decision->thematiques->take(2) as $th)
                                <span class="text-xs px-1.5 py-0.5 rounded" style="background-color: {{ $th->couleur }}20; color: {{ $th->couleur }};">
                                    {{ $th->libelle }}
                                </span>
                                @endforeach
                            </div>
                            @endif
                        </td>

                        {{-- Instance --}}
                        <td class="px-4 py-3 hidden md:table-cell">
                            <span class="badge-blue text-xs">{{ $decision->instance->code ?? '—' }}</span>
                        </td>

                        {{-- Date adoption --}}
                        <td class="px-4 py-3 text-gray-500 text-xs hidden lg:table-cell">
                            {{ $decision->date_adoption?->format('d/m/Y') ?? '—' }}
                        </td>

                        {{-- Statut --}}
                        <td class="px-4 py-3">
                            @php
                                $couleur = $decision->statut_couleur;
                                $classBg = match($couleur) {
                                    'green'  => 'bg-ceeac-green-pale text-ceeac-green',
                                    'blue'   => 'bg-ceeac-blue-pale text-ceeac-blue',
                                    'yellow' => 'bg-ceeac-yellow-pale text-yellow-700',
                                    'red'    => 'bg-ceeac-red-pale text-ceeac-red',
                                    default  => 'bg-gray-100 text-gray-600',
                                };
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $classBg }}">
                                {{ $decision->statut_label }}
                            </span>
                        </td>

                        {{-- Priorité --}}
                        <td class="px-4 py-3 hidden lg:table-cell">
                            @if ($decision->priorite === 'urgente')
                            <span class="badge-yellow text-xs">Urgente</span>
                            @elseif ($decision->priorite === 'haute')
                            <span class="badge-blue text-xs">Haute</span>
                            @else
                            <span class="text-gray-400 text-xs">{{ $decision->priorite_label }}</span>
                            @endif
                        </td>

                        {{-- Avancement --}}
                        <td class="px-4 py-3 hidden xl:table-cell">
                            <div class="flex items-center gap-2 min-w-[80px]">
                                <div class="flex-1 h-1.5 bg-gray-100 rounded-full overflow-hidden" role="progressbar"
                                     aria-valuenow="{{ $decision->taux_execution }}" aria-valuemin="0" aria-valuemax="100"
                                     aria-label="{{ $decision->taux_execution }}% d'avancement">
                                    <div class="h-full rounded-full transition-all
                                        {{ $decision->taux_execution >= 100 ? 'bg-ceeac-green' : ($decision->taux_execution >= 50 ? 'bg-ceeac-blue' : 'bg-ceeac-yellow') }}"
                                         style="width: {{ $decision->taux_execution }}%"></div>
                                </div>
                                <span class="text-xs text-gray-500 font-medium w-8 text-right">{{ $decision->taux_execution }}%</span>
                            </div>
                        </td>

                        {{-- Actions --}}
                        <td class="px-4 py-3 text-right">
                            <div class="flex items-center justify-end gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity">
                                <a href="{{ route('app.decisions.show', $decision) }}"
                                   class="p-1.5 rounded-lg text-ceeac-blue hover:bg-ceeac-blue-pale transition-colors"
                                   aria-label="Voir la décision {{ $decision->numero_reference }}">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </a>
                                @can('update', $decision)
                                <a href="{{ route('app.decisions.edit', $decision) }}"
                                   class="p-1.5 rounded-lg text-ceeac-yellow hover:bg-ceeac-yellow-pale transition-colors"
                                   aria-label="Modifier la décision {{ $decision->numero_reference }}">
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

        {{-- Pagination --}}
        @if ($decisions->hasPages())
        <div class="px-4 py-3 border-t border-gray-100">
            {{ $decisions->links() }}
        </div>
        @endif
        @endif
    </div>

    {{-- Légende statuts --}}
    <div class="mt-4 flex flex-wrap gap-3 text-xs text-gray-500">
        <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-ceeac-red animate-pulse"></span> En retard</span>
        <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-ceeac-green"></span> Publié / Clôturé</span>
        <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-ceeac-blue"></span> En cours de validation</span>
        <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-gray-300"></span> Brouillon / Rejeté</span>
    </div>

</div>
</div>
@endsection
