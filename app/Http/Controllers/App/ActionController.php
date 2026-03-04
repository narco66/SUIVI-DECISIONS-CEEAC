<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Http\Requests\Action\StoreActionRequest;
use App\Http\Requests\Action\UpdateActionRequest;
use App\Models\Action;
use App\Models\Decision;
use App\Models\Direction;
use App\Models\User;
use App\Services\ActionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActionController extends Controller
{
    public function __construct(private readonly ActionService $service)
    {}

    /**
     * Liste des actions avec filtres globaux.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Action::class);

        $query = Action::with(['decision', 'direction', 'responsable'])
                       ->latest('date_fin_prevue');

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        if ($request->filled('direction')) {
            $query->where('direction_id', $request->direction);
        }
        if ($request->filled('priorite')) {
            $query->where('priorite', $request->priorite);
        }
        if ($request->boolean('retard')) {
            $query->enRetard();
        }
        if ($request->filled('recherche')) {
            $terme = '%' . $request->recherche . '%';
            $query->where(fn($q) => $q->where('titre', 'like', $terme)
                                      ->orWhereHas('decision', fn($qd) => $qd->where('titre', 'like', $terme)));
        }

        // Direction : ne voit que ses actions
        if (auth()->user()->hasRole('direction') && ! auth()->user()->hasAnyRole(['admin', 'commissaire', 'cabinet'])) {
            $query->where('direction_id', auth()->user()->direction_id);
        }

        $actions    = $query->paginate(15)->withQueryString();
        $directions = Direction::actif()->get();
        $statuts    = Action::STATUTS_LABELS;

        return view('app.actions.index', compact('actions', 'directions', 'statuts'));
    }

    /**
     * Formulaire de création d'une action pour une décision.
     */
    public function create(Request $request): View
    {
        $this->authorize('create', Action::class);

        $decision   = Decision::findOrFail($request->query('decision_id'));
        $directions = Direction::actif()->get();
        $responsables = User::orderBy('name')->get();

        return view('app.actions.create', compact('decision', 'directions', 'responsables'));
    }

    /**
     * Enregistre une nouvelle action.
     */
    public function store(StoreActionRequest $request): RedirectResponse
    {
        $this->authorize('create', Action::class);

        $decision = Decision::findOrFail($request->decision_id);
        $action   = $this->service->creer($decision, $request->validated(), $request->user());

        return redirect()
            ->route('app.decisions.show', $decision)
            ->with('success', "Action « {$action->titre} » créée avec succès.");
    }

    /**
     * Détail d'une action avec indicateurs et budget.
     */
    public function show(Action $action): View
    {
        $this->authorize('view', $action);

        $action->load([
            'decision', 'direction', 'responsable', 'auteur',
            'indicateurs.mesures.mesurePar',
            'budget.validePar',
        ]);

        return view('app.actions.show', compact('action'));
    }

    /**
     * Formulaire d'édition.
     */
    public function edit(Action $action): View
    {
        $this->authorize('update', $action);

        $directions   = Direction::actif()->get();
        $responsables = User::orderBy('name')->get();
        $statuts      = Action::STATUTS_LABELS;

        return view('app.actions.edit', compact('action', 'directions', 'responsables', 'statuts'));
    }

    /**
     * Met à jour une action.
     */
    public function update(UpdateActionRequest $request, Action $action): RedirectResponse
    {
        $this->authorize('update', $action);

        $this->service->metAJour($action, $request->validated(), $request->user());

        return redirect()
            ->route('app.actions.show', $action)
            ->with('success', 'Action mise à jour avec succès.');
    }

    /**
     * Supprime (soft delete) une action.
     */
    public function destroy(Action $action): RedirectResponse
    {
        $this->authorize('delete', $action);

        $decisionId = $action->decision_id;
        $this->service->supprimer($action, auth()->user());

        return redirect()
            ->route('app.decisions.show', $decisionId)
            ->with('success', 'Action supprimée.');
    }

    /**
     * Mise à jour rapide du taux d'avancement (AJAX ou form).
     */
    public function avancement(Request $request, Action $action): RedirectResponse
    {
        $this->authorize('mettreAJourAvancement', $action);

        $request->validate([
            'taux_avancement' => ['required', 'numeric', 'min:0', 'max:100'],
            'statut'          => ['required', 'in:planifiee,en_cours,terminee,en_retard,annulee'],
        ]);

        $this->service->mettreAJourAvancement(
            $action,
            (float) $request->taux_avancement,
            $request->statut,
            $request->user()
        );

        return back()->with('success', 'Avancement mis à jour.');
    }
}
