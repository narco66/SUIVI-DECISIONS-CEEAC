<?php

namespace App\Http\Requests\Action;

use Illuminate\Foundation\Http\FormRequest;

class UpdateActionRequest extends FormRequest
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
            'date_fin_reelle'     => ['nullable', 'date'],
            'statut'              => ['required', 'in:planifiee,en_cours,terminee,en_retard,annulee'],
            'taux_avancement'     => ['required', 'numeric', 'min:0', 'max:100'],
            'priorite'            => ['required', 'in:haute,normale,basse'],
            'budget_previsionnel' => ['nullable', 'numeric', 'min:0'],
            'observations'        => ['nullable', 'string', 'max:2000'],
        ];
    }
}
