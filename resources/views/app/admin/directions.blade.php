@extends('layouts.app')

@section('title', 'Directions')

@section('content')
<div class="py-6">
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

    <nav class="flex items-center gap-2 text-sm text-gray-400 mb-4" aria-label="Fil d'Ariane">
        <a href="{{ route('app.admin.index') }}" class="hover:text-ceeac-blue">Administration</a>
        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-ceeac-blue-dark font-semibold">Directions</span>
    </nav>

    {{-- Flash messages --}}
    @if (session('success'))
    <div class="mb-4 bg-green-50 border border-green-300 rounded-xl px-4 py-3 text-sm text-green-800" role="alert">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
    <div class="mb-4 bg-red-50 border border-ceeac-red rounded-xl px-4 py-3 text-sm text-ceeac-red" role="alert">
        <ul class="list-disc list-inside">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-black text-ceeac-blue-dark">Gestion des directions</h1>
        <button onclick="document.getElementById('form-nouvelle-direction').classList.toggle('hidden')"
                class="btn-ceeac-primary text-sm" aria-expanded="false">
            + Nouvelle direction
        </button>
    </div>

    {{-- Formulaire création --}}
    <div id="form-nouvelle-direction" class="hidden card-ceeac mb-6 border-2 border-ceeac-blue/20">
        <h3 class="text-base font-bold text-ceeac-blue-dark mb-4">Nouvelle direction</h3>
        <form action="{{ route('app.admin.directions.store') }}" method="POST"
              class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Code <span class="text-ceeac-red">*</span></label>
                <input type="text" name="code" required placeholder="Ex: DSSI" maxlength="20"
                       value="{{ old('code') }}"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Sigle</label>
                <input type="text" name="sigle" placeholder="Ex: DSSI" maxlength="20"
                       value="{{ old('sigle') }}"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Département</label>
                <select name="departement_id" class="w-full py-2 px-3 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                    <option value="">— Aucun —</option>
                    @foreach ($departements as $dept)
                    <option value="{{ $dept->id }}" {{ old('departement_id') == $dept->id ? 'selected' : '' }}>{{ $dept->libelle }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Libellé <span class="text-ceeac-red">*</span></label>
                <input type="text" name="libelle" required placeholder="Intitulé complet de la direction"
                       value="{{ old('libelle') }}"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Type <span class="text-ceeac-red">*</span></label>
                <select name="type" required class="w-full py-2 px-3 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                    <option value="technique" {{ old('type') === 'technique' ? 'selected' : '' }}>Technique</option>
                    <option value="appui_soutien" {{ old('type') === 'appui_soutien' ? 'selected' : '' }}>Appui & Soutien</option>
                    <option value="departement_commissaire" {{ old('type') === 'departement_commissaire' ? 'selected' : '' }}>Département Commissaire</option>
                    <option value="cabinet" {{ old('type') === 'cabinet' ? 'selected' : '' }}>Cabinet</option>
                    <option value="presidence" {{ old('type') === 'presidence' ? 'selected' : '' }}>Présidence</option>
                </select>
            </div>
            <div class="flex items-end gap-3">
                <button type="submit"
                        class="px-6 py-2 bg-ceeac-blue text-white rounded-lg text-sm font-semibold hover:bg-ceeac-blue-dark transition-colors">
                    Enregistrer
                </button>
            </div>
        </form>
    </div>

    {{-- Liste avec modal d'édition (Alpine.js) --}}
    <div class="card-ceeac overflow-hidden p-0"
         x-data="{
            editOpen: false,
            editDir: {},
            openEdit(dir) { this.editDir = dir; this.editOpen = true; }
         }">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-ceeac-silver border-b border-gray-100">
                        <th class="px-4 py-3 text-left text-xs font-bold text-ceeac-blue-dark uppercase">Code</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-ceeac-blue-dark uppercase">Libellé</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-ceeac-blue-dark uppercase hidden md:table-cell">Département</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-ceeac-blue-dark uppercase hidden md:table-cell">Type</th>
                        <th class="px-4 py-3 text-center text-xs font-bold text-ceeac-blue-dark uppercase hidden lg:table-cell">Actions</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-ceeac-blue-dark uppercase">Statut</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach ($directions as $dir)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-mono font-bold text-ceeac-blue text-sm">{{ $dir->code }}</td>
                        <td class="px-4 py-3 font-medium text-gray-800">
                            {{ $dir->libelle }}
                            @if ($dir->sigle && $dir->sigle !== $dir->code)
                            <span class="text-xs text-gray-400 ml-1">({{ $dir->sigle }})</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 hidden md:table-cell text-xs text-gray-500">
                            {{ $dir->departement?->libelle ?? '—' }}
                        </td>
                        <td class="px-4 py-3 hidden md:table-cell text-xs text-gray-500 capitalize">{{ $dir->label_type }}</td>
                        <td class="px-4 py-3 text-center hidden lg:table-cell text-xs font-semibold text-ceeac-blue">{{ $dir->actions_count ?? 0 }}</td>
                        <td class="px-4 py-3">
                            @if ($dir->actif)
                            <span class="px-2 py-0.5 bg-ceeac-green-pale text-ceeac-green rounded-full text-xs">Actif</span>
                            @else
                            <span class="px-2 py-0.5 bg-gray-100 text-gray-500 rounded-full text-xs">Inactif</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            <button @click="openEdit({
                                        id: {{ $dir->id }},
                                        code: '{{ addslashes($dir->code) }}',
                                        sigle: '{{ addslashes($dir->sigle ?? '') }}',
                                        libelle: '{{ addslashes($dir->libelle) }}',
                                        type: '{{ $dir->type }}',
                                        departement_id: {{ $dir->departement_id ?? 'null' }},
                                        actif: {{ $dir->actif ? 'true' : 'false' }}
                                    })"
                                    class="text-xs text-ceeac-blue hover:underline"
                                    aria-label="Modifier {{ $dir->libelle }}">
                                Modifier
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Modal d'édition --}}
        <div x-show="editOpen"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40"
             @click.self="editOpen = false"
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             style="display:none">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-ceeac-blue-dark">Modifier la direction</h3>
                    <button @click="editOpen = false" class="text-gray-400 hover:text-gray-600" aria-label="Fermer">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form method="POST" :action="`{{ url('app/admin/directions') }}/${editDir.id}`"
                      class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Code <span class="text-ceeac-red">*</span></label>
                        <input type="text" name="code" required maxlength="20"
                               :value="editDir.code"
                               class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Sigle</label>
                        <input type="text" name="sigle" maxlength="20"
                               :value="editDir.sigle"
                               class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Libellé <span class="text-ceeac-red">*</span></label>
                        <input type="text" name="libelle" required
                               :value="editDir.libelle"
                               class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Type <span class="text-ceeac-red">*</span></label>
                        <select name="type" required class="w-full py-2 px-3 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none"
                                :value="editDir.type"
                                x-effect="$el.value = editDir.type">
                            <option value="technique">Technique</option>
                            <option value="appui_soutien">Appui & Soutien</option>
                            <option value="departement_commissaire">Département Commissaire</option>
                            <option value="cabinet">Cabinet</option>
                            <option value="presidence">Présidence</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Département</label>
                        <select name="departement_id" class="w-full py-2 px-3 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none"
                                x-effect="$el.value = editDir.departement_id ?? ''">
                            <option value="">— Aucun —</option>
                            @foreach ($departements as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->libelle }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2 flex items-center gap-2">
                        <input type="checkbox" name="actif" id="edit_dir_actif" value="1"
                               x-effect="$el.checked = editDir.actif"
                               class="rounded border-gray-300 text-ceeac-blue focus:ring-ceeac-blue">
                        <label for="edit_dir_actif" class="text-sm text-gray-700">Direction active</label>
                    </div>
                    <div class="sm:col-span-2 flex gap-3 justify-end pt-2">
                        <button type="button" @click="editOpen = false" class="btn-ceeac-outline text-sm px-4 py-2">Annuler</button>
                        <button type="submit" class="btn-ceeac-primary text-sm px-4 py-2">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
</div>
@endsection
