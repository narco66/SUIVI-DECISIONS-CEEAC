<?php

namespace App\Http\Requests\Action;

use Illuminate\Foundation\Http\FormRequest;

class StoreActionRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'titre'               => ['required', 'string', 'max:300'],
            'description'         => ['nullable', 'string', 'max:3000'],
            'direction_id'        => ['required', 'exists:directions,id'],
            'responsable_id'      => ['nullable', 'exists:users,id'],
            'date_debut'          => ['required', 'date'],
            'date_fin_prevue'     => ['required', 'date', 'after_or_equal:date_debut'],
            'priorite'            => ['required', 'in:haute,normale,basse'],
            'budget_previsionnel' => ['nullable', 'numeric', 'min:0'],
            'observations'        => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'titre.required'           => 'L\'intitulé de l\'action est obligatoire.',
            'direction_id.required'    => 'La direction responsable est obligatoire.',
            'date_debut.required'      => 'La date de début est obligatoire.',
            'date_fin_prevue.required' => 'L\'échéance prévisionnelle est obligatoire.',
            'date_fin_prevue.after_or_equal' => 'L\'échéance doit être postérieure ou égale à la date de début.',
        ];
    }
}
