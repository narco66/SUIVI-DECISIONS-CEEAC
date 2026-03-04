@extends('layouts.app')

@section('title', $indicateur->code . ' — ' . $indicateur->libelle)

@section('content')
<div class="py-6">
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8"
     x-data="{ showCible: false, showMesure: false }">

    {{-- Fil d'Ariane --}}
    <nav class="flex items-center gap-2 text-sm text-gray-400 mb-4 flex-wrap" aria-label="Fil d'Ariane">
        <a href="{{ route('app.strategie.index') }}" class="hover:text-ceeac-blue">Stratégie</a>
        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <a href="{{ route('app.strategie.show', $indicateur->objectif->cadre) }}" class="hover:text-ceeac-blue">
            {{ $indicateur->objectif->cadre->code }}
        </a>
        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-600">{{ $indicateur->objectif->code }}</span>
        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-ceeac-blue-dark font-semibold">{{ $indicateur->code }}</span>
    </nav>

    {{-- Flash messages --}}
    @if (session('success'))
    <div class="mb-4 bg-green-50 border border-green-300 rounded-xl px-4 py-3 text-sm text-green-800" role="alert">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
    <div class="mb-4 bg-red-50 border border-red-300 rounded-xl px-4 py-3 text-sm text-red-800" role="alert">
        <ul class="list-disc list-inside">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    {{-- En-tête indicateur --}}
    <div class="card-ceeac mb-5">
        <div class="flex items-start justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="bg-ceeac-blue/10 text-ceeac-blue text-xs font-mono font-bold px-2 py-0.5 rounded">{{ $indicateur->code }}</span>
                    <span class="bg-gray-100 text-gray-600 text-xs px-2 py-0.5 rounded">{{ $indicateur->frequence_label }}</span>
                    @unless($indicateur->actif)
                    <span class="bg-gray-100 text-gray-500 text-xs px-2 py-0.5 rounded">Inactif</span>
                    @endunless
                </div>
                <h1 class="text-xl font-black text-ceeac-blue-dark">{{ $indicateur->libelle }}</h1>
                @if ($indicateur->description)
                <p class="text-sm text-gray-500 mt-1">{{ $indicateur->description }}</p>
                @endif
            </div>
            @php $ragCourant = $indicateur->rag_courant; @endphp
            @if ($ragCourant)
            <span class="shrink-0 text-sm font-bold px-3 py-1.5 rounded-full
                {{ $ragCourant === 'vert' ? 'bg-green-100 text-green-700' : ($ragCourant === 'orange' ? 'bg-orange-100 text-orange-700' : 'bg-red-100 text-red-700') }}">
                RAG : {{ strtoupper($ragCourant) }}
            </span>
            @endif
        </div>

        {{-- Métadonnées --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-4 text-sm">
            <div>
                <span class="text-xs text-gray-400 uppercase font-semibold block">Unité</span>
                <span class="font-medium text-gray-700">{{ $indicateur->unite ?? '—' }}</span>
            </div>
            <div>
                <span class="text-xs text-gray-400 uppercase font-semibold block">Baseline</span>
                <span class="font-medium text-gray-700">
                    {{ $indicateur->baseline_valeur !== null ? number_format($indicateur->baseline_valeur, 0, ',', ' ') . ' (' . $indicateur->baseline_annee . ')' : '—' }}
                </span>
            </div>
            <div>
                <span class="text-xs text-gray-400 uppercase font-semibold block">Source vérification</span>
                <span class="font-medium text-gray-700">{{ $indicateur->source_verification ?? '—' }}</span>
            </div>
            <div>
                <span class="text-xs text-gray-400 uppercase font-semibold block">Responsable</span>
                <span class="font-medium text-gray-700">{{ $indicateur->responsable?->name ?? '—' }}</span>
            </div>
            @if ($indicateur->methode_collecte)
            <div class="col-span-2 sm:col-span-4">
                <span class="text-xs text-gray-400 uppercase font-semibold block">Méthode de collecte</span>
                <span class="font-medium text-gray-700 text-sm">{{ $indicateur->methode_collecte }}</span>
            </div>
            @endif
        </div>
    </div>

    {{-- Boutons actions --}}
    <div class="flex gap-2 mb-4">
        @role('admin|secretaire_general')
        <button @click="showCible = !showCible"
                class="text-sm bg-ceeac-blue text-white px-3 py-1.5 rounded-lg hover:bg-ceeac-blue/90"
                :aria-expanded="showCible">
            {{ '+ Définir une cible' }}
        </button>
        @endrole
        <button @click="showMesure = !showMesure"
                class="text-sm bg-green-600 text-white px-3 py-1.5 rounded-lg hover:bg-green-700"
                :aria-expanded="showMesure">
            + Saisir une réalisation
        </button>
    </div>

    {{-- Formulaire cible --}}
    @role('admin|secretaire_general')
    <div x-show="showCible" x-cloak class="card-ceeac mb-4 border-2 border-ceeac-blue/20">
        <h4 class="text-sm font-bold text-ceeac-blue-dark mb-3">Définir une cible annuelle</h4>
        <form action="{{ route('app.indicateurs-strategiques.cibles.store', $indicateur) }}" method="POST"
              class="flex flex-wrap gap-3 items-end">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Année *</label>
                <input type="number" name="annee" required min="2020" max="2050"
                       value="{{ old('annee', date('Y')) }}"
                       class="w-24 px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Valeur cible * {{ $indicateur->unite ? '[' . $indicateur->unite . ']' : '' }}</label>
                <input type="number" name="valeur_cible" required min="0" step="0.01"
                       value="{{ old('valeur_cible') }}"
                       class="w-32 px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
            </div>
            <div class="flex-1 min-w-40">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Note</label>
                <input type="text" name="note" maxlength="500" value="{{ old('note') }}"
                       placeholder="Commentaire optionnel"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
            </div>
            <button type="submit" class="btn-ceeac-primary text-sm">Enregistrer</button>
        </form>
    </div>
    @endrole

    {{-- Formulaire réalisation --}}
    <div x-show="showMesure" x-cloak class="card-ceeac mb-4 border-2 border-green-200">
        <h4 class="text-sm font-bold text-green-700 mb-3">Saisir une réalisation</h4>
        <form action="{{ route('app.indicateurs-strategiques.mesures.store', $indicateur) }}" method="POST"
              enctype="multipart/form-data" class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Année *</label>
                <input type="number" name="annee" required min="2020" max="2050"
                       value="{{ old('annee', date('Y')) }}"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-green-500 outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Trimestre (opt.)</label>
                <select name="trimestre"
                        class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-green-500 outline-none">
                    <option value="">Annuel</option>
                    <option value="1">T1</option>
                    <option value="2">T2</option>
                    <option value="3">T3</option>
                    <option value="4">T4</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Valeur réalisée * {{ $indicateur->unite ? '[' . $indicateur->unite . ']' : '' }}</label>
                <input type="number" name="valeur_realisee" required step="0.01"
                       value="{{ old('valeur_realisee') }}"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-green-500 outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Preuve (PDF/image, max 5 Mo)</label>
                <input type="file" name="preuve" accept=".pdf,.jpg,.jpeg,.png"
                       class="w-full text-sm text-gray-600 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-xs file:bg-green-50 file:text-green-700">
            </div>
            <div class="sm:col-span-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Observation</label>
                <textarea name="observation" rows="2" maxlength="2000"
                          class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-green-500 outline-none"
                          placeholder="Contexte, difficultés, facteurs explicatifs...">{{ old('observation') }}</textarea>
            </div>
            <div class="sm:col-span-4 flex gap-2">
                <button type="submit" class="bg-green-600 text-white text-sm px-4 py-2 rounded-lg hover:bg-green-700">
                    Enregistrer la réalisation
                </button>
                <button type="button" @click="showMesure = false" class="text-sm text-gray-500 hover:text-gray-700">
                    Annuler
                </button>
            </div>
        </form>
    </div>

    {{-- Tableau cibles / réalisations --}}
    <div class="card-ceeac">
        <h2 class="text-base font-bold text-ceeac-blue-dark mb-3">Suivi cibles / réalisations</h2>

        @php
        // Fusionner cibles et réalisations par année
        $ciblesMap = $indicateur->cibles->keyBy('annee');
        $realisations = $indicateur->realisations;
        $annees = $ciblesMap->keys()
            ->merge($realisations->pluck('annee'))
            ->unique()->sortDesc();
        @endphp

        @if ($annees->isEmpty())
        <p class="text-sm text-gray-400 text-center py-6">Aucune cible ni réalisation pour cet indicateur.</p>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 text-xs text-gray-500 uppercase">
                        <th class="text-left py-2 pr-4">Période</th>
                        <th class="text-right pr-4">Cible</th>
                        <th class="text-right pr-4">Réalisé</th>
                        <th class="text-right pr-4">%</th>
                        <th class="text-center pr-4">RAG</th>
                        <th class="text-left pr-4">Observation</th>
                        <th class="text-center">Preuve</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach ($annees as $annee)
                    @php
                    $cible = $ciblesMap->get($annee);
                    $reals = $realisations->where('annee', $annee);
                    @endphp
                    @if ($reals->isNotEmpty())
                        @foreach ($reals->sortBy('trimestre') as $real)
                        <tr class="hover:bg-gray-50">
                            <td class="py-2 pr-4 font-medium">{{ $real->periode_libelle }}</td>
                            <td class="text-right pr-4 text-gray-500">
                                {{ $cible ? number_format($cible->valeur_cible, 0, ',', ' ') . ($indicateur->unite ? ' ' . $indicateur->unite : '') : '—' }}
                            </td>
                            <td class="text-right pr-4 font-semibold">
                                {{ number_format($real->valeur_realisee, 0, ',', ' ') }}{{ $indicateur->unite ? ' ' . $indicateur->unite : '' }}
                            </td>
                            <td class="text-right pr-4">
                                @if ($cible && $cible->valeur_cible > 0)
                                {{ number_format(($real->valeur_realisee / $cible->valeur_cible) * 100, 0) }}%
                                @else —
                                @endif
                            </td>
                            <td class="text-center pr-4">
                                @if ($real->rag_statut)
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold
                                    {{ $real->rag_statut === 'vert' ? 'bg-green-100 text-green-700' : ($real->rag_statut === 'orange' ? 'bg-orange-100 text-orange-700' : 'bg-red-100 text-red-700') }}">
                                    {{ strtoupper($real->rag_statut) }}
                                </span>
                                @else
                                <span class="text-gray-300">—</span>
                                @endif
                            </td>
                            <td class="pr-4 text-gray-600 max-w-xs truncate">{{ $real->observation ?? '—' }}</td>
                            <td class="text-center">
                                @if ($real->preuve_path)
                                <a href="{{ route('app.indicateurs-strategiques.preuve.download', $real) }}"
                                   class="text-ceeac-blue hover:underline text-xs" aria-label="Télécharger la preuve">
                                    📎 Preuve
                                </a>
                                @else
                                <span class="text-gray-300 text-xs">—</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    @else
                    <tr class="hover:bg-gray-50">
                        <td class="py-2 pr-4 font-medium">{{ $annee }}</td>
                        <td class="text-right pr-4 text-gray-500">
                            {{ $cible ? number_format($cible->valeur_cible, 0, ',', ' ') . ($indicateur->unite ? ' ' . $indicateur->unite : '') : '—' }}
                        </td>
                        <td class="text-right pr-4 text-gray-300">Non saisi</td>
                        <td class="text-right pr-4 text-gray-300">—</td>
                        <td class="text-center pr-4 text-gray-300">—</td>
                        <td class="pr-4 text-gray-300">—</td>
                        <td class="text-center text-gray-300">—</td>
                    </tr>
                    @endif
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>

</div>
</div>
@endsection
