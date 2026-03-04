<?php

namespace App\Providers;

use App\Models\Action;
use App\Models\Budget;
use App\Models\Decision;
use App\Observers\ActionObserver;
use App\Policies\ActionPolicy;
use App\Policies\BudgetPolicy;
use App\Policies\DecisionPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // ── Politiques d'accès (Policies RBAC) ──────────────
        Gate::policy(Decision::class, DecisionPolicy::class);
        Gate::policy(Action::class, ActionPolicy::class);
        Gate::policy(Budget::class, BudgetPolicy::class);

        // ── Observers (synchronisation auto états) ───────────
        Action::observe(ActionObserver::class);

        // ── Version applicative ──────────────────────────────
        config(['app.version' => '2.0.0']);
    }
}
