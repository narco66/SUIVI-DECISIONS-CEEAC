<?php

namespace Database\Seeders;

use App\Models\Action;
use App\Models\Budget;
use Illuminate\Database\Seeder;

/**
 * BudgetsSeeder
 * Génère 1 à 2 lignes budgétaires par action (hors scénarios de démonstration).
 * Distribution : ~50% validés CFC, ~30% en attente, ~20% rejetés.
 */
class BudgetsSeeder extends Seeder
{
    private const DEMO_REFS = [
        'DEC-SOMMET-2026-001',
        'DEC-CDM-2025-001',
        'DEC-COMM-2026-002',
        'DEC-CP-2025-001',
        'DEC-SOMMET-2025-001',
    ];

    public function run(): void
    {
        $actions = Action::whereHas('decision', function ($q) {
            $q->whereNotIn('numero_reference', self::DEMO_REFS);
        })->get();

        $total = 0;

        foreach ($actions as $action) {
            $nbBudgets = rand(1, 2);

            for ($i = 0; $i < $nbBudgets; $i++) {
                // Distribution réaliste des statuts de validation
                $rand = rand(1, 10);
                if ($rand <= 5) {
                    Budget::factory()->valide()->create(['action_id' => $action->id]);
                } elseif ($rand <= 8) {
                    Budget::factory()->create([
                        'action_id'         => $action->id,
                        'statut_validation' => 'en_attente',
                    ]);
                } else {
                    Budget::factory()->rejete()->create(['action_id' => $action->id]);
                }
                $total++;
            }
        }

        $this->command->info("✔ {$total} lignes budgétaires créées ({$actions->count()} actions couvertes).");
    }
}
