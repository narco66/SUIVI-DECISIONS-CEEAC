<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Action;
use App\Models\AuditLog;
use App\Models\Indicateur;
use App\Models\MesureIndicateur;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class IndicateurController extends Controller
{
    /**
     * Crée un indicateur SMART pour une action.
     */
    public function store(Request $request, Action $action): RedirectResponse
    {
        $this->authorize('update', $action);

        $validated = $request->validate([
            'titre'            => ['required', 'string', 'max:300'],
            'description'      => ['nullable', 'string', 'max:2000'],
            'unite'            => ['nullable', 'string', 'max:100'],
            'baseline'         => ['required', 'numeric'],
            'cible'            => ['required', 'numeric'],
            'type'             => ['required', 'in:quantitatif,qualitatif'],
            'frequence_mesure' => ['required', 'in:mensuelle,trimestrielle,semestrielle,annuelle'],
        ]);

        $validated['action_id']  = $action->id;
        $validated['created_by'] = $request->user()->id;

        $indicateur = Indicateur::create($validated);

        AuditLog::journal(
            action: 'create',
            entite: $indicateur,
            newValues: $validated,
            description: "Indicateur RBM créé : « {$indicateur->titre} »",
        );

        return back()->with('success', "Indicateur « {$indicateur->titre} » ajouté.");
    }

    /**
     * Supprime un indicateur (RG05 : soft delete logique via update actif=false).
     */
    public function destroy(Indicateur $indicateur): RedirectResponse
    {
        $this->authorize('update', $indicateur->action);

        $indicateur->update(['actif' => false]);

        return back()->with('success', 'Indicateur désactivé.');
    }

    /**
     * Enregistre une mesure périodique d'un indicateur.
     */
    public function mesurer(Request $request, Indicateur $indicateur): RedirectResponse
    {
        $this->authorize('update', $indicateur->action);

        $validated = $request->validate([
            'valeur'      => ['required', 'numeric'],
            'date_mesure' => ['required', 'date'],
            'commentaire' => ['nullable', 'string', 'max:1000'],
        ]);

        MesureIndicateur::create([
            ...$validated,
            'indicateur_id' => $indicateur->id,
            'mesure_par'    => $request->user()->id,
        ]);

        $indicateur->update(['valeur_actuelle' => $validated['valeur']]);

        AuditLog::journal(
            action: 'mesure',
            entite: $indicateur,
            newValues: $validated,
            description: "Mesure enregistrée : {$validated['valeur']} {$indicateur->unite}",
        );

        return back()->with('success', 'Mesure enregistrée avec succès.');
    }
}
