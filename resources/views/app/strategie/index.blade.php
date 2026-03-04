@extends('layouts.app')

@section('title', 'Suivi Stratégique')

@section('content')
<div class="py-6">
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{ showCreate: false }">

    {{-- Flash messages --}}
    @if (session('success'))
    <div class="mb-4 bg-green-50 border border-green-300 rounded-xl px-4 py-3 text-sm text-green-800" role="alert">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
    <div class="mb-4 bg-red-50 border border-red-300 rounded-xl px-4 py-3 text-sm text-red-800" role="alert">
        <ul class="list-disc list-inside">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    {{-- En-tête --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-black text-ceeac-blue-dark">Suivi Stratégique</h1>
            <p class="text-sm text-gray-500 mt-0.5">Cadres de résultats RBM — Chaîne Impact → Effet → Produit</p>
        </div>
        @role('admin|secretaire_general')
        <button @click="showCreate = !showCreate"
                class="btn-ceeac-primary text-sm" aria-expanded="false">
            + Nouveau cadre
        </button>
        @endrole
    </div>

    {{-- Formulaire création cadre (admin) --}}
    @role('admin|secretaire_general')
    <div x-show="showCreate" x-cloak class="card-ceeac mb-6 border-2 border-ceeac-blue/20">
        <h3 class="text-base font-bold text-ceeac-blue-dark mb-4">Nouveau cadre stratégique</h3>
        <form action="{{ route('app.admin.cadres-strategiques.store') }}" method="POST"
              class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Code <span class="text-red-500">*</span></label>
                <input type="text" name="code" required maxlength="30" placeholder="Ex: PS-CEEAC-2030"
                       value="{{ old('code') }}"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Libellé <span class="text-red-500">*</span></label>
                <input type="text" name="libelle" required maxlength="255" placeholder="Nom complet du plan"
                       value="{{ old('libelle') }}"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Année début <span class="text-red-500">*</span></label>
                <input type="number" name="annee_debut" required min="2000" max="2100"
                       value="{{ old('annee_debut', date('Y')) }}"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Année fin <span class="text-red-500">*</span></label>
                <input type="number" name="annee_fin" required min="2000" max="2100"
                       value="{{ old('annee_fin', date('Y') + 5) }}"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Description</label>
                <textarea name="description" rows="2" maxlength="2000"
                          class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none"
                          placeholder="Contexte et objectifs du cadre...">{{ old('description') }}</textarea>
            </div>
            <div class="sm:col-span-2 flex gap-3">
                <button type="submit" class="btn-ceeac-primary text-sm">Créer le cadre</button>
                <button type="button" @click="showCreate = false" class="text-sm text-gray-500 hover:text-gray-700">Annuler</button>
            </div>
        </form>
    </div>
    @endrole

    {{-- Grille des cadres --}}
    @forelse ($cadres as $cadre)
    <div class="card-ceeac mb-4 hover:shadow-md transition-shadow">
        <div class="flex items-start justify-between gap-4">
            <div class="flex-1">
                <div class="flex items-center gap-2 mb-1">
                    <span class="bg-ceeac-blue/10 text-ceeac-blue text-xs font-mono font-bold px-2 py-0.5 rounded">{{ $cadre->code }}</span>
                    <span class="text-xs text-gray-400">{{ $cadre->periode }}</span>
                    @unless($cadre->actif)
                    <span class="bg-gray-100 text-gray-500 text-xs px-2 py-0.5 rounded">Inactif</span>
                    @endunless
                </div>
                <h3 class="text-base font-bold text-gray-800">{{ $cadre->libelle }}</h3>
                @if ($cadre->description)
                <p class="text-sm text-gray-500 mt-1 line-clamp-2">{{ $cadre->description }}</p>
                @endif
                <div class="mt-2 flex items-center gap-4 text-xs text-gray-500">
                    <span>{{ $cadre->objectifs_count }} objectif(s)</span>
                </div>
            </div>
            <a href="{{ route('app.strategie.show', $cadre) }}"
               class="shrink-0 bg-ceeac-blue text-white text-xs font-semibold px-3 py-1.5 rounded-lg hover:bg-ceeac-blue/90 transition-colors"
               aria-label="Voir le cadre {{ $cadre->libelle }}">
                Voir →
            </a>
        </div>
    </div>
    @empty
    <div class="card-ceeac text-center py-12 text-gray-400">
        <p class="text-lg font-semibold">Aucun cadre stratégique</p>
        <p class="text-sm mt-1">Créez votre premier cadre de résultats RBM.</p>
    </div>
    @endforelse

</div>
</div>
@endsection
