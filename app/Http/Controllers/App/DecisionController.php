<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Http\Requests\Decision\StoreDecisionRequest;
use App\Http\Requests\Decision\UpdateDecisionRequest;
use App\Models\Decision;
use App\Models\Departement;
use App\Models\Direction;
use App\Models\Instance;
use App\Models\Thematique;
use App\Models\TypeActe;
use App\Models\User;
use App\Services\DecisionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DecisionController extends Controller
{
    public function __construct(private readonly DecisionService $service)
    {}

    /**
     * Liste des décisions avec filtres.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Decision::class);

        $query = Decision::with(['instance', 'typeActe', 'thematiques', 'directionPilote', 'auteur'])
            ->latest('date_adoption');

        // Filtres
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        if ($request->filled('instance')) {
            $query->where('instance_id', $request->instance);
        }
        if ($request->filled('priorite')) {
            $query->where('priorite', $request->priorite);
        }
        if ($request->filled('recherche')) {
            $terme = '%' . $request->recherche . '%';
            $query->where(function ($q) use ($terme) {
                $q->where('titre', 'like', $terme)
                  ->orWhere('numero_reference', 'like', $terme)
                  ->orWhere('objet', 'like', $terme);
            });
        }
        if ($request->filled('thematique')) {
            $query->whereHas('thematiques', fn ($q) => $q->where('thematiques.id', $request->thematique));
        }
        if ($request->boolean('retard')) {
            $query->enRetard();
        }

        // Confidentialité : masquer aux rôles inférieurs
        if (! auth()->user()->hasRole(['admin', 'president', 'vice_president', 'commissaire', 'cabinet', 'secretaire_general', 'auditeur'])) {
            $query->where('confidentiel', false);
        }

        $decisions   = $query->paginate(15)->withQueryString();
        $instances   = Instance::actif()->get();
        $thematiques = Thematique::actif()->get();
        $statuts     = Decision::STATUTS_LABELS;

        return view('app.decisions.index', compact(
            'decisions', 'instances', 'thematiques', 'statuts'
        ));
    }

    /**
     * Formulaire de création.
     */
    public function create(): View
    {
        $this->authorize('create', Decision::class);

        return view('app.decisions.create', $this->formData());
    }

    /**
     * Enregistre une nouvelle décision.
     */
    public function store(StoreDecisionRequest $request): RedirectResponse
    {
        $this->authorize('create', Decision::class);

        $data = $request->validated();

        // Traitement du scan
        if ($request->hasFile('scan')) {
            $file = $request->file('scan');
            $path = $file->store('scans/decisions', 'private');
            $data['scan_path']          = $path;
            $data['scan_original_name'] = $file->getClientOriginalName();
            $data['scan_mime']          = $file->getMimeType();
            $data['scan_size']          = $file->getSize();
            $data['scan_uploaded_by']   = $request->user()->id;
            $data['scan_uploaded_at']   = now();
        }

        $decision = $this->service->creer($data, $request->user());

        return redirect()
            ->route('app.decisions.show', $decision)
            ->with('success', "Décision « {$decision->numero_reference} » créée avec succès.");
    }

    /**
     * Détail d'une décision.
     */
    public function show(Decision $decision): View
    {
        $this->authorize('view', $decision);

        $decision->load([
            'instance',
            'typeActe',
            'thematiques',
            'departements',
            'directions',
            'directionPilote',
            'commissaire',
            'auteur',
            'validePar',
            'historique.user',
            'documents.uploadePar',
            'actions.direction',
            'actions.responsable',
            'objectifsStrategiques.cadre',
        ]);

        return view('app.decisions.show', compact('decision'));
    }

    /**
     * Formulaire d'édition.
     */
    public function edit(Decision $decision): View
    {
        $this->authorize('update', $decision);

        $decision->load(['thematiques', 'directions']);

        return view('app.decisions.edit', [
            'decision' => $decision,
            ...$this->formData(),
        ]);
    }

    /**
     * Met à jour une décision.
     */
    public function update(UpdateDecisionRequest $request, Decision $decision): RedirectResponse
    {
        $this->authorize('update', $decision);

        $data = $request->validated();

        // Traitement du scan (remplacement)
        if ($request->hasFile('scan')) {
            // Supprimer l'ancien fichier si présent
            if ($decision->scan_path) {
                Storage::disk('private')->delete($decision->scan_path);
            }
            $file = $request->file('scan');
            $path = $file->store('scans/decisions', 'private');
            $data['scan_path']          = $path;
            $data['scan_original_name'] = $file->getClientOriginalName();
            $data['scan_mime']          = $file->getMimeType();
            $data['scan_size']          = $file->getSize();
            $data['scan_uploaded_by']   = $request->user()->id;
            $data['scan_uploaded_at']   = now();
        }

        $this->service->metAJour($decision, $data);

        return redirect()
            ->route('app.decisions.show', $decision)
            ->with('success', 'Décision mise à jour avec succès.');
    }

    /**
     * Télécharger le scan du document signé.
     */
    public function downloadScan(Decision $decision): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $this->authorize('viewScan', $decision);

        abort_unless($decision->has_scan, 404, 'Aucun scan disponible pour cette décision.');

        return Storage::disk('private')->download(
            $decision->scan_path,
            $decision->scan_original_name ?? 'scan.pdf'
        );
    }

    /**
     * Supprime (soft delete) une décision.
     */
    public function destroy(Decision $decision): RedirectResponse
    {
        $this->authorize('delete', $decision);

        $decision->delete();

        return redirect()
            ->route('app.decisions.index')
            ->with('success', "Décision « {$decision->numero_reference} » supprimée.");
    }

    // ─── Actions workflow ─────────────────────────────────

    /**
     * Soumettre (draft) ou re-soumettre (rejete) pour validation.
     */
    public function soumettre(Request $request, Decision $decision): RedirectResponse
    {
        $this->authorize('soumettre', $decision);

        $allowedStatuts = [Decision::STATUT_DRAFT, Decision::STATUT_REJETE];
        if (! in_array($decision->statut, $allowedStatuts)) {
            return back()->with('error', 'La décision ne peut pas être soumise dans son état actuel.');
        }

        $commentaire = $decision->statut === Decision::STATUT_REJETE
            ? 'Re-soumission après correction suite au rejet.'
            : 'Soumission pour validation institutionnelle.';

        $this->service->avancerStatut($decision, $request->user(), $commentaire);

        return back()->with('success', 'Décision soumise pour validation auprès du Commissaire.');
    }

    /**
     * Valider (avancer le workflow).
     */
    public function valider(Request $request, Decision $decision): RedirectResponse
    {
        $this->authorize('valider', $decision);

        $request->validate([
            'commentaire' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->service->avancerStatut($decision, $request->user(), $request->commentaire ?? '');

        $label = Decision::STATUTS_LABELS[$decision->fresh()->statut] ?? '';
        return back()->with('success', "Décision validée. Nouveau statut : {$label}.");
    }

    /**
     * Rejeter la décision.
     */
    public function rejeter(Request $request, Decision $decision): RedirectResponse
    {
        $this->authorize('rejeter', $decision);

        $request->validate([
            'motif_rejet' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        $this->service->rejeter($decision, $request->user(), $request->motif_rejet);

        return back()->with('warning', 'Décision rejetée. Le responsable a été notifié.');
    }

    /**
     * Clôturer une décision publiée.
     */
    public function cloturer(Request $request, Decision $decision): RedirectResponse
    {
        $this->authorize('cloturer', $decision);

        $request->validate([
            'commentaire' => ['nullable', 'string', 'max:1000'],
        ]);

        $actionsRestantes = $this->service->actionsNonTerminees($decision);

        $this->service->cloturer($decision, $request->user(), $request->commentaire ?? '');

        $msg = 'Décision clôturée et archivée.';
        if ($actionsRestantes > 0) {
            $msg .= " ⚠ {$actionsRestantes} action(s) non terminée(s) au moment de la clôture.";
        }

        return back()->with('success', $msg);
    }

    // ─── Helpers privés ──────────────────────────────────

    private function formData(): array
    {
        return [
            'instances'    => Instance::actif()->get(),
            'typesActes'   => TypeActe::actif()->get(),
            'thematiques'  => Thematique::actif()->get(),
            'departements' => Departement::actif()->with('directions')->orderBy('libelle')->get(),
            'directions'   => Direction::actif()->get(),
            'commissaires' => User::whereHas('roles', fn ($q) => $q->where('name', 'commissaire'))
                                  ->orWhereHas('roles', fn ($q) => $q->where('name', 'admin'))
                                  ->orderBy('name')->get(),
            'statuts'      => Decision::STATUTS_LABELS,
            'priorites'    => Decision::PRIORITES_LABELS,
        ];
    }
}
