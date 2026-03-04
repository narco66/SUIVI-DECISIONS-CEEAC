<?php

namespace Database\Seeders;

use App\Models\Action;
use App\Models\Decision;
use App\Models\Direction;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * ActionsSeeder
 * Génère 3 à 8 actions par décision (hors scénarios de démonstration S1..S5).
 * Les actions des scénarios sont gérées par DemoScenariosSeeder.
 */
class ActionsSeeder extends Seeder
{
    /** Décisions réservées aux scénarios de démonstration — ne pas toucher ici. */
    private const DEMO_REFS = [
        'DEC-SOMMET-2026-001',
        'DEC-CDM-2025-001',
        'DEC-COMM-2026-002',
        'DEC-CP-2025-001',
        'DEC-SOMMET-2025-001',
    ];

    public function run(): void
    {
        $directionIds = Direction::pluck('id')->toArray();
        $userIds      = User::where('actif', true)->pluck('id')->toArray();

        if (empty($directionIds) || empty($userIds)) {
            $this->command->warn('  ⚠ Aucune direction ou utilisateur trouvé — ActionsSeeder ignoré.');
            return;
        }

        $decisions = Decision::whereNotIn('numero_reference', self::DEMO_REFS)->get();

        foreach ($decisions as $decision) {
            $count = rand(3, 8);
            for ($i = 0; $i < $count; $i++) {
                Action::factory()->create([
                    'decision_id'    => $decision->id,
                    'direction_id'   => fake()->randomElement($directionIds),
                    'responsable_id' => fake()->randomElement($userIds),
                    'created_by'     => fake()->randomElement($userIds),
                ]);
            }
        }

        $total = Action::count();
        $this->command->info("✔ {$total} actions créées pour {$decisions->count()} décisions (hors démo S1..S5).");
    }
}
