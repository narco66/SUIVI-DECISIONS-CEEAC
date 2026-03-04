@extends('layouts.app')

@section('title', 'Modifier l\'action')

@section('content')
<div class="py-6">
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

    <nav class="flex items-center gap-2 text-sm text-gray-400 mb-4" aria-label="Fil d'Ariane">
        <a href="{{ route('app.decisions.show', $action->decision) }}" class="hover:text-ceeac-blue">
            {{ $action->decision->numero_reference ?? '—' }}
        </a>
        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
        <a href="{{ route('app.actions.show', $action) }}" class="hover:text-ceeac-blue truncate max-w-xs">{{ $action->titre }}</a>
        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
        <span class="text-ceeac-blue-dark font-semibold">Modifier</span>
    </nav>

    <div class="card-ceeac">
        <h1 class="text-xl font-black text-ceeac-blue-dark mb-5 pb-4 border-b border-gray-100">Modifier l'action</h1>

        <form action="{{ route('app.actions.update', $action) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="titre" class="block text-sm font-semibold text-gray-700 mb-1">
                    Intitulé <span class="text-ceeac-red" aria-hidden="true">*</span>
                </label>
                <input id="titre" type="text" name="titre" value="{{ old('titre', $action->titre) }}" required
                       class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none @error('titre') border-ceeac-red @enderror">
                @error('titre') <p class="text-xs text-ceeac-red mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-gray-700 mb-1">Description</label>
                <textarea id="description" name="description" rows="3"
                          class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none resize-none">{{ old('description', $action->description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="direction_id" class="block text-sm font-semibold text-gray-700 mb-1">Direction <span class="text-ceeac-red" aria-hidden="true">*</span></label>
                    <select id="direction_id" name="direction_id" required
                            class="w-full py-2.5 px-3 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                        @foreach ($directions as $dir)
                        <option value="{{ $dir->id }}" {{ old('direction_id', $action->direction_id) == $dir->id ? 'selected' : '' }}>
                            {{ $dir->code }} — {{ $dir->libelle }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="responsable_id" class="block text-sm font-semibold text-gray-700 mb-1">Responsable</label>
                    <select id="responsable_id" name="responsable_id"
                            class="w-full py-2.5 px-3 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                        <option value="">— Aucun —</option>
                        @foreach ($responsables as $resp)
                        <option value="{{ $resp->id }}" {{ old('responsable_id', $action->responsable_id) == $resp->id ? 'selected' : '' }}>
                            {{ $resp->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="date_debut" class="block text-sm font-semibold text-gray-700 mb-1">Date début <span class="text-ceeac-red" aria-hidden="true">*</span></label>
                    <input id="date_debut" type="date" name="date_debut"
                           value="{{ old('date_debut', $action->date_debut?->format('Y-m-d')) }}" required
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                </div>
                <div>
                    <label for="date_fin_prevue" class="block text-sm font-semibold text-gray-700 mb-1">Échéance <span class="text-ceeac-red" aria-hidden="true">*</span></label>
                    <input id="date_fin_prevue" type="date" name="date_fin_prevue"
                           value="{{ old('date_fin_prevue', $action->date_fin_prevue?->format('Y-m-d')) }}" required
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                </div>
            </div>

            {{-- Avancement --}}
            <div class="bg-ceeac-blue-pale/30 rounded-xl p-4 space-y-4 border border-ceeac-blue/10">
                <h3 class="text-sm font-bold text-ceeac-blue-dark">Mise à jour de l'avancement</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="statut" class="block text-sm font-semibold text-gray-700 mb-1">Statut</label>
                        <select id="statut" name="statut"
                                class="w-full py-2.5 px-3 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none bg-white">
                            @foreach ($statuts as $val => $label)
                            <option value="{{ $val }}" {{ old('statut', $action->statut) === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="taux_avancement" class="block text-sm font-semibold text-gray-700 mb-1">
                            Taux d'avancement : <span x-text="taux + '%'" class="text-ceeac-blue font-bold"></span>
                        </label>
                        <div x-data="{ taux: {{ old('taux_avancement', $action->taux_avancement) }} }">
                            <input type="range" name="taux_avancement" id="taux_avancement"
                                   min="0" max="100" step="5"
                                   x-model="taux"
                                   value="{{ old('taux_avancement', $action->taux_avancement) }}"
                                   class="w-full accent-ceeac-blue">
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="priorite" class="block text-sm font-semibold text-gray-700 mb-1">Priorité</label>
                    <select id="priorite" name="priorite"
                            class="w-full py-2.5 px-3 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                        <option value="normale" {{ old('priorite', $action->priorite) === 'normale' ? 'selected' : '' }}>Normale</option>
                        <option value="haute" {{ old('priorite', $action->priorite) === 'haute' ? 'selected' : '' }}>Haute</option>
                        <option value="basse" {{ old('priorite', $action->priorite) === 'basse' ? 'selected' : '' }}>Basse</option>
                    </select>
                </div>
                <div>
                    <label for="budget_previsionnel" class="block text-sm font-semibold text-gray-700 mb-1">Budget (FCFA)</label>
                    <input id="budget_previsionnel" type="number" name="budget_previsionnel"
                           value="{{ old('budget_previsionnel', $action->budget_previsionnel) }}" min="0" step="1000"
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                </div>
            </div>

            <div>
                <label for="observations" class="block text-sm font-semibold text-gray-700 mb-1">Observations</label>
                <textarea id="observations" name="observations" rows="2"
                          class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none resize-none">{{ old('observations', $action->observations) }}</textarea>
            </div>

            <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                <a href="{{ route('app.actions.show', $action) }}"
                   class="text-sm text-gray-500 hover:text-ceeac-blue transition-colors">← Annuler</a>
                <button type="submit" class="btn-ceeac-primary">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection
