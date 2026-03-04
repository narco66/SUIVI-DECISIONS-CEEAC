<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CadreStrategique;
use App\Models\Decision;
use Illuminate\Http\JsonResponse;

/**
 * Contrôleur API Gantt
 * Retourne les données au format Frappe Gantt pour la visualisation des plannings.
 */
class GanttController extends Controller
{
    /**
     * Gantt opérationnel : actions d'une décision.
     * Format Frappe Gantt : [{ id, name, start, end, progress, custom_class }]
     */
    public function decisionGantt(Decision $decision): JsonResponse
    {
        $decision->load('actions.direction');

        $tasks = $decision->actions
            ->filter(fn ($a) => $a->date_debut && $a->date_fin_prevue)
            ->map(fn ($action) => [
                'id'           => (string) $action->id,
                'name'         => $action->titre,
                'start'        => $action->date_debut->format('Y-m-d'),
                'end'          => $action->date_fin_prevue->format('Y-m-d'),
                'progress'     => (int) $action->taux_avancement,
                'custom_class' => 'gantt-' . ($action->statut_couleur ?? 'gray'),
            ])
            ->values();

        return response()->json($tasks);
    }

    /**
     * Gantt stratégique : décisions liées à un cadre stratégique.
     * Regroupe les actions de toutes les décisions reliées aux objectifs du cadre.
     */
    public function strategiqueGantt(CadreStrategique $cadre): JsonResponse
    {
        $decisions = Decision::whereHas(
            'objectifsStrategiques',
            fn ($q) => $q->where('cadre_id', $cadre->id)
        )
        ->with(['actions' => fn ($q) => $q->whereNotNull('date_debut')->whereNotNull('date_fin_prevue')])
        ->get();

        $tasks = [];
        foreach ($decisions as $decision) {
            foreach ($decision->actions as $action) {
                $tasks[] = [
                    'id'           => "a{$action->id}",
                    'name'         => "[{$decision->numero_reference}] {$action->titre}",
                    'start'        => $action->date_debut->format('Y-m-d'),
                    'end'          => $action->date_fin_prevue->format('Y-m-d'),
                    'progress'     => (int) $action->taux_avancement,
                    'custom_class' => 'gantt-' . ($action->statut_couleur ?? 'gray'),
                ];
            }
        }

        return response()->json($tasks);
    }
}
