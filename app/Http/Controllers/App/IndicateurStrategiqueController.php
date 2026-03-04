<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\CibleIndicateur;
use App\Models\IndicateurStrategique;
use App\Models\RealisationIndicateur;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Contrôleur IndicateurStrategique
 * Gestion des KPI pluriannuels : cibles, réalisations, preuves, RAG.
 */
class IndicateurStrategiqueController extends Controller
{
    /** Fiche détail d'un indicateur : cibles + réalisations */
    public function show(IndicateurStrategique $indicateur): View
    {
        $indicateur->load([
            'objectif.cadre',
            'responsable',
            'cibles',
            'realisations.saisiePar',
        ]);

        return view('app.strategie.indicateur_show', compact('indicateur'));
    }

    /** Créer ou mettre à jour une cible annuelle */
    public function storeCible(Request $request, IndicateurStrategique $indicateur): RedirectResponse
    {
        abort_unless(auth()->user()->hasRole(['admin', 'secretaire_general']), 403);

        $validated = $request->validate([
            'annee'        => ['required', 'integer', 'min:2020', 'max:2050'],
            'valeur_cible' => ['required', 'numeric', 'min:0'],
            'note'         => ['nullable', 'string', 'max:1000'],
        ]);

        CibleIndicateur::updateOrCreate(
            ['indicateur_id' => $indicateur->id, 'annee' => $validated['annee']],
            ['valeur_cible' => $validated['valeur_cible'], 'note' => $validated['note'] ?? null]
        );

        return back()->with('success', "Cible {$validated['annee']} définie : {$validated['valeur_cible']} {$indicateur->unite}.");
    }

    /** Saisir une réalisation (avec upload de preuve optionnel) */
    public function storeMesure(Request $request, IndicateurStrategique $indicateur): RedirectResponse
    {
        $validated = $request->validate([
            'annee'          => ['required', 'integer', 'min:2020', 'max:2050'],
            'trimestre'      => ['nullable', 'integer', 'min:1', 'max:4'],
            'valeur_realisee'=> ['required', 'numeric'],
            'observation'    => ['nullable', 'string', 'max:2000'],
            'preuve'         => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $preuvePath = null;
        $preuveOriginalName = null;

        if ($request->hasFile('preuve')) {
            $file = $request->file('preuve');
            $preuvePath = Storage::disk('private')->putFile('preuves/indicateurs', $file);
            $preuveOriginalName = $file->getClientOriginalName();
        }

        // Auto-calculer RAG si cible disponible
        $ragStatut = null;
        $cible = CibleIndicateur::where('indicateur_id', $indicateur->id)
            ->where('annee', $validated['annee'])
            ->first();

        if ($cible && $cible->valeur_cible > 0) {
            $ragStatut = RealisationIndicateur::calculerRag(
                (float) $validated['valeur_realisee'],
                (float) $cible->valeur_cible
            );
        }

        RealisationIndicateur::create([
            'indicateur_id'      => $indicateur->id,
            'annee'              => $validated['annee'],
            'trimestre'          => $validated['trimestre'] ?? null,
            'valeur_realisee'    => $validated['valeur_realisee'],
            'rag_statut'         => $ragStatut,
            'observation'        => $validated['observation'] ?? null,
            'preuve_path'        => $preuvePath,
            'preuve_original_name' => $preuveOriginalName,
            'saisie_par'         => auth()->id(),
            'saisie_le'          => now(),
        ]);

        return back()->with('success', "Réalisation saisie : {$validated['valeur_realisee']} {$indicateur->unite}"
            . ($ragStatut ? " — RAG : {$ragStatut}" : '.'));
    }

    /** Télécharger la preuve d'une réalisation (stockée hors webroot) */
    public function downloadPreuve(RealisationIndicateur $realisation): StreamedResponse
    {
        abort_unless($realisation->preuve_path && Storage::disk('private')->exists($realisation->preuve_path), 404);

        return Storage::disk('private')->download(
            $realisation->preuve_path,
            $realisation->preuve_original_name ?? 'preuve'
        );
    }
}
