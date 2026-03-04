@extends('layouts.app')

@section('title', 'Sources de Financement')

@section('content')
<div class="py-6">
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8"
     x-data="{ showCreate: false, editing: null, editData: {} }">

    <nav class="flex items-center gap-2 text-sm text-gray-400 mb-4" aria-label="Fil d'Ariane">
        <a href="{{ route('app.admin.index') }}" class="hover:text-ceeac-blue">Administration</a>
        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-ceeac-blue-dark font-semibold">Sources de Financement</span>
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
            <h1 class="text-2xl font-black text-ceeac-blue-dark">Sources de Financement</h1>
            <p class="text-sm text-gray-500 mt-0.5">Budget multi-bailleurs : État, fonds propres, partenaires, prêts</p>
        </div>
        <button @click="showCreate = !showCreate" class="btn-ceeac-primary text-sm">+ Nouvelle source</button>
    </div>

    {{-- Formulaire création --}}
    <div x-show="showCreate" x-cloak class="card-ceeac mb-6 border-2 border-ceeac-blue/20">
        <h3 class="text-base font-bold text-ceeac-blue-dark mb-4">Nouvelle source de financement</h3>
        <form action="{{ route('app.admin.sources-financement.store') }}" method="POST"
              class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Code <span class="text-red-500">*</span></label>
                <input type="text" name="code" required maxlength="30" placeholder="Ex: BAD"
                       value="{{ old('code') }}"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Libellé <span class="text-red-500">*</span></label>
                <input type="text" name="libelle" required maxlength="255"
                       value="{{ old('libelle') }}"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Type <span class="text-red-500">*</span></label>
                <select name="type" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                    @foreach ($types as $val => $label)
                    <option value="{{ $val }}" {{ old('type') === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Pays d'origine</label>
                <input type="text" name="pays" maxlength="100" placeholder="Ex: France"
                       value="{{ old('pays') }}"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
            </div>
            <div class="sm:col-span-4 flex gap-3">
                <button type="submit" class="btn-ceeac-primary text-sm">Créer</button>
                <button type="button" @click="showCreate = false" class="text-sm text-gray-500 hover:text-gray-700">Annuler</button>
            </div>
        </form>
    </div>

    {{-- Formulaire édition --}}
    <div x-show="editing !== null" x-cloak class="card-ceeac mb-6 border-2 border-yellow-200 bg-yellow-50">
        <h3 class="text-base font-bold text-yellow-800 mb-4">Modifier la source</h3>
        <form :action="`{{ url('app/admin/sources-financement') }}/${editing}`" method="POST"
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
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Type *</label>
                <select name="type" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-yellow-400 outline-none">
                    @foreach ($types as $val => $label)
                    <option value="{{ $val }}" :selected="editData.type === '{{ $val }}'">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Pays</label>
                <input type="text" name="pays" maxlength="100" :value="editData.pays"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-yellow-400 outline-none">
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
                    <th class="text-center pr-4">Type</th>
                    <th class="text-left pr-4">Pays</th>
                    <th class="text-center pr-4">Statut</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse ($sources as $source)
                @php
                $couleurs = ['etat'=>'blue','fonds_propres'=>'green','partenaire_bilateral'=>'yellow','partenaire_multilateral'=>'purple','pret'=>'orange','autre'=>'gray'];
                $c = $couleurs[$source->type] ?? 'gray';
                @endphp
                <tr class="hover:bg-gray-50 {{ $source->trashed() ? 'opacity-50' : '' }}">
                    <td class="py-2 pr-4 font-mono text-xs font-bold text-gray-700">{{ $source->code }}</td>
                    <td class="pr-4 font-medium text-gray-800">{{ $source->libelle }}</td>
                    <td class="text-center pr-4">
                        <span class="bg-{{ $c }}-100 text-{{ $c }}-700 text-xs px-2 py-0.5 rounded-full">{{ $source->type_label }}</span>
                    </td>
                    <td class="pr-4 text-gray-600">{{ $source->pays ?? '—' }}</td>
                    <td class="text-center pr-4">
                        @if ($source->trashed())
                        <span class="bg-gray-100 text-gray-500 text-xs px-2 py-0.5 rounded-full">Archivé</span>
                        @elseif ($source->actif)
                        <span class="bg-green-100 text-green-700 text-xs px-2 py-0.5 rounded-full">Actif</span>
                        @else
                        <span class="bg-yellow-100 text-yellow-700 text-xs px-2 py-0.5 rounded-full">Inactif</span>
                        @endif
                    </td>
                    <td class="text-right">
                        @unless($source->trashed())
                        <button @click="editing = {{ $source->id }}; editData = {
                                    code: '{{ $source->code }}',
                                    libelle: '{{ addslashes($source->libelle) }}',
                                    type: '{{ $source->type }}',
                                    pays: '{{ $source->pays ?? '' }}',
                                    actif: {{ $source->actif ? 'true' : 'false' }}
                                }"
                                class="text-xs text-yellow-600 hover:text-yellow-800 mr-2"
                                aria-label="Modifier {{ $source->code }}">
                            Modifier
                        </button>
                        <form action="{{ route('app.admin.sources-financement.destroy', $source) }}" method="POST" class="inline"
                              onsubmit="return confirm('Archiver {{ $source->code }} ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-500 hover:text-red-700">Archiver</button>
                        </form>
                        @endunless
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="py-8 text-center text-gray-400">Aucune source de financement</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
</div>
@endsection
