@extends('layouts.app')

@section('title', 'Modifier — ' . $decision->numero_reference)

@section('content')
<div class="py-6">
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-5" aria-label="Fil d'Ariane">
        <a href="{{ route('app.decisions.index') }}" class="hover:text-ceeac-blue transition-colors">Décisions</a>
        <svg class="h-4 w-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <a href="{{ route('app.decisions.show', $decision) }}" class="hover:text-ceeac-blue transition-colors font-mono text-xs">{{ $decision->numero_reference }}</a>
        <svg class="h-4 w-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-ceeac-blue font-medium">Modifier</span>
    </nav>

    @if (! $decision->est_modifiable)
    <div class="bg-yellow-50 border border-ceeac-yellow rounded-xl p-4 mb-5 flex items-start gap-3" role="alert">
        <svg class="h-5 w-5 text-ceeac-yellow flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        </svg>
        <div>
            <p class="font-semibold text-yellow-800 text-sm">Décision en lecture seule</p>
            <p class="text-yellow-700 text-xs mt-0.5">Cette décision est au statut <strong>{{ $decision->statut_label }}</strong> et ne peut plus être modifiée librement.</p>
        </div>
    </div>
    @endif

    <div class="card-ceeac">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h1 class="text-xl font-black text-ceeac-blue-dark">Modifier la décision</h1>
                <p class="text-gray-500 text-sm">{{ $decision->numero_reference }} — {{ $decision->statut_label }}</p>
            </div>
        </div>

        <form method="POST" action="{{ route('app.decisions.update', $decision) }}" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')

            @if ($errors->any())
            <div class="bg-red-50 border border-ceeac-red rounded-xl p-4 mb-6" role="alert">
                <p class="font-semibold text-ceeac-red text-sm mb-1">Veuillez corriger les erreurs suivantes :</p>
                <ul class="list-disc list-inside text-sm text-ceeac-red space-y-0.5">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
            @endif

            {{-- Section 1 : Identification --}}
            <fieldset class="mb-8">
                <legend class="text-base font-bold text-ceeac-blue-dark mb-4 flex items-center gap-2">
                    <span class="h-6 w-6 rounded bg-ceeac-blue-pale text-ceeac-blue text-xs flex items-center justify-center font-black">1</span>
                    Identification
                </legend>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label for="titre" class="block text-sm font-semibold text-gray-700 mb-1.5">Titre officiel <span class="text-ceeac-red">*</span></label>
                        <input type="text" id="titre" name="titre" value="{{ old('titre', $decision->titre) }}" required maxlength="500"
                               class="w-full px-3 py-2 border {{ $errors->has('titre') ? 'border-ceeac-red bg-red-50' : 'border-gray-200' }} rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                        @error('titre')<p class="mt-1 text-xs text-ceeac-red">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="instance_id" class="block text-sm font-semibold text-gray-700 mb-1.5">Instance <span class="text-ceeac-red">*</span></label>
                        <select id="instance_id" name="instance_id" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                            <option value="">— Sélectionner —</option>
                            @foreach ($instances as $inst)
                            <option value="{{ $inst->id }}" {{ old('instance_id', $decision->instance_id) == $inst->id ? 'selected' : '' }}>{{ $inst->libelle }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="type_acte_id" class="block text-sm font-semibold text-gray-700 mb-1.5">Type d'acte <span class="text-ceeac-red">*</span></label>
                        <select id="type_acte_id" name="type_acte_id" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                            @foreach ($typesActes as $type)
                            <option value="{{ $type->id }}" {{ old('type_acte_id', $decision->type_acte_id) == $type->id ? 'selected' : '' }}>{{ $type->libelle }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label for="objet" class="block text-sm font-semibold text-gray-700 mb-1.5">Objet / Résumé</label>
                        <textarea id="objet" name="objet" rows="3" maxlength="2000"
                                  class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none resize-y">{{ old('objet', $decision->objet) }}</textarea>
                    </div>
                </div>
            </fieldset>

            {{-- Section 2 : Dates --}}
            <fieldset class="mb-8">
                <legend class="text-base font-bold text-ceeac-blue-dark mb-4 flex items-center gap-2">
                    <span class="h-6 w-6 rounded bg-ceeac-blue-pale text-ceeac-blue text-xs flex items-center justify-center font-black">2</span>
                    Dates
                </legend>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="date_adoption" class="block text-sm font-semibold text-gray-700 mb-1.5">Date d'adoption <span class="text-ceeac-red">*</span></label>
                        <input type="date" id="date_adoption" name="date_adoption"
                               value="{{ old('date_adoption', $decision->date_adoption?->format('Y-m-d')) }}" required
                               max="{{ date('Y-m-d') }}"
                               class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                    </div>
                    <div>
                        <label for="date_publication" class="block text-sm font-semibold text-gray-700 mb-1.5">Date de publication</label>
                        <input type="date" id="date_publication" name="date_publication"
                               value="{{ old('date_publication', $decision->date_publication?->format('Y-m-d')) }}"
                               class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                    </div>
                    <div>
                        <label for="date_echeance" class="block text-sm font-semibold text-gray-700 mb-1.5">Échéance</label>
                        <input type="date" id="date_echeance" name="date_echeance"
                               value="{{ old('date_echeance', $decision->date_echeance?->format('Y-m-d')) }}"
                               class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                    </div>
                </div>
            </fieldset>

            {{-- Section 3 : Responsabilités --}}
            <fieldset class="mb-8">
                <legend class="text-base font-bold text-ceeac-blue-dark mb-4 flex items-center gap-2">
                    <span class="h-6 w-6 rounded bg-ceeac-blue-pale text-ceeac-blue text-xs flex items-center justify-center font-black">3</span>
                    Responsabilités
                </legend>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="direction_pilote_id" class="block text-sm font-semibold text-gray-700 mb-1.5">Direction pilote</label>
                        <select id="direction_pilote_id" name="direction_pilote_id" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                            <option value="">— Sélectionner —</option>
                            @foreach ($directions as $dir)
                            <option value="{{ $dir->id }}" {{ old('direction_pilote_id', $decision->direction_pilote_id) == $dir->id ? 'selected' : '' }}>{{ $dir->sigle ?? $dir->libelle }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="commissaire_id" class="block text-sm font-semibold text-gray-700 mb-1.5">Commissaire</label>
                        <select id="commissaire_id" name="commissaire_id" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                            <option value="">— Sélectionner —</option>
                            @foreach ($commissaires as $comm)
                            <option value="{{ $comm->id }}" {{ old('commissaire_id', $decision->commissaire_id) == $comm->id ? 'selected' : '' }}>{{ $comm->nom_complet }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="priorite" class="block text-sm font-semibold text-gray-700 mb-1.5">Priorité <span class="text-ceeac-red">*</span></label>
                        <select id="priorite" name="priorite" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                            @foreach ($priorites as $val => $label)
                            <option value="{{ $val }}" {{ old('priorite', $decision->priorite) === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </fieldset>

            {{-- Section 4 : Classification thématique --}}
            <fieldset class="mb-8">
                <legend class="text-base font-bold text-ceeac-blue-dark mb-4 flex items-center gap-2">
                    <span class="h-6 w-6 rounded bg-ceeac-blue-pale text-ceeac-blue text-xs flex items-center justify-center font-black">4</span>
                    Classification thématique
                </legend>
                <div>
                    <p class="text-sm font-semibold text-gray-700 mb-2">Thématiques</p>
                    <div class="border border-gray-200 rounded-lg p-3 space-y-2 max-h-44 overflow-y-auto bg-gray-50">
                        @php $selectedThematiques = old('thematiques', $decision->thematiques->pluck('id')->toArray()); @endphp
                        @foreach ($thematiques as $th)
                        <label class="flex items-center gap-2 cursor-pointer hover:bg-white p-1.5 rounded">
                            <input type="checkbox" name="thematiques[]" value="{{ $th->id }}"
                                   {{ in_array($th->id, $selectedThematiques) ? 'checked' : '' }}
                                   class="h-4 w-4 rounded border-gray-300 text-ceeac-blue focus:ring-ceeac-blue">
                            <span class="text-sm text-gray-700">{{ $th->libelle }}</span>
                            <span class="ml-auto h-2.5 w-2.5 rounded-full" style="background-color: {{ $th->couleur }}"></span>
                        </label>
                        @endforeach
                    </div>
                </div>
            </fieldset>

            {{-- Section 4b : Périmètre organisationnel --}}
            @if ($departements->isNotEmpty())
            @php
                $selDeptIds  = old('departement_ids', $decision->departements->pluck('id')->toArray());
                $selDirIds   = old('directions', $decision->directions->pluck('id')->toArray());
                $selDirDeptMap = old('direction_dept_map',
                    $decision->directions->mapWithKeys(fn($d) => [$d->id => $d->pivot->departement_id])->toArray()
                );
            @endphp
            <fieldset class="mb-8"
                      x-data="{
                          selectedDepts: {{ json_encode($selDeptIds) }},
                          directionsByDept: @js($departements->mapWithKeys(fn($d) => [$d->id => $d->directions->map(fn($dir) => ['id' => $dir->id, 'libelle' => $dir->libelle, 'sigle' => $dir->sigle])])),
                          selectedDirections: {{ json_encode($selDirIds) }},
                          dirDeptMap: {{ json_encode($selDirDeptMap) }},
                          toggleDept(deptId) {
                              if (this.selectedDepts.includes(deptId)) {
                                  this.selectedDepts = this.selectedDepts.filter(d => d !== deptId);
                                  const dirs = (this.directionsByDept[deptId] || []).map(d => d.id);
                                  this.selectedDirections = this.selectedDirections.filter(d => !dirs.includes(d));
                              } else {
                                  this.selectedDepts.push(deptId);
                              }
                          },
                          toggleDir(dirId, deptId) {
                              if (this.selectedDirections.includes(dirId)) {
                                  this.selectedDirections = this.selectedDirections.filter(d => d !== dirId);
                                  delete this.dirDeptMap[dirId];
                              } else {
                                  this.selectedDirections.push(dirId);
                                  this.dirDeptMap[dirId] = deptId;
                              }
                          }
                      }">
                <legend class="text-base font-bold text-ceeac-blue-dark mb-4 flex items-center gap-2">
                    <span class="h-6 w-6 rounded bg-ceeac-blue-pale text-ceeac-blue text-xs flex items-center justify-center font-black">4b</span>
                    Périmètre organisationnel
                </legend>

                <div class="mb-4">
                    <p class="text-sm font-semibold text-gray-700 mb-2">Départements concernés</p>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                        @foreach ($departements as $dept)
                        <label class="flex items-center gap-2 cursor-pointer p-2 border rounded-lg hover:border-ceeac-blue transition-colors"
                               :class="selectedDepts.includes({{ $dept->id }}) ? 'border-ceeac-blue bg-ceeac-blue-pale/30' : 'border-gray-200 bg-white'">
                            <input type="checkbox" name="departement_ids[]" value="{{ $dept->id }}"
                                   x-model="selectedDepts"
                                   @change="toggleDept({{ $dept->id }})"
                                   class="h-4 w-4 rounded border-gray-300 text-ceeac-blue focus:ring-ceeac-blue">
                            <span class="text-sm text-gray-700 font-medium">{{ $dept->libelle }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <div x-show="selectedDepts.length > 0" x-transition>
                    <p class="text-sm font-semibold text-gray-700 mb-2">Directions impliquées</p>
                    <template x-for="deptId in selectedDepts" :key="deptId">
                        <div class="mb-3 border border-gray-200 rounded-lg overflow-hidden">
                            <div class="bg-ceeac-silver px-3 py-2">
                                <p class="text-xs font-bold text-ceeac-blue-dark uppercase tracking-wide"
                                   x-text="{{ json_encode($departements->pluck('libelle', 'id')) }}[deptId]"></p>
                            </div>
                            <div class="p-3 space-y-1.5 bg-white">
                                <template x-for="dir in directionsByDept[deptId]" :key="dir.id">
                                    <label class="flex items-center gap-2 cursor-pointer hover:bg-gray-50 p-1.5 rounded transition-colors">
                                        <input type="checkbox" name="directions[]" :value="dir.id"
                                               x-model="selectedDirections"
                                               @change="toggleDir(dir.id, deptId)"
                                               class="h-4 w-4 rounded border-gray-300 text-ceeac-blue focus:ring-ceeac-blue">
                                        <span class="text-sm text-gray-700" x-text="dir.sigle ? `[${dir.sigle}] ${dir.libelle}` : dir.libelle"></span>
                                        <template x-if="selectedDirections.includes(dir.id)">
                                            <input type="hidden" :name="`direction_dept_map[${dir.id}]`" :value="deptId">
                                        </template>
                                    </label>
                                </template>
                                <p x-show="!directionsByDept[deptId] || directionsByDept[deptId].length === 0"
                                   class="text-xs text-gray-400 italic">Aucune direction liée à ce département.</p>
                            </div>
                        </div>
                    </template>
                </div>
            </fieldset>
            @else
            <fieldset class="mb-8">
                <legend class="text-base font-bold text-ceeac-blue-dark mb-4 flex items-center gap-2">
                    <span class="h-6 w-6 rounded bg-ceeac-blue-pale text-ceeac-blue text-xs flex items-center justify-center font-black">4b</span>
                    Directions impliquées
                </legend>
                <div class="border border-gray-200 rounded-lg p-3 space-y-2 max-h-44 overflow-y-auto bg-gray-50">
                    @php $selectedDirections = old('directions', $decision->directions->pluck('id')->toArray()); @endphp
                    @foreach ($directions as $dir)
                    <label class="flex items-center gap-2 cursor-pointer hover:bg-white p-1.5 rounded">
                        <input type="checkbox" name="directions[]" value="{{ $dir->id }}"
                               {{ in_array($dir->id, $selectedDirections) ? 'checked' : '' }}
                               class="h-4 w-4 rounded border-gray-300 text-ceeac-blue focus:ring-ceeac-blue">
                        <span class="text-sm text-gray-700">{{ $dir->sigle ?? $dir->libelle }}</span>
                    </label>
                    @endforeach
                </div>
            </fieldset>
            @endif

            {{-- Section 5 : Scan du document signé --}}
            <fieldset class="mb-8">
                <legend class="text-base font-bold text-ceeac-blue-dark mb-4 flex items-center gap-2">
                    <span class="h-6 w-6 rounded bg-ceeac-blue-pale text-ceeac-blue text-xs flex items-center justify-center font-black">5</span>
                    Scan du document signé
                </legend>
                @if ($decision->has_scan)
                <div class="flex items-center gap-3 p-3 bg-green-50 border border-green-200 rounded-lg mb-3">
                    <svg class="h-5 w-5 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-green-800">Scan actuel</p>
                        <p class="text-xs text-green-700 truncate">{{ $decision->scan_original_name }}</p>
                    </div>
                    <a href="{{ route('app.decisions.scan.download', $decision) }}"
                       class="text-xs text-ceeac-blue hover:underline flex-shrink-0"
                       aria-label="Télécharger le scan actuel">Télécharger</a>
                </div>
                @endif
                <div>
                    <label for="scan" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        {{ $decision->has_scan ? 'Remplacer le scan' : 'Ajouter un scan' }}
                        <span class="text-gray-400 font-normal">(PDF, JPG ou PNG — 10 Mo max)</span>
                    </label>
                    <input type="file" id="scan" name="scan"
                           accept=".pdf,.jpg,.jpeg,.png"
                           class="w-full text-sm text-gray-600 border {{ $errors->has('scan') ? 'border-ceeac-red bg-red-50' : 'border-gray-200' }} rounded-lg cursor-pointer bg-gray-50 file:mr-4 file:py-2 file:px-4 file:rounded-l-lg file:border-0 file:text-sm file:font-semibold file:bg-ceeac-blue file:text-white hover:file:bg-ceeac-blue-dark transition-colors">
                    @error('scan')
                    <p class="mt-1 text-xs text-ceeac-red" role="alert">{{ $message }}</p>
                    @enderror
                </div>
            </fieldset>

            {{-- Section 6 : Options --}}
            <fieldset class="mb-8">
                <legend class="text-base font-bold text-ceeac-blue-dark mb-4 flex items-center gap-2">
                    <span class="h-6 w-6 rounded bg-ceeac-blue-pale text-ceeac-blue text-xs flex items-center justify-center font-black">6</span>
                    Options
                </legend>
                <div class="flex items-start gap-3">
                    <input type="checkbox" id="confidentiel" name="confidentiel" value="1"
                           {{ old('confidentiel', $decision->confidentiel) ? 'checked' : '' }}
                           class="mt-0.5 h-4 w-4 rounded border-gray-300 text-ceeac-blue focus:ring-ceeac-blue">
                    <label for="confidentiel" class="cursor-pointer">
                        <span class="text-sm font-semibold text-gray-700">Décision confidentielle</span>
                        <p class="text-xs text-gray-400 mt-0.5">Visible uniquement par les rôles de direction et supérieurs</p>
                    </label>
                </div>
            </fieldset>

            {{-- Boutons --}}
            <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="{{ route('app.decisions.show', $decision) }}" class="btn-ceeac-outline order-2 sm:order-1">Annuler</a>
                <button type="submit" class="btn-ceeac-primary order-1 sm:order-2">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>

</div>
</div>
@endsection
