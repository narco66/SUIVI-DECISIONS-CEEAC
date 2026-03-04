<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Departement;
use Illuminate\Http\JsonResponse;

class DepartementController extends Controller
{
    /**
     * Retourne les directions actives d'un département.
     * Utilisé par les selects en cascade dans create/edit décisions.
     */
    public function directions(Departement $departement): JsonResponse
    {
        $directions = $departement->directions()
            ->where('actif', true)
            ->orderBy('libelle')
            ->get(['id', 'libelle', 'sigle', 'code']);

        return response()->json($directions);
    }
}
