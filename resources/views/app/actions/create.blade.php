@extends('layouts.app')

@section('title', 'Nouvelle action')

@section('content')
<div class="py-6">
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

    {{-- Fil d'Ariane --}}
    <nav class="flex items-center gap-2 text-sm text-gray-400 mb-4" aria-label="Fil d'Ariane">
        <a href="{{ route('app.decisions.show', $decision) }}" class="hover:text-ceeac-blue transition-colors">
            {{ $decision->numero_reference }}
        </a>
        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
        <span class="text-ceeac-blue-dark font-semibold">Nouvelle action</span>
    </nav>

    <div class="card-ceeac">
        <div class="flex items-start gap-4 mb-6 pb-5 border-b border-gray-100">
            <div class="h-12 w-12 rounded-xl bg-ceeac-blue-pale flex items-center justify-center flex-shrink-0" aria-hidden="true">
                <svg class="h-6 w-6 text-ceeac-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-black text-ceeac-blue-dark">Nouvelle action</h1>
                <p class="text-sm text-gray-500 mt-0.5">Décision : <span class="font-semibold text-ceeac-blue">{{ $decision->numero_reference }}</span></p>
                <p class="text-xs text-gray-400 line-clamp-1">{{ $decision->titre }}</p>
            </div>
        </div>

        <form action="{{ route('app.actions.store') }}" method="POST" class="space-y-5">
            @csrf
            <input type="hidden" name="decision_id" value="{{ $decision->id }}">

            {{-- Titre --}}
            <div>
                <label for="titre" class="block text-sm font-semibold text-gray-700 mb-1">
                    Intitulé de l'action <span class="text-ceeac-red" aria-hidden="true">*</span>
                </label>
                <input id="titre" type="text" name="titre" value="{{ old('titre') }}" required
                       placeholder="Ex: Élaboration du rapport de mise en œuvre…"
                       class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue focus:border-ceeac-blue outline-none transition-colors @error('titre') border-ceeac-red @enderror">
                @error('titre')
                <p class="text-xs text-ceeac-red mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Description --}}
            <div>
                <label for="description" class="block text-sm font-semibold text-gray-700 mb-1">Description</label>
                <textarea id="description" name="description" rows="3"
                          placeholder="Contexte, modalités, livrables attendus…"
                          class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none resize-none transition-colors">{{ old('description') }}</textarea>
            </div>

            {{-- Direction + Responsable --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="direction_id" class="block text-sm font-semibold text-gray-700 mb-1">
                        Direction responsable <span class="text-ceeac-red" aria-hidden="true">*</span>
                    </label>
                    <select id="direction_id" name="direction_id" required
                            class="w-full py-2.5 px-3 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none @error('direction_id') border-ceeac-red @enderror">
                        <option value="">— Sélectionner —</option>
                        @foreach ($directions as $dir)
                        <option value="{{ $dir->id }}" {{ old('direction_id') == $dir->id ? 'selected' : '' }}>
                            {{ $dir->code }} — {{ $dir->libelle }}
                        </option>
                        @endforeach
                    </select>
                    @error('direction_id')
                    <p class="text-xs text-ceeac-red mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="responsable_id" class="block text-sm font-semibold text-gray-700 mb-1">Responsable nominatif</label>
                    <select id="responsable_id" name="responsable_id"
                            class="w-full py-2.5 px-3 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                        <option value="">— Optionnel —</option>
                        @foreach ($responsables as $resp)
                        <option value="{{ $resp->id }}" {{ old('responsable_id') == $resp->id ? 'selected' : '' }}>
                            {{ $resp->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Dates --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="date_debut" class="block text-sm font-semibold text-gray-700 mb-1">
                        Date de début <span class="text-ceeac-red" aria-hidden="true">*</span>
                    </label>
                    <input id="date_debut" type="date" name="date_debut" value="{{ old('date_debut', now()->format('Y-m-d')) }}" required
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none @error('date_debut') border-ceeac-red @enderror">
                    @error('date_debut')
                    <p class="text-xs text-ceeac-red mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="date_fin_prevue" class="block text-sm font-semibold text-gray-700 mb-1">
                        Échéance prévisionnelle <span class="text-ceeac-red" aria-hidden="true">*</span>
                    </label>
                    <input id="date_fin_prevue" type="date" name="date_fin_prevue" value="{{ old('date_fin_prevue') }}" required
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none @error('date_fin_prevue') border-ceeac-red @enderror">
                    @error('date_fin_prevue')
                    <p class="text-xs text-ceeac-red mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Priorité + Budget --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="priorite" class="block text-sm font-semibold text-gray-700 mb-1">Priorité</label>
                    <select id="priorite" name="priorite"
                            class="w-full py-2.5 px-3 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                        <option value="normale" {{ old('priorite', 'normale') === 'normale' ? 'selected' : '' }}>Normale</option>
                        <option value="haute" {{ old('priorite') === 'haute' ? 'selected' : '' }}>Haute</option>
                        <option value="basse" {{ old('priorite') === 'basse' ? 'selected' : '' }}>Basse</option>
                    </select>
                </div>
                <div>
                    <label for="budget_previsionnel" class="block text-sm font-semibold text-gray-700 mb-1">Budget prévisionnel (FCFA)</label>
                    <input id="budget_previsionnel" type="number" name="budget_previsionnel"
                           value="{{ old('budget_previsionnel') }}" min="0" step="1000"
                           placeholder="0"
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                </div>
            </div>

            {{-- Observations --}}
            <div>
                <label for="observations" class="block text-sm font-semibold text-gray-700 mb-1">Observations</label>
                <textarea id="observations" name="observations" rows="2"
                          class="w-full px-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none resize-none">{{ old('observations') }}</textarea>
            </div>

            {{-- Actions --}}
            <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                <a href="{{ route('app.decisions.show', $decision) }}"
                   class="text-sm text-gray-500 hover:text-ceeac-blue transition-colors">
                    ← Retour à la décision
                </a>
                <button type="submit" class="btn-ceeac-primary" aria-label="Enregistrer l'action">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Enregistrer l'action
                </button>
            </div>
        </form>
    </div>

</div>
</div>
@endsection
