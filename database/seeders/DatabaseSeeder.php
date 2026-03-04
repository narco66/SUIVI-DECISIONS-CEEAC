<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * SUIVI-DEC 2.0 — Seeder principal.
     *
     * Ordre d'exécution (contraintes FK strictes) :
     * ─────────────────────────────────────────────────────────────────
     * COUCHE 1 — Référentiels & ACL
     *   CeeacRolesPermissionsSeeder   : rôles + permissions Spatie
     *   CeeacReferentielSeeder        : instances, types actes, thématiques, 6 depts, 15 directions
     *   CeeacUsersSeeder              : 25 comptes institutionnels (9 rôles)
     *   SourceFinancementSeeder       : 4 sources multi-bailleurs
     *   CadreStrategiqueSeeder        : Plan Stratégique CEEAC 2025-2030 + objectifs + KPI
     *
     * COUCHE 2 — Données métier
     *   DecisionsSeeder               : 30 décisions institutionnelles (tous statuts)
     *   ActionsSeeder                 : 3–8 actions par décision (hors scénarios démo)
     *   IndicateursSeeder             : 1–3 indicateurs + mesures par action (hors démo)
     *   BudgetsSeeder                 : 1–2 lignes budgétaires par action (hors démo)
     *
     * COUCHE 3 — Scénarios narratifs
     *   DemoScenariosSeeder           : S1..S5 — cas d'usage détaillés (actions, KPI, budgets, preuves)
     * ─────────────────────────────────────────────────────────────────
     */
    public function run(): void
    {
        $this->call([
            // ── Couche 1 : Référentiels & ACL ───────────────────────
            CeeacRolesPermissionsSeeder::class,
            CeeacReferentielSeeder::class,
            CeeacUsersSeeder::class,
            SourceFinancementSeeder::class,
            CadreStrategiqueSeeder::class,

            // ── Couche 2 : Données métier ────────────────────────────
            DecisionsSeeder::class,
            ActionsSeeder::class,
            IndicateursSeeder::class,
            BudgetsSeeder::class,

            // ── Couche 3 : Scénarios narratifs ──────────────────────
            DemoScenariosSeeder::class,
        ]);
    }
}
