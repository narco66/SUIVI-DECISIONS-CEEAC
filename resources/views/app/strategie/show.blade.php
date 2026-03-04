@extends('layouts.app')

@section('title', $cadre->libelle)

@section('content')
<div class="py-6">
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8"
     x-data="{
         openObjectifs: {},
         showAddObj: null,
         showEditObj: null,
         showAddInd: null,
         editObj: {},
         toggle(id) { this.openObjectifs[id] = !this.openObjectifs[id]; },
         isOpen(id) { return this.openObjectifs[id] ?? true; }
     }">

    {{-- Fil d'Ariane --}}
    <nav class="flex items-center gap-2 text-sm text-gray-400 mb-4" aria-label="Fil d'Ariane">
        <a href="{{ route('app.strategie.index') }}" class="hover:text-ceeac-blue">Suivi Stratégique</a>
        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-ceeac-blue-dark font-semibold">{{ $cadre->code }}</span>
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

    {{-- En-tête cadre --}}
    <div class="card-ceeac mb-6">
        <div class="flex items-start justify-between">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="bg-ceeac-blue/10 text-ceeac-blue text-xs font-mono font-bold px-2 py-0.5 rounded">{{ $cadre->code }}</span>
                    <span class="text-sm text-gray-500">{{ $cadre->periode }}</span>
                </div>
                <h1 class="text-xl font-black text-ceeac-blue-dark">{{ $cadre->libelle }}</h1>
                @if ($cadre->description)
                <p class="text-sm text-gray-500 mt-1">{{ $cadre->description }}</p>
                @endif
            </div>
            @role('admin|secretaire_general')
            <button @click="showAddObj = 'root'"
                    class="btn-ceeac-primary text-sm shrink-0" aria-label="Ajouter un objectif racine">
                + Objectif
            </button>
            @endrole
        </div>
    </div>

    {{-- Formulaire ajout objectif racine --}}
    @role('admin|secretaire_general')
    <div x-show="showAddObj === 'root'" x-cloak class="card-ceeac mb-4 border-2 border-ceeac-blue/20">
        <h4 class="text-sm font-bold text-ceeac-blue-dark mb-3">Nouvel objectif stratégique</h4>
        <form action="{{ route('app.strategie.objectifs.store', $cadre) }}" method="POST"
              class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Code *</label>
                <input type="text" name="code" required maxlength="30" placeholder="OS-1"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Libellé *</label>
                <input type="text" name="libelle" required maxlength="500"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Niveau *</label>
                <select name="niveau" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                    @foreach (\App\Models\ObjectifStrategique::NIVEAUX_LABELS as $val => $label)
                    <option value="{{ $val }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-span-2 sm:col-span-4 flex gap-2">
                <button type="submit" class="btn-ceeac-primary text-xs">Créer</button>
                <button type="button" @click="showAddObj = null" class="text-xs text-gray-500 hover:text-gray-700">Annuler</button>
            </div>
        </form>
    </div>
    @endrole

    {{-- Arbre des objectifs --}}
    <div class="space-y-3">
        @forelse ($objectifsRacines as $objectif)
            @include('app.strategie._objectif_node', ['objectif' => $objectif, 'depth' => 0])
        @empty
        <div class="card-ceeac text-center py-8 text-gray-400">
            <p class="font-semibold">Aucun objectif défini</p>
            @role('admin|secretaire_general')
            <p class="text-sm mt-1">Cliquez sur « + Objectif » pour démarrer la chaîne de résultats.</p>
            @endrole
        </div>
        @endforelse
    </div>

    {{-- Section Gantt --}}
    <div class="mt-8">
        <h2 class="text-lg font-bold text-ceeac-blue-dark mb-3">Planification Gantt</h2>
        <div class="card-ceeac p-4" id="gantt-wrapper">
            <div id="gantt-container" class="min-h-32"></div>
            <p id="gantt-empty" class="text-sm text-gray-400 text-center py-6 hidden">
                Aucune action planifiée liée à ce cadre stratégique.
            </p>
        </div>
    </div>

</div>
</div>

{{-- Frappe Gantt (CDN, chargé uniquement sur cette page) --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/frappe-gantt@0.6.1/dist/frappe-gantt.css">
<script src="https://cdn.jsdelivr.net/npm/frappe-gantt@0.6.1/dist/frappe-gantt.umd.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    fetch("{{ route('app.api.gantt.strategie', $cadre) }}")
        .then(r => r.json())
        .then(tasks => {
            if (!tasks.length) {
                document.getElementById('gantt-empty').classList.remove('hidden');
                return;
            }
            new Gantt('#gantt-container', tasks, {
                view_mode: 'Month',
                language: 'fr',
            });
        })
        .catch(() => {
            document.getElementById('gantt-empty').classList.remove('hidden');
        });
});
</script>
@endsection
