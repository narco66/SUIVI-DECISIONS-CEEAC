<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Action;
use App\Models\Budget;
use App\Services\BudgetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BudgetController extends Controller
{
    public function __construct(private readonly BudgetService $service)
    {}

    /**
     * Tableau de bord budgétaire (M05) — vue CFC.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Budget::class);

        $query = Budget::with(['action.decision', 'action.direction', 'validePar'])
                       ->latest();

        if ($request->filled('statut_validation')) {
            $query->where('statut_validation', $request->statut_validation);
        }

        $budgets = $query->paginate(20)->withQueryString();

        // KPI synthèse
        $kpi = [
            'total_previsionnel' => Budget::sum('montant_previsionnel'),
            'total_realise'      => Budget::sum('montant_realise'),
            'en_attente'         => Budget::where('statut_validation', 'en_attente')->count(),
            'valide_cfc'         => Budget::where('statut_validation', 'valide_cfc')->count(),
            'rejete'             => Budget::where('statut_validation', 'rejete')->count(),
        ];

        $statuts = Budget::STATUTS_VALIDATION_LABELS;

        return view('app.budgets.index', compact('budgets', 'kpi', 'statuts'));
    }

    /**
     * Crée une ligne budgétaire pour une action.
     */
    public function store(Request $request, Action $action): RedirectResponse
    {
        $this->authorize('create', Budget::class);

        $validated = $request->validate([
            'ligne_budgetaire'     => ['nullable', 'string', 'max:200'],
            'exercice'             => ['required', 'string', 'max:10'],
            'montant_previsionnel' => ['required', 'numeric', 'min:0'],
            'observations'         => ['nullable', 'string', 'max:1000'],
        ]);

        $this->service->creer($action, $validated, $request->user());

        return back()->with('success', 'Ligne budgétaire ajoutée en attente de validation CFC.');
    }

    /**
     * Valide un budget (CFC uniquement).
     */
    public function valider(Request $request, Budget $budget): RedirectResponse
    {
        $this->authorize('validerCfc', Budget::class);

        $request->validate([
            'observations' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->service->validerCfc($budget, $request->user(), $request->observations);

        return back()->with('success', 'Budget validé par le CFC.');
    }

    /**
     * Rejette un budget (CFC uniquement).
     */
    public function rejeter(Request $request, Budget $budget): RedirectResponse
    {
        $this->authorize('rejeterCfc', Budget::class);

        $request->validate([
            'motif_rejet' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        $this->service->rejeterCfc($budget, $request->user(), $request->motif_rejet);

        return back()->with('warning', 'Budget rejeté. La direction sera notifiée.');
    }

    /**
     * Met à jour l'exécution budgétaire.
     */
    public function update(Request $request, Budget $budget): RedirectResponse
    {
        $this->authorize('update', $budget);

        $validated = $request->validate([
            'montant_previsionnel' => ['required', 'numeric', 'min:0'],
            'montant_engage'       => ['nullable', 'numeric', 'min:0'],
            'montant_realise'      => ['nullable', 'numeric', 'min:0'],
            'observations'         => ['nullable', 'string', 'max:1000'],
        ]);

        $this->service->mettreAJour($budget, $validated, $request->user());

        return back()->with('success', 'Ligne budgétaire mise à jour.');
    }
}
