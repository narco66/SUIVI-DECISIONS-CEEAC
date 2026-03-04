<?php

namespace App\Http\Controllers;

use App\Models\Action;
use App\Models\AuditLog;
use App\Models\Budget;
use App\Models\Decision;
use App\Models\Direction;
use Illuminate\View\View;

/**
 * Contrôleur du tableau de bord principal (M08).
 * Vue intelligente adaptée au rôle de l'utilisateur.
 */
class DashboardController extends Controller
{
    public function index(): View
    {
        $user  = auth()->user();
        $roles = $user->getRoleNames()->toArray();

        $data = match (true) {
            in_array('admin', $roles) || in_array('president', $roles) || in_array('vice_president', $roles)
                => $this->dashboardExecutif(),

            in_array('commissaire', $roles) || in_array('secretaire_general', $roles) || in_array('cabinet', $roles)
                => $this->dashboardCoordination(),

            in_array('cfc', $roles)
                => $this->dashboardCfc(),

            in_array('auditeur', $roles)
                => $this->dashboardAuditeur(),

            default => $this->dashboardDirection($user),
        };

        return view('app.dashboard', $data);
    }

    /** N4 — Exécutif / Admin */
    private function dashboardExecutif(): array
    {
        $decisions = Decision::all();
        $budgetPrev = Budget::sum('montant_previsionnel');
        $budgetReal = Budget::sum('montant_realise');

        return [
            'role_type' => 'executif',
            'kpi' => [
                'total_decisions'    => $decisions->count(),
                'en_cours'           => $decisions->whereIn('statut', ['soumis','valide_commissaire','consolide_cabinet','valide_vp','valide_president'])->count(),
                'publiees'           => $decisions->where('statut', 'publie')->count(),
                'cloturees'          => $decisions->where('statut', 'cloture')->count(),
                'en_retard'          => Decision::enRetard()->count(),
                'taux_global'        => round($decisions->avg('taux_execution') ?? 0, 1),
                'budget_previsionnel'=> $budgetPrev,
                'budget_realise'     => $budgetReal,
                'taux_budget'        => $budgetPrev > 0 ? round(($budgetReal / $budgetPrev) * 100, 1) : 0,
            ],
            'decisions_recentes' => Decision::with(['instance', 'typeActe'])
                ->latest('date_adoption')->take(5)->get(),
            'actions_critiques'  => Action::enRetard()
                ->where('date_fin_prevue', '<', now()->subDays(30))
                ->with(['decision', 'direction', 'responsable'])
                ->take(8)->get(),
            'par_statut' => Decision::selectRaw('statut, count(*) as total')
                ->groupBy('statut')->pluck('total', 'statut'),
        ];
    }

    /** N3 — Coordination (Commissaire, SG, Cabinet) */
    private function dashboardCoordination(): array
    {
        return [
            'role_type' => 'coordination',
            'kpi' => [
                'actions_planifiees'  => Action::where('statut', 'planifiee')->count(),
                'actions_en_cours'    => Action::where('statut', 'en_cours')->count(),
                'actions_retard'      => Action::enRetard()->count(),
                'actions_terminees'   => Action::where('statut', 'terminee')->count(),
                'decisions_total'     => Decision::count(),
                'taux_global'         => round(Decision::avg('taux_execution') ?? 0, 1),
            ],
            'actions_urgentes'   => Action::enRetard()
                ->with(['decision', 'direction', 'responsable'])
                ->take(8)->get(),
            'decisions_recentes' => Decision::with(['instance'])->latest()->take(5)->get(),
            'par_direction'      => Direction::withCount(['actions as actions_actives' =>
                fn($q) => $q->whereIn('statut', ['en_cours', 'planifiee', 'en_retard'])])
                ->having('actions_actives', '>', 0)
                ->orderByDesc('actions_actives')
                ->get(),
        ];
    }

    /** N1 — CFC */
    private function dashboardCfc(): array
    {
        return [
            'role_type' => 'cfc',
            'kpi' => [
                'en_attente'         => Budget::where('statut_validation', 'en_attente')->count(),
                'valide_cfc'         => Budget::where('statut_validation', 'valide_cfc')->count(),
                'rejete'             => Budget::where('statut_validation', 'rejete')->count(),
                'budget_previsionnel'=> Budget::sum('montant_previsionnel'),
                'budget_engage'      => Budget::sum('montant_engage'),
                'budget_realise'     => Budget::sum('montant_realise'),
            ],
            'budgets_en_attente' => Budget::where('statut_validation', 'en_attente')
                ->with(['action.decision', 'action.direction'])
                ->latest()->take(10)->get(),
            'par_statut_budget' => Budget::selectRaw('statut_validation, count(*) as total')
                ->groupBy('statut_validation')->pluck('total', 'statut_validation'),
        ];
    }

    /** N1 — Auditeur */
    private function dashboardAuditeur(): array
    {
        return [
            'role_type' => 'auditeur',
            'kpi' => [
                'logs_total'  => AuditLog::count(),
                'logs_today'  => AuditLog::whereDate('created_at', today())->count(),
                'logs_semaine'=> AuditLog::where('created_at', '>=', now()->subWeek())->count(),
                'decisions'   => Decision::count(),
                'actions'     => Action::count(),
            ],
            'derniers_logs' => AuditLog::with('user')->latest()->take(20)->get(),
        ];
    }

    /** N2 — Direction */
    private function dashboardDirection($user): array
    {
        $dirId = $user->direction_id;

        return [
            'role_type' => 'direction',
            'kpi' => [
                'mes_actions'         => Action::where('direction_id', $dirId)->count(),
                'mes_actions_cours'   => Action::where('direction_id', $dirId)->where('statut', 'en_cours')->count(),
                'mes_actions_retard'  => Action::where('direction_id', $dirId)->enRetard()->count(),
                'mes_actions_term'    => Action::where('direction_id', $dirId)->where('statut', 'terminee')->count(),
            ],
            'mes_actions' => Action::where('direction_id', $dirId)
                ->with(['decision', 'indicateurs'])
                ->whereIn('statut', ['planifiee', 'en_cours', 'en_retard'])
                ->orderBy('date_fin_prevue')
                ->take(10)->get(),
        ];
    }
}
