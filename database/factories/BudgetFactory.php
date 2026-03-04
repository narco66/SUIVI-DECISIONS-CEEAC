<?php

namespace Database\Factories;

use App\Models\Action;
use App\Models\Budget;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Budget>
 */
class BudgetFactory extends Factory
{
    protected static array $lignes = [
        'LB-001 Ressources humaines — Consultants nationaux',
        'LB-002 Ressources humaines — Consultants internationaux',
        'LB-003 Voyages et déplacements officiels',
        'LB-004 Équipements et matériels informatiques',
        'LB-005 Fournitures et consommables de bureau',
        'LB-006 Organisation d\'ateliers et séminaires régionaux',
        'LB-007 Services de communication et documentation',
        'LB-008 Frais généraux et fonctionnement',
        'LB-009 Frais de coordination technique et suivi',
        'LB-010 Évaluation indépendante et audit',
    ];

    public function definition(): array
    {
        $action  = Action::inRandomOrder()->first();
        $creator = User::where('actif', true)->inRandomOrder()->first();
        $prev    = fake()->numberBetween(5_000_000, 250_000_000);
        $engage  = (int) ($prev * fake()->randomFloat(2, 0.3, 0.95));
        $realise = (int) ($engage * fake()->randomFloat(2, 0.5, 1.0));
        $statut  = fake()->randomElement(['en_attente', 'en_attente', 'valide_cfc', 'valide_cfc', 'rejete']);

        return [
            'action_id'            => $action?->id ?? 1,
            'ligne_budgetaire'     => fake()->randomElement(self::$lignes),
            'exercice'             => fake()->randomElement([2025, 2026]),
            'montant_previsionnel' => $prev,
            'montant_engage'       => $engage,
            'montant_realise'      => $realise,
            'statut_validation'    => $statut,
            'motif_rejet'          => $statut === 'rejete' ? fake()->randomElement([
                'Dépassement du plafond budgétaire autorisé',
                'Justificatifs de dépenses non conformes',
                'Ligne budgétaire non prévue au plan initial',
            ]) : null,
            'observations'         => fake()->optional(0.5)->sentence(6),
            'created_by'           => $creator?->id ?? 1,
        ];
    }

    public function valide(): static
    {
        return $this->state(function (array $attributes) {
            $cfc = User::role('cfc')->first();
            return [
                'statut_validation' => 'valide_cfc',
                'valide_par'        => $cfc?->id,
                'date_validation'   => fake()->dateTimeBetween('-3 months', 'now'),
            ];
        });
    }

    public function rejete(): static
    {
        return $this->state(function (array $attributes) {
            $cfc = User::role('cfc')->first();
            return [
                'statut_validation' => 'rejete',
                'valide_par'        => $cfc?->id,
                'date_validation'   => fake()->dateTimeBetween('-3 months', 'now'),
                'motif_rejet'       => 'Dépassement du plafond budgétaire autorisé — resoumission requise',
            ];
        });
    }
}
