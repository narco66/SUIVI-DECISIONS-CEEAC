<?php

namespace App\Http\Requests\Decision;

use Illuminate\Foundation\Http\FormRequest;

class StoreDecisionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\Decision::class);
    }

    public function rules(): array
    {
        return [
            'titre'              => ['required', 'string', 'max:500'],
            'objet'              => ['nullable', 'string', 'max:2000'],
            'contenu'            => ['nullable', 'string'],
            'instance_id'        => ['required', 'exists:instances,id'],
            'type_acte_id'       => ['required', 'exists:types_actes,id'],
            'date_adoption'      => ['required', 'date', 'before_or_equal:today'],
            'date_publication'   => ['nullable', 'date'],
            'date_echeance'      => ['nullable', 'date', 'after:date_adoption'],
            'session_reference'  => ['nullable', 'string', 'max:150'],
            'lieu_adoption'      => ['nullable', 'string', 'max:200'],
            'priorite'           => ['required', 'in:basse,normale,haute,urgente'],
            'direction_pilote_id'=> ['nullable', 'exists:directions,id'],
            'commissaire_id'     => ['nullable', 'exists:users,id'],
            'confidentiel'       => ['boolean'],
            'langue'             => ['nullable', 'in:fr,en,pt,es'],
            'thematiques'           => ['nullable', 'array'],
            'thematiques.*'         => ['exists:thematiques,id'],
            'departement_ids'       => ['nullable', 'array'],
            'departement_ids.*'     => ['exists:departements,id'],
            'directions'            => ['nullable', 'array'],
            'directions.*'          => ['exists:directions,id'],
            'direction_dept_map'    => ['nullable', 'array'],
            'direction_dept_map.*'  => ['nullable', 'exists:departements,id'],
            'scan'                  => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ];
    }

    public function attributes(): array
    {
        return [
            'titre'               => 'titre de la décision',
            'instance_id'         => 'instance',
            'type_acte_id'        => 'type d\'acte',
            'date_adoption'       => 'date d\'adoption',
            'date_echeance'       => 'date d\'échéance',
            'direction_pilote_id' => 'direction pilote',
        ];
    }

    public function messages(): array
    {
        return [
            'date_adoption.before_or_equal' => 'La date d\'adoption ne peut pas être dans le futur.',
            'date_echeance.after'            => 'La date d\'échéance doit être postérieure à la date d\'adoption.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'confidentiel' => $this->boolean('confidentiel'),
        ]);
    }
}
