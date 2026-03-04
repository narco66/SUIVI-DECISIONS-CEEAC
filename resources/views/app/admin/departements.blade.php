@extends('layouts.app')

@section('title', 'Départements')

@section('content')
<div class="py-6">
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

    <nav class="flex items-center gap-2 text-sm text-gray-400 mb-4" aria-label="Fil d'Ariane">
        <a href="{{ route('app.admin.index') }}" class="hover:text-ceeac-blue">Administration</a>
        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-ceeac-blue-dark font-semibold">Départements</span>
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
        <div>
            <h1 class="text-2xl font-black text-ceeac-blue-dark">Gestion des départements</h1>
            <p class="text-sm text-gray-500 mt-0.5">Les départements regroupent les directions de la CEEAC.</p>
        </div>
        <button onclick="document.getElementById('form-nouveau-dept').classList.toggle('hidden')"
                class="btn-ceeac-primary text-sm" aria-expanded="false">
            + Nouveau département
        </button>
    </div>

    {{-- Formulaire création --}}
    <div id="form-nouveau-dept" class="hidden card-ceeac mb-6 border-2 border-ceeac-blue/20">
        <h3 class="text-base font-bold text-ceeac-blue-dark mb-4">Nouveau département</h3>
        <form action="{{ route('app.admin.departements.store') }}" method="POST"
              class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Code <span class="text-ceeac-red">*</span></label>
                <input type="text" name="code" required maxlength="20" placeholder="Ex: DEPT-CS"
                       value="{{ old('code') }}"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Libellé <span class="text-ceeac-red">*</span></label>
                <input type="text" name="libelle" required placeholder="Intitulé du département"
                       value="{{ old('libelle') }}"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Type <span class="text-ceeac-red">*</span></label>
                <select name="type" required class="w-full py-2 px-3 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                    @foreach ($types as $val => $label)
                    <option value="{{ $val }}" {{ old('type') === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Responsable</label>
                <select name="responsable_user_id" class="w-full py-2 px-3 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                    <option value="">— Aucun —</option>
                    @foreach ($utilisateurs as $u)
                    <option value="{{ $u->id }}" {{ old('responsable_user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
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
            editDept: {},
            openEdit(dept) { this.editDept = dept; this.editOpen = true; }
         }">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-ceeac-silver border-b border-gray-100">
                        <th class="px-4 py-3 text-left text-xs font-bold text-ceeac-blue-dark uppercase">Code</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-ceeac-blue-dark uppercase">Libellé</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-ceeac-blue-dark uppercase hidden md:table-cell">Type</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-ceeac-blue-dark uppercase hidden md:table-cell">Responsable</th>
                        <th class="px-4 py-3 text-center text-xs font-bold text-ceeac-blue-dark uppercase hidden lg:table-cell">Directions</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-ceeac-blue-dark uppercase">Statut</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse ($departements as $dept)
                    <tr class="hover:bg-gray-50 {{ $dept->trashed() ? 'opacity-50' : '' }}">
                        <td class="px-4 py-3 font-mono font-bold text-ceeac-blue text-sm">{{ $dept->code }}</td>
                        <td class="px-4 py-3 font-medium text-gray-800">{{ $dept->libelle }}</td>
                        <td class="px-4 py-3 hidden md:table-cell">
                            <span class="px-2 py-0.5 bg-blue-50 text-ceeac-blue rounded-full text-xs font-semibold">{{ $dept->type_label }}</span>
                        </td>
                        <td class="px-4 py-3 hidden md:table-cell text-xs text-gray-500">
                            {{ $dept->responsable?->name ?? '—' }}
                        </td>
                        <td class="px-4 py-3 text-center hidden lg:table-cell text-xs font-semibold text-gray-600">{{ $dept->directions_count }}</td>
                        <td class="px-4 py-3">
                            @if ($dept->trashed())
                            <span class="px-2 py-0.5 bg-red-50 text-ceeac-red rounded-full text-xs">Archivé</span>
                            @elseif ($dept->actif)
                            <span class="px-2 py-0.5 bg-ceeac-green-pale text-ceeac-green rounded-full text-xs">Actif</span>
                            @else
                            <span class="px-2 py-0.5 bg-gray-100 text-gray-500 rounded-full text-xs">Inactif</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            @unless ($dept->trashed())
                            <button @click="openEdit({
                                        id: {{ $dept->id }},
                                        code: '{{ addslashes($dept->code) }}',
                                        libelle: '{{ addslashes($dept->libelle) }}',
                                        type: '{{ $dept->type }}',
                                        responsable_user_id: {{ $dept->responsable_user_id ?? 'null' }},
                                        actif: {{ $dept->actif ? 'true' : 'false' }}
                                    })"
                                    class="text-xs text-ceeac-blue hover:underline mr-2"
                                    aria-label="Modifier {{ $dept->libelle }}">
                                Modifier
                            </button>
                            <form method="POST" action="{{ route('app.admin.departements.destroy', $dept) }}"
                                  class="inline"
                                  onsubmit="return confirm('Archiver ce département ?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-ceeac-red hover:underline"
                                        aria-label="Archiver {{ $dept->libelle }}">Archiver</button>
                            </form>
                            @endunless
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-gray-400 text-sm">Aucun département enregistré.</td>
                    </tr>
                    @endforelse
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
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-ceeac-blue-dark">Modifier le département</h3>
                    <button @click="editOpen = false" class="text-gray-400 hover:text-gray-600" aria-label="Fermer">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form method="POST" :action="`{{ url('app/admin/departements') }}/${editDept.id}`"
                      class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Code <span class="text-ceeac-red">*</span></label>
                            <input type="text" name="code" required maxlength="20"
                                   :value="editDept.code"
                                   class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Type <span class="text-ceeac-red">*</span></label>
                            <select name="type" required class="w-full py-2 px-3 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none"
                                    x-effect="$el.value = editDept.type">
                                @foreach ($types as $val => $label)
                                <option value="{{ $val }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Libellé <span class="text-ceeac-red">*</span></label>
                        <input type="text" name="libelle" required
                               :value="editDept.libelle"
                               class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Responsable</label>
                        <select name="responsable_user_id" class="w-full py-2 px-3 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none"
                                x-effect="$el.value = editDept.responsable_user_id ?? ''">
                            <option value="">— Aucun —</option>
                            @foreach ($utilisateurs as $u)
                            <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="actif" id="edit_dept_actif" value="1"
                               x-effect="$el.checked = editDept.actif"
                               class="rounded border-gray-300 text-ceeac-blue focus:ring-ceeac-blue">
                        <label for="edit_dept_actif" class="text-sm text-gray-700">Département actif</label>
                    </div>
                    <div class="flex gap-3 justify-end pt-2 border-t border-gray-100">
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
