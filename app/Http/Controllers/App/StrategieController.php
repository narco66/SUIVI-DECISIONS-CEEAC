<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\CadreStrategique;
use App\Models\IndicateurStrategique;
use App\Models\ObjectifStrategique;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Contrôleur Stratégie — Module SUIVI STRATÉGIQUE NATIONAL/RÉGIONAL.
 * Gestion des cadres de résultats RBM et de leurs objectifs.
 */
class StrategieController extends Controller
{
    /** Liste des cadres stratégiques actifs */
    public function index(): View
    {
        $cadres = CadreStrategique::actif()
            ->withCount('objectifs')
            ->with(['objectifs' => fn ($q) => $q->racines()->with('indicateurs')])
            ->orderBy('annee_debut', 'desc')
            ->get();

        return view('app.strategie.index', compact('cadres'));
    }

    /** Détail d'un cadre : arbre des objectifs + indicateurs + décisions liées */
    public function show(CadreStrategique $cadre): View
    {
        $objectifsRacines = $cadre->objectifs()
            ->racines()
            ->with([
                'indicateurs',
                'enfants' => fn ($q) => $q->with([
                    'indicateurs',
                    'enfants' => fn ($q2) => $q2->with('indicateurs'),
                ]),
            ])
            ->get();

        return view('app.strategie.show', compact('cadre', 'objectifsRacines'));
    }

    /** Créer un objectif stratégique dans un cadre */
    public function storeObjectif(Request $request, CadreStrategique $cadre): RedirectResponse
    {
        abort_unless(auth()->user()->hasRole(['admin', 'secretaire_general']), 403);

        $validated = $request->validate([
            'code'        => ['required', 'string', 'max:30', 'unique:objectifs_strategiques,code'],
            'libelle'     => ['required', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:2000'],
            'niveau'      => ['required', 'in:impact,effet,produit,activite,sous_activite'],
            'parent_id'   => ['nullable', 'exists:objectifs_strategiques,id'],
            'ordre'       => ['nullable', 'integer', 'min:0'],
        ]);

        $objectif = ObjectifStrategique::create([
            ...$validated,
            'cadre_id' => $cadre->id,
            'actif'    => true,
            'ordre'    => $validated['ordre'] ?? 0,
        ]);

        AuditLog::journal(
            action: 'create',
            entite: $objectif,
            newValues: $objectif->only(['code', 'libelle', 'niveau']),
            description: "Création de l'objectif stratégique « {$objectif->libelle} » ({$objectif->code})",
            tags: ['strategie', 'objectif', 'creation'],
        );

        return back()->with('success', "Objectif « {$objectif->code} » créé avec succès.");
    }

    /** Modifier un objectif stratégique */
    public function updateObjectif(Request $request, ObjectifStrategique $objectif): RedirectResponse
    {
        abort_unless(auth()->user()->hasRole(['admin', 'secretaire_general']), 403);

        $validated = $request->validate([
            'code'        => ['required', 'string', 'max:30', "unique:objectifs_strategiques,code,{$objectif->id}"],
            'libelle'     => ['required', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:2000'],
            'niveau'      => ['required', 'in:impact,effet,produit,activite,sous_activite'],
            'parent_id'   => ['nullable', 'exists:objectifs_strategiques,id'],
            'ordre'       => ['nullable', 'integer', 'min:0'],
            'actif'       => ['boolean'],
        ]);

        $objectif->update($validated + ['actif' => $request->boolean('actif', true)]);

        AuditLog::journal(
            action: 'update',
            entite: $objectif,
            description: "Modification de l'objectif stratégique « {$objectif->code} »",
            tags: ['strategie', 'objectif', 'modification'],
        );

        return back()->with('success', "Objectif « {$objectif->code} » mis à jour.");
    }

    /** Archiver (soft-delete) un objectif stratégique */
    public function destroyObjectif(ObjectifStrategique $objectif): RedirectResponse
    {
        abort_unless(auth()->user()->hasRole(['admin', 'secretaire_general']), 403);

        $objectif->delete();

        return back()->with('success', "Objectif « {$objectif->code} » archivé.");
    }

    /** Créer un indicateur sur un objectif */
    public function storeIndicateur(Request $request, ObjectifStrategique $objectif): RedirectResponse
    {
        abort_unless(auth()->user()->hasRole(['admin', 'secretaire_general']), 403);

        $validated = $request->validate([
            'code'               => ['required', 'string', 'max:30', 'unique:indicateurs_strategiques,code'],
            'libelle'            => ['required', 'string', 'max:500'],
            'description'        => ['nullable', 'string', 'max:2000'],
            'unite'              => ['nullable', 'string', 'max:100'],
            'baseline_valeur'    => ['nullable', 'numeric'],
            'baseline_annee'     => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'frequence'          => ['required', 'in:mensuelle,trimestrielle,semestrielle,annuelle'],
            'source_verification'=> ['nullable', 'string', 'max:500'],
            'methode_collecte'   => ['nullable', 'string', 'max:2000'],
            'responsable_id'     => ['nullable', 'exists:users,id'],
        ]);

        $indicateur = IndicateurStrategique::create([
            ...$validated,
            'objectif_id' => $objectif->id,
            'actif'       => true,
        ]);

        AuditLog::journal(
            action: 'create',
            entite: $indicateur,
            newValues: $indicateur->only(['code', 'libelle', 'frequence']),
            description: "Création de l'indicateur stratégique « {$indicateur->code} »",
            tags: ['strategie', 'indicateur', 'creation'],
        );

        return back()->with('success', "Indicateur « {$indicateur->code} » créé avec succès.");
    }
}
