@php
$niveauCouleurs = [
    'impact'        => 'purple',
    'effet'         => 'blue',
    'produit'       => 'green',
    'activite'      => 'yellow',
    'sous_activite' => 'gray',
];
$couleur = $niveauCouleurs[$objectif->niveau] ?? 'gray';
$indent = $depth * 20;
@endphp

<div class="card-ceeac" style="margin-left: {{ $indent }}px"
     x-data="{ open: true }">

    {{-- En-tête objectif --}}
    <div class="flex items-start justify-between gap-2">
        <div class="flex items-start gap-2 flex-1">
            <button @click="open = !open" class="mt-0.5 text-gray-400 hover:text-ceeac-blue shrink-0" aria-label="Expand/collapse">
                <svg class="w-4 h-4 transition-transform" :class="{'rotate-90': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
            <div>
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="bg-{{ $couleur }}-100 text-{{ $couleur }}-700 text-xs font-semibold px-2 py-0.5 rounded-full">
                        {{ $objectif->niveau_label }}
                    </span>
                    <span class="font-mono text-xs text-gray-500">{{ $objectif->code }}</span>
                </div>
                <p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $objectif->libelle }}</p>
                @if ($objectif->description)
                <p class="text-xs text-gray-500 mt-0.5">{{ $objectif->description }}</p>
                @endif
            </div>
        </div>

        {{-- Actions admin --}}
        @role('admin|secretaire_general')
        <div class="flex items-center gap-1 shrink-0">
            <button @click="$dispatch('open-add-ind-{{ $objectif->id }}')"
                    class="text-xs bg-green-50 text-green-700 hover:bg-green-100 px-2 py-1 rounded"
                    aria-label="Ajouter un indicateur">
                + KPI
            </button>
            <button @click="$dispatch('open-add-child-{{ $objectif->id }}')"
                    class="text-xs bg-blue-50 text-blue-700 hover:bg-blue-100 px-2 py-1 rounded"
                    aria-label="Ajouter un objectif enfant">
                + Sous-objectif
            </button>
        </div>
        @endrole
    </div>

    {{-- Indicateurs --}}
    <div x-show="open" class="mt-2 ml-6 space-y-1">
        @foreach ($objectif->indicateurs as $indicateur)
        <div class="flex items-center gap-2 text-xs text-gray-600 bg-gray-50 rounded-lg px-3 py-1.5">
            <span class="font-mono text-gray-400">{{ $indicateur->code }}</span>
            <span class="flex-1">{{ $indicateur->libelle }}</span>
            @if ($indicateur->unite)
            <span class="text-gray-400">[{{ $indicateur->unite }}]</span>
            @endif
            @php $rag = $indicateur->rag_courant; @endphp
            @if ($rag)
            <span class="px-2 py-0.5 rounded-full font-semibold
                {{ $rag === 'vert' ? 'bg-green-100 text-green-700' : ($rag === 'orange' ? 'bg-orange-100 text-orange-700' : 'bg-red-100 text-red-700') }}">
                {{ strtoupper($rag) }}
            </span>
            @endif
            <a href="{{ route('app.indicateurs-strategiques.show', $indicateur) }}"
               class="text-ceeac-blue hover:underline" aria-label="Voir l'indicateur {{ $indicateur->code }}">
                Voir →
            </a>
        </div>
        @endforeach

        {{-- Formulaire ajout indicateur --}}
        @role('admin|secretaire_general')
        <div x-data="{ showAddInd: false }"
             @open-add-ind-{{ $objectif->id }}.window="showAddInd = true">
            <div x-show="showAddInd" x-cloak
                 class="bg-green-50 border border-green-200 rounded-lg p-3 mt-2">
                <form action="{{ route('app.strategie.indicateurs.store', $objectif) }}" method="POST"
                      class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Code *</label>
                        <input type="text" name="code" required maxlength="30" placeholder="IND-001"
                               class="w-full px-2 py-1.5 border border-gray-200 rounded text-xs focus:ring-1 focus:ring-ceeac-blue outline-none">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Libellé *</label>
                        <input type="text" name="libelle" required maxlength="500"
                               class="w-full px-2 py-1.5 border border-gray-200 rounded text-xs focus:ring-1 focus:ring-ceeac-blue outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Unité</label>
                        <input type="text" name="unite" maxlength="100" placeholder="%"
                               class="w-full px-2 py-1.5 border border-gray-200 rounded text-xs focus:ring-1 focus:ring-ceeac-blue outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Fréquence *</label>
                        <select name="frequence" required
                                class="w-full px-2 py-1.5 border border-gray-200 rounded text-xs focus:ring-1 focus:ring-ceeac-blue outline-none">
                            @foreach (\App\Models\IndicateurStrategique::FREQUENCES_LABELS as $val => $lbl)
                            <option value="{{ $val }}">{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2 sm:col-start-3 flex gap-2 items-end">
                        <button type="submit" class="bg-green-600 text-white text-xs px-3 py-1.5 rounded hover:bg-green-700">
                            Créer KPI
                        </button>
                        <button type="button" @click="showAddInd = false"
                                class="text-xs text-gray-500 hover:text-gray-700">Annuler</button>
                    </div>
                </form>
            </div>
        </div>
        @endrole

        {{-- Formulaire ajout objectif enfant --}}
        @role('admin|secretaire_general')
        <div x-data="{ showAddChild: false }"
             @open-add-child-{{ $objectif->id }}.window="showAddChild = true">
            <div x-show="showAddChild" x-cloak
                 class="bg-blue-50 border border-blue-200 rounded-lg p-3 mt-2">
                <form action="{{ route('app.strategie.objectifs.store', $objectif->cadre_id) }}" method="POST"
                      class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    @csrf
                    <input type="hidden" name="parent_id" value="{{ $objectif->id }}">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Code *</label>
                        <input type="text" name="code" required maxlength="30"
                               placeholder="{{ $objectif->code }}.1"
                               class="w-full px-2 py-1.5 border border-gray-200 rounded text-xs focus:ring-1 focus:ring-ceeac-blue outline-none">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Libellé *</label>
                        <input type="text" name="libelle" required maxlength="500"
                               class="w-full px-2 py-1.5 border border-gray-200 rounded text-xs focus:ring-1 focus:ring-ceeac-blue outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Niveau *</label>
                        <select name="niveau" required
                                class="w-full px-2 py-1.5 border border-gray-200 rounded text-xs focus:ring-1 focus:ring-ceeac-blue outline-none">
                            @foreach (\App\Models\ObjectifStrategique::NIVEAUX_LABELS as $val => $lbl)
                            <option value="{{ $val }}" {{ $val === 'effet' ? 'selected' : '' }}>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-4 flex gap-2">
                        <button type="submit" class="bg-ceeac-blue text-white text-xs px-3 py-1.5 rounded hover:bg-ceeac-blue/90">
                            Créer sous-objectif
                        </button>
                        <button type="button" @click="showAddChild = false"
                                class="text-xs text-gray-500 hover:text-gray-700">Annuler</button>
                    </div>
                </form>
            </div>
        </div>
        @endrole
    </div>

    {{-- Enfants récursifs --}}
    <div x-show="open" class="mt-3 space-y-2">
        @foreach ($objectif->enfants as $enfant)
            @include('app.strategie._objectif_node', ['objectif' => $enfant, 'depth' => $depth + 1])
        @endforeach
    </div>
</div>
