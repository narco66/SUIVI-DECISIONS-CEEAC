@extends('layouts.app')

@section('title', 'Cadres Stratégiques')

@section('content')
<div class="py-6">
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8"
     x-data="{ showCreate: false, editing: null, editData: {} }">

    <nav class="flex items-center gap-2 text-sm text-gray-400 mb-4" aria-label="Fil d'Ariane">
        <a href="{{ route('app.admin.index') }}" class="hover:text-ceeac-blue">Administration</a>
        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-ceeac-blue-dark font-semibold">Cadres Stratégiques</span>
    </nav>

    @if (session('success'))
    <div class="mb-4 bg-green-50 border border-green-300 rounded-xl px-4 py-3 text-sm text-green-800" role="alert">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
    <div class="mb-4 bg-red-50 border border-red-300 rounded-xl px-4 py-3 text-sm text-red-800" role="alert">
        <ul class="list-disc list-inside">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-black text-ceeac-blue-dark">Cadres Stratégiques</h1>
            <p class="text-sm text-gray-500 mt-0.5">Gestion des plans pluriannuels RBM (Impact → Effet → Produit)</p>
        </div>
        <button @click="showCreate = !showCreate" class="btn-ceeac-primary text-sm" aria-expanded="false">
            + Nouveau cadre
        </button>
    </div>

    {{-- Formulaire création --}}
    <div x-show="showCreate" x-cloak class="card-ceeac mb-6 border-2 border-ceeac-blue/20">
        <h3 class="text-base font-bold text-ceeac-blue-dark mb-4">Nouveau cadre stratégique</h3>
        <form action="{{ route('app.admin.cadres-strategiques.store') }}" method="POST"
              class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Code <span class="text-red-500">*</span></label>
                <input type="text" name="code" required maxlength="30" placeholder="PS-CEEAC-2030"
                       value="{{ old('code') }}"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Libellé <span class="text-red-500">*</span></label>
                <input type="text" name="libelle" required maxlength="255"
                       value="{{ old('libelle') }}"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
            </div>
            <div class="flex gap-2">
                <div class="flex-1">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Début *</label>
                    <input type="number" name="annee_debut" required min="2000" max="2100"
                           value="{{ old('annee_debut', date('Y')) }}"
                           class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                </div>
                <div class="flex-1">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Fin *</label>
                    <input type="number" name="annee_fin" required min="2000" max="2100"
                           value="{{ old('annee_fin', date('Y') + 5) }}"
                           class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                </div>
            </div>
            <div class="sm:col-span-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Description</label>
                <textarea name="description" rows="2" maxlength="2000"
                          class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none"
                          >{{ old('description') }}</textarea>
            </div>
            <div class="sm:col-span-4 flex gap-3">
                <button type="submit" class="btn-ceeac-primary text-sm">Créer</button>
                <button type="button" @click="showCreate = false" class="text-sm text-gray-500 hover:text-gray-700">Annuler</button>
            </div>
        </form>
    </div>

    {{-- Formulaire édition (modale inline) --}}
    <div x-show="editing !== null" x-cloak class="card-ceeac mb-6 border-2 border-yellow-200 bg-yellow-50">
        <h3 class="text-base font-bold text-yellow-800 mb-4">Modifier le cadre</h3>
        <form :action="`{{ url('app/admin/cadres-strategiques') }}/${editing}`" method="POST"
              class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Code *</label>
                <input type="text" name="code" required maxlength="30" :value="editData.code"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-yellow-400 outline-none">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Libellé *</label>
                <input type="text" name="libelle" required maxlength="255" :value="editData.libelle"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-yellow-400 outline-none">
            </div>
            <div class="flex gap-2">
                <div class="flex-1">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Début *</label>
                    <input type="number" name="annee_debut" required min="2000" max="2100" :value="editData.annee_debut"
                           class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-yellow-400 outline-none">
                </div>
                <div class="flex-1">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Fin *</label>
                    <input type="number" name="annee_fin" required min="2000" max="2100" :value="editData.annee_fin"
                           class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-yellow-400 outline-none">
                </div>
            </div>
            <div class="sm:col-span-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Description</label>
                <textarea name="description" rows="2" x-text="editData.description"
                          class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-yellow-400 outline-none"></textarea>
            </div>
            <div class="sm:col-span-4 flex items-center gap-4">
                <label class="flex items-center gap-2 text-sm cursor-pointer">
                    <input type="checkbox" name="actif" value="1" :checked="editData.actif"
                           class="w-4 h-4 text-ceeac-blue rounded">
                    Actif
                </label>
                <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white text-sm px-4 py-2 rounded-lg font-semibold">
                    Enregistrer
                </button>
                <button type="button" @click="editing = null" class="text-sm text-gray-500 hover:text-gray-700">Annuler</button>
            </div>
        </form>
    </div>

    {{-- Tableau --}}
    <div class="card-ceeac">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100 text-xs text-gray-500 uppercase">
                    <th class="text-left py-2 pr-4">Code</th>
                    <th class="text-left pr-4">Libellé</th>
                    <th class="text-center pr-4">Période</th>
                    <th class="text-center pr-4">Objectifs</th>
                    <th class="text-center pr-4">Statut</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse ($cadres as $cadre)
                <tr class="hover:bg-gray-50 {{ $cadre->trashed() ? 'opacity-50' : '' }}">
                    <td class="py-2 pr-4 font-mono text-xs text-gray-700 font-bold">{{ $cadre->code }}</td>
                    <td class="pr-4 font-medium text-gray-800">
                        @unless($cadre->trashed())
                        <a href="{{ route('app.strategie.show', $cadre) }}" class="hover:text-ceeac-blue">
                            {{ $cadre->libelle }}
                        </a>
                        @else
                        {{ $cadre->libelle }}
                        @endunless
                    </td>
                    <td class="text-center pr-4 text-gray-600">{{ $cadre->periode }}</td>
                    <td class="text-center pr-4 text-gray-600">{{ $cadre->objectifs_count }}</td>
                    <td class="text-center pr-4">
                        @if ($cadre->trashed())
                        <span class="bg-gray-100 text-gray-500 text-xs px-2 py-0.5 rounded-full">Archivé</span>
                        @elseif ($cadre->actif)
                        <span class="bg-green-100 text-green-700 text-xs px-2 py-0.5 rounded-full">Actif</span>
                        @else
                        <span class="bg-yellow-100 text-yellow-700 text-xs px-2 py-0.5 rounded-full">Inactif</span>
                        @endif
                    </td>
                    <td class="text-right">
                        @unless($cadre->trashed())
                        <button @click="editing = {{ $cadre->id }}; editData = {
                                    code: '{{ $cadre->code }}',
                                    libelle: '{{ addslashes($cadre->libelle) }}',
                                    description: '{{ addslashes($cadre->description ?? '') }}',
                                    annee_debut: {{ $cadre->annee_debut }},
                                    annee_fin: {{ $cadre->annee_fin }},
                                    actif: {{ $cadre->actif ? 'true' : 'false' }}
                                }"
                                class="text-xs text-yellow-600 hover:text-yellow-800 mr-2"
                                aria-label="Modifier {{ $cadre->code }}">
                            Modifier
                        </button>
                        <form action="{{ route('app.admin.cadres-strategiques.destroy', $cadre) }}" method="POST" class="inline"
                              onsubmit="return confirm('Archiver {{ $cadre->code }} ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-500 hover:text-red-700"
                                    aria-label="Archiver {{ $cadre->code }}">Archiver</button>
                        </form>
                        @endunless
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="py-8 text-center text-gray-400">Aucun cadre stratégique</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
</div>
@endsection
