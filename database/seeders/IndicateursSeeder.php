<?php

namespace Database\Seeders;

use App\Models\Action;
use App\Models\Indicateur;
use App\Models\MesureIndicateur;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * IndicateursSeeder
 * Génère 1 à 3 indicateurs SMART par action + mesures historiques périodiques.
 * Exclut les actions des scénarios de démonstration (gérées par DemoScenariosSeeder).
 */
class IndicateursSeeder extends Seeder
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
        $userIds = User::where('actif', true)->pluck('id')->toArray();

        if (empty($userIds)) {
            $this->command->warn('  ⚠ Aucun utilisateur actif trouvé — IndicateursSeeder ignoré.');
            return;
        }

        // Charger uniquement les actions hors démo
        $actions = Action::whereHas('decision', function ($q) {
            $q->whereNotIn('numero_reference', self::DEMO_REFS);
        })->get();

        $totalIndicateurs = 0;
        $totalMesures     = 0;

        foreach ($actions as $action) {
            $nbIndicateurs = rand(1, 3);

            for ($i = 0; $i < $nbIndicateurs; $i++) {
                $indicateur = Indicateur::factory()->create([
                    'action_id'  => $action->id,
                    'created_by' => fake()->randomElement($userIds),
                ]);
                $totalIndicateurs++;

                // Nombre de mesures selon fréquence
                $nbMesures = match ($indicateur->frequence_mesure) {
                    'mensuelle'     => rand(2, 4),
                    'trimestrielle' => rand(1, 3),
                    'semestrielle'  => rand(1, 2),
                    'annuelle'      => 1,
                    default         => 1,
                };

                for ($j = 0; $j < $nbMesures; $j++) {
                    $progression = fake()->numberBetween(
                        (int) $indicateur->baseline,
                        (int) ($indicateur->cible * 1.05)
                    );

                    MesureIndicateur::create([
                        'indicateur_id' => $indicateur->id,
                        'valeur'        => $progression,
                        'date_mesure'   => Carbon::now()->subMonths($j * 3)->format('Y-m-d'),
                        'commentaire'   => fake()->optional(0.4)->sentence(6),
                        'mesure_par'    => fake()->randomElement($userIds),
                    ]);
                    $totalMesures++;
                }
            }
        }

        $this->command->info("✔ {$totalIndicateurs} indicateurs + {$totalMesures} mesures historiques créés.");
    }
}
