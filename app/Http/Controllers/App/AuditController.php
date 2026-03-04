<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Contrôleur Audit & Traçabilité (M08).
 * Réservé aux rôles admin et auditeur.
 */
class AuditController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless(
            auth()->user()->hasAnyRole(['admin', 'auditeur']),
            403,
            'Accès réservé aux administrateurs et auditeurs.'
        );

        $query = AuditLog::with('user')->latest('created_at');

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        if ($request->filled('model_type')) {
            $query->where('model_type', 'like', '%' . $request->model_type . '%');
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        if ($request->filled('recherche')) {
            $query->where('description', 'like', '%' . $request->recherche . '%');
        }

        $logs = $query->paginate(30)->withQueryString();

        $kpi = [
            'total'   => AuditLog::count(),
            'today'   => AuditLog::whereDate('created_at', today())->count(),
            'semaine' => AuditLog::where('created_at', '>=', now()->startOfWeek())->count(),
            'users'   => AuditLog::distinct('user_id')->count('user_id'),
        ];

        $utilisateurs   = User::orderBy('name')->get(['id', 'name']);
        $types_actions  = AuditLog::select('action')->distinct()->orderBy('action')->pluck('action');
        $types_modeles  = AuditLog::whereNotNull('model_type')
                            ->select('model_type')->distinct()->orderBy('model_type')
                            ->pluck('model_type')
                            ->map(fn ($t) => class_basename($t))
                            ->unique()->values();

        return view('app.audit.index', compact(
            'logs', 'kpi', 'utilisateurs', 'types_actions', 'types_modeles'
        ));
    }
}
