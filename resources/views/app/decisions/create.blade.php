@extends('layouts.app')

@section('title', 'Nouvelle décision')

@section('content')
<div class="py-6">
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-5" aria-label="Fil d'Ariane">
        <a href="{{ route('app.decisions.index') }}" class="hover:text-ceeac-blue transition-colors">Décisions</a>
        <svg class="h-4 w-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
        <span class="text-ceeac-blue font-medium">Nouvelle décision</span>
    </nav>

    <div class="card-ceeac">
        <h1 class="text-xl font-black text-ceeac-blue-dark mb-1">Enregistrer une décision</h1>
        <p class="text-gray-500 text-sm mb-6">Tous les champs marqués <span class="text-ceeac-red">*</span> sont obligatoires.</p>

        <form method="POST" action="{{ route('app.decisions.store') }}" enctype="multipart/form-data" novalidate>
            @csrf

            {{-- Erreurs globales --}}
            @if ($errors->any())
            <div class="bg-red-50 border border-ceeac-red rounded-xl p-4 mb-6" role="alert">
                <p class="font-semibold text-ceeac-red text-sm mb-1">Veuillez corriger les erreurs suivantes :</p>
                <ul class="list-disc list-inside text-sm text-ceeac-red space-y-0.5">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            {{-- Section 1 : Identification --}}
            <fieldset class="mb-8">
                <legend class="text-base font-bold text-ceeac-blue-dark mb-4 flex items-center gap-2">
                    <span class="h-6 w-6 rounded bg-ceeac-blue-pale text-ceeac-blue text-xs flex items-center justify-center font-black" aria-hidden="true">1</span>
                    Identification de la décision
                </legend>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    {{-- Titre --}}
                    <div class="md:col-span-2">
                        <label for="titre" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Titre officiel <span class="text-ceeac-red" aria-label="obligatoire">*</span>
                        </label>
                        <input type="text" id="titre" name="titre" value="{{ old('titre') }}"
                               required maxlength="500"
                               class="w-full px-3 py-2 border {{ $errors->has('titre') ? 'border-ceeac-red bg-red-50' : 'border-gray-200' }} rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue focus:border-ceeac-blue outline-none transition-colors"
                               placeholder="Ex : Décision sur la libre circulation des personnes dans l'espace CEEAC"
                               aria-required="true" aria-invalid="{{ $errors->has('titre') ? 'true' : 'false' }}"
                               aria-describedby="{{ $errors->has('titre') ? 'titre-error' : '' }}">
                        @error('titre')
                        <p id="titre-error" class="mt-1 text-xs text-ceeac-red" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Instance --}}
                    <div>
                        <label for="instance_id" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Instance émettrice <span class="text-ceeac-red" aria-label="obligatoire">*</span>
                        </label>
                        <select id="instance_id" name="instance_id" required
                                class="w-full px-3 py-2 border {{ $errors->has('instance_id') ? 'border-ceeac-red bg-red-50' : 'border-gray-200' }} rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none"
                                aria-required="true">
                            <option value="">— Sélectionner une instance —</option>
                            @foreach ($instances as $inst)
                            <option value="{{ $inst->id }}" {{ old('instance_id') == $inst->id ? 'selected' : '' }}>
                                {{ $inst->libelle }}
                            </option>
                            @endforeach
                        </select>
                        @error('instance_id')
                        <p class="mt-1 text-xs text-ceeac-red" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Type d'acte --}}
                    <div>
                        <label for="type_acte_id" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Type d'acte <span class="text-ceeac-red" aria-label="obligatoire">*</span>
                        </label>
                        <select id="type_acte_id" name="type_acte_id" required
                                class="w-full px-3 py-2 border {{ $errors->has('type_acte_id') ? 'border-ceeac-red bg-red-50' : 'border-gray-200' }} rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none"
                                aria-required="true">
                            <option value="">— Sélectionner un type —</option>
                            @foreach ($typesActes as $type)
                            <option value="{{ $type->id }}" {{ old('type_acte_id') == $type->id ? 'selected' : '' }}>
                                {{ $type->libelle }}
                            </option>
                            @endforeach
                        </select>
                        @error('type_acte_id')
                        <p class="mt-1 text-xs text-ceeac-red" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Objet --}}
                    <div class="md:col-span-2">
                        <label for="objet" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Objet / Résumé exécutif
                        </label>
                        <textarea id="objet" name="objet" rows="3" maxlength="2000"
                                  class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue focus:border-ceeac-blue outline-none transition-colors resize-y"
                                  placeholder="Résumé de la décision en 2-3 phrases…">{{ old('objet') }}</textarea>
                        @error('objet')
                        <p class="mt-1 text-xs text-ceeac-red" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </fieldset>

            {{-- Section 2 : Dates & session --}}
            <fieldset class="mb-8">
                <legend class="text-base font-bold text-ceeac-blue-dark mb-4 flex items-center gap-2">
                    <span class="h-6 w-6 rounded bg-ceeac-blue-pale text-ceeac-blue text-xs flex items-center justify-center font-black" aria-hidden="true">2</span>
                    Dates & session
                </legend>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="date_adoption" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Date d'adoption <span class="text-ceeac-red" aria-label="obligatoire">*</span>
                        </label>
                        <input type="date" id="date_adoption" name="date_adoption"
                               value="{{ old('date_adoption') }}" required
                               max="{{ date('Y-m-d') }}"
                               class="w-full px-3 py-2 border {{ $errors->has('date_adoption') ? 'border-ceeac-red' : 'border-gray-200' }} rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none"
                               aria-required="true">
                        @error('date_adoption')
                        <p class="mt-1 text-xs text-ceeac-red" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="date_publication" class="block text-sm font-semibold text-gray-700 mb-1.5">Date de publication</label>
                        <input type="date" id="date_publication" name="date_publication"
                               value="{{ old('date_publication') }}"
                               class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                    </div>
                    <div>
                        <label for="date_echeance" class="block text-sm font-semibold text-gray-700 mb-1.5">Échéance de mise en œuvre</label>
                        <input type="date" id="date_echeance" name="date_echeance"
                               value="{{ old('date_echeance') }}"
                               class="w-full px-3 py-2 border {{ $errors->has('date_echeance') ? 'border-ceeac-red' : 'border-gray-200' }} rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                        @error('date_echeance')
                        <p class="mt-1 text-xs text-ceeac-red" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="session_reference" class="block text-sm font-semibold text-gray-700 mb-1.5">Référence de session</label>
                        <input type="text" id="session_reference" name="session_reference"
                               value="{{ old('session_reference') }}" maxlength="150"
                               placeholder="Ex : 21ème Sommet des Chefs d'État"
                               class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="lieu_adoption" class="block text-sm font-semibold text-gray-700 mb-1.5">Lieu d'adoption</label>
                        <input type="text" id="lieu_adoption" name="lieu_adoption"
                               value="{{ old('lieu_adoption') }}" maxlength="200"
                               placeholder="Ex : Luanda, Angola"
                               class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                    </div>
                </div>
            </fieldset>

            {{-- Section 3 : Responsabilités --}}
            <fieldset class="mb-8">
                <legend class="text-base font-bold text-ceeac-blue-dark mb-4 flex items-center gap-2">
                    <span class="h-6 w-6 rounded bg-ceeac-blue-pale text-ceeac-blue text-xs flex items-center justify-center font-black" aria-hidden="true">3</span>
                    Responsabilités & priorité
                </legend>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="direction_pilote_id" class="block text-sm font-semibold text-gray-700 mb-1.5">Direction pilote</label>
                        <select id="direction_pilote_id" name="direction_pilote_id"
                                class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                            <option value="">— Sélectionner —</option>
                            @foreach ($directions as $dir)
                            <option value="{{ $dir->id }}" {{ old('direction_pilote_id') == $dir->id ? 'selected' : '' }}>
                                {{ $dir->sigle ? "[{$dir->sigle}] " : '' }}{{ $dir->libelle }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="commissaire_id" class="block text-sm font-semibold text-gray-700 mb-1.5">Commissaire responsable</label>
                        <select id="commissaire_id" name="commissaire_id"
                                class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                            <option value="">— Sélectionner —</option>
                            @foreach ($commissaires as $comm)
                            <option value="{{ $comm->id }}" {{ old('commissaire_id') == $comm->id ? 'selected' : '' }}>
                                {{ $comm->nom_complet }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="priorite" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Priorité <span class="text-ceeac-red" aria-label="obligatoire">*</span>
                        </label>
                        <select id="priorite" name="priorite" required
                                class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                            @foreach ($priorites as $val => $label)
                            <option value="{{ $val }}" {{ old('priorite', 'normale') === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </fieldset>

            {{-- Section 4 : Classification thématique --}}
            <fieldset class="mb-8">
                <legend class="text-base font-bold text-ceeac-blue-dark mb-4 flex items-center gap-2">
                    <span class="h-6 w-6 rounded bg-ceeac-blue-pale text-ceeac-blue text-xs flex items-center justify-center font-black" aria-hidden="true">4</span>
                    Classification thématique
                </legend>
                <div>
                    <p class="text-sm font-semibold text-gray-700 mb-2">Thématiques</p>
                    <div class="border border-gray-200 rounded-lg p-3 space-y-2 max-h-44 overflow-y-auto bg-gray-50">
                        @foreach ($thematiques as $th)
                        <label class="flex items-center gap-2 cursor-pointer hover:bg-white p-1.5 rounded transition-colors">
                            <input type="checkbox" name="thematiques[]" value="{{ $th->id }}"
                                   {{ in_array($th->id, old('thematiques', [])) ? 'checked' : '' }}
                                   class="h-4 w-4 rounded border-gray-300 text-ceeac-blue focus:ring-ceeac-blue">
                            <span class="text-sm text-gray-700">{{ $th->libelle }}</span>
                            <span class="ml-auto h-2.5 w-2.5 rounded-full flex-shrink-0" style="background-color: {{ $th->couleur }}"></span>
                        </label>
                        @endforeach
                    </div>
                </div>
            </fieldset>

            {{-- Section 4b : Périmètre organisationnel (départements + directions en cascade) --}}
            @if ($departements->isNotEmpty())
            <fieldset class="mb-8"
                      x-data="{
                          selectedDepts: {{ json_encode(old('departement_ids', [])) }},
                          directionsByDept: @js($departements->mapWithKeys(fn($d) => [$d->id => $d->directions->map(fn($dir) => ['id' => $dir->id, 'libelle' => $dir->libelle, 'sigle' => $dir->sigle])])),
                          selectedDirections: {{ json_encode(old('directions', [])) }},
                          dirDeptMap: {{ json_encode(old('direction_dept_map', [])) }},
                          toggleDept(deptId) {
                              if (this.selectedDepts.includes(deptId)) {
                                  this.selectedDepts = this.selectedDepts.filter(d => d !== deptId);
                                  // Retirer les directions de ce département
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
                    <span class="h-6 w-6 rounded bg-ceeac-blue-pale text-ceeac-blue text-xs flex items-center justify-center font-black" aria-hidden="true">4b</span>
                    Périmètre organisationnel
                </legend>
                <p class="text-xs text-gray-500 mb-4">Sélectionnez d'abord les départements concernés, puis les directions rattachées.</p>

                {{-- Départements --}}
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

                {{-- Directions en cascade --}}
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
                                        {{-- Hidden input pour le map dir→dept --}}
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
            {{-- Fallback : pas de départements → select simple des directions --}}
            <fieldset class="mb-8">
                <legend class="text-base font-bold text-ceeac-blue-dark mb-4 flex items-center gap-2">
                    <span class="h-6 w-6 rounded bg-ceeac-blue-pale text-ceeac-blue text-xs flex items-center justify-center font-black" aria-hidden="true">4b</span>
                    Directions impliquées
                </legend>
                <div class="border border-gray-200 rounded-lg p-3 space-y-2 max-h-44 overflow-y-auto bg-gray-50">
                    @foreach ($directions as $dir)
                    <label class="flex items-center gap-2 cursor-pointer hover:bg-white p-1.5 rounded transition-colors">
                        <input type="checkbox" name="directions[]" value="{{ $dir->id }}"
                               {{ in_array($dir->id, old('directions', [])) ? 'checked' : '' }}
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
                    <span class="h-6 w-6 rounded bg-ceeac-blue-pale text-ceeac-blue text-xs flex items-center justify-center font-black" aria-hidden="true">5</span>
                    Scan du document signé
                </legend>
                <div>
                    <label for="scan" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Fichier scanné <span class="text-gray-400 font-normal">(PDF, JPG ou PNG — 10 Mo max)</span>
                    </label>
                    <input type="file" id="scan" name="scan"
                           accept=".pdf,.jpg,.jpeg,.png"
                           class="w-full text-sm text-gray-600 border {{ $errors->has('scan') ? 'border-ceeac-red bg-red-50' : 'border-gray-200' }} rounded-lg cursor-pointer bg-gray-50 file:mr-4 file:py-2 file:px-4 file:rounded-l-lg file:border-0 file:text-sm file:font-semibold file:bg-ceeac-blue file:text-white hover:file:bg-ceeac-blue-dark transition-colors">
                    @error('scan')
                    <p class="mt-1 text-xs text-ceeac-red" role="alert">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-400 mt-1">Le scan est facultatif et peut être ajouté après la création.</p>
                </div>
            </fieldset>

            {{-- Section 6 : Options --}}
            <fieldset class="mb-8">
                <legend class="text-base font-bold text-ceeac-blue-dark mb-4 flex items-center gap-2">
                    <span class="h-6 w-6 rounded bg-ceeac-blue-pale text-ceeac-blue text-xs flex items-center justify-center font-black" aria-hidden="true">6</span>
                    Options
                </legend>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" name="confidentiel" value="1"
                               {{ old('confidentiel') ? 'checked' : '' }}
                               class="mt-0.5 h-4 w-4 rounded border-gray-300 text-ceeac-blue focus:ring-ceeac-blue">
                        <div>
                            <span class="text-sm font-semibold text-gray-700">Décision confidentielle</span>
                            <p class="text-xs text-gray-400 mt-0.5">Visible uniquement par les rôles de direction et supérieurs</p>
                        </div>
                    </label>
                    <div>
                        <label for="langue" class="block text-sm font-semibold text-gray-700 mb-1.5">Langue</label>
                        <select id="langue" name="langue"
                                class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-ceeac-blue outline-none">
                            <option value="fr" {{ old('langue', 'fr') === 'fr' ? 'selected' : '' }}>Français</option>
                            <option value="en" {{ old('langue') === 'en' ? 'selected' : '' }}>English</option>
                            <option value="pt" {{ old('langue') === 'pt' ? 'selected' : '' }}>Português</option>
                            <option value="es" {{ old('langue') === 'es' ? 'selected' : '' }}>Español</option>
                        </select>
                    </div>
                </div>
            </fieldset>

            {{-- Boutons d'action --}}
            <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="{{ route('app.decisions.index') }}"
                   class="btn-ceeac-outline order-2 sm:order-1">
                    Annuler
                </a>
                <button type="submit"
                        class="btn-ceeac-primary order-1 sm:order-2">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Enregistrer la décision
                </button>
            </div>
        </form>
    </div>

</div>
</div>
@endsection
