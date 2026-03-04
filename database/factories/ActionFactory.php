<?php

namespace Database\Factories;

use App\Models\Action;
use App\Models\Decision;
use App\Models\Direction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Action>
 */
class ActionFactory extends Factory
{
    protected static array $titres = [
        'Élaboration du rapport de mise en œuvre et de suivi',
        'Organisation de l\'atelier régional de lancement',
        'Rédaction et adoption du manuel de procédures',
        'Formation des points focaux et équipes techniques nationales',
        'Collecte, traitement et analyse des données terrain',
        'Développement du système informatique de suivi-évaluation',
        'Organisation des missions de terrain dans les États membres',
        'Harmonisation des cadres juridiques et réglementaires nationaux',
        'Mise en place du comité technique de pilotage',
        'Finalisation et validation du plan d\'action détaillé',
        'Recrutement et mobilisation des experts nationaux et régionaux',
        'Négociations et conclusion d\'accords avec les partenaires',
        'Établissement des partenariats institutionnels et bilatéraux',
        'Validation des livrables par les parties prenantes nationales',
        'Publication, diffusion et communication des résultats',
        'Suivi de la mise en œuvre au niveau des États membres',
        'Revue à mi-parcours et ajustements du programme',
        'Évaluation finale et capitalisation des acquis',
        'Consolidation des rapports nationaux de mise en œuvre',
        'Mobilisation et décaissement des ressources financières',
    ];

    public function definition(): array
    {
        $decision    = Decision::inRandomOrder()->first();
        $direction   = Direction::inRandomOrder()->first();
        $responsable = User::where('actif', true)->inRandomOrder()->first();
        $dateDebut   = fake()->dateTimeBetween('-15 months', '+2 months');
        $dateFinPrev = fake()->dateTimeBetween($dateDebut, '+18 months');

        $statut = fake()->randomElement([
            'planifiee', 'planifiee',
            'en_cours', 'en_cours', 'en_cours', 'en_cours',
            'terminee', 'terminee', 'terminee',
            'en_retard', 'en_retard',
            'annulee',
        ]);

        $taux = match ($statut) {
            'terminee'  => 100,
            'en_retard' => fake()->numberBetween(15, 65),
            'en_cours'  => fake()->numberBetween(20, 85),
            'planifiee' => fake()->numberBetween(0, 15),
            'annulee'   => fake()->numberBetween(0, 40),
        };

        return [
            'decision_id'         => $decision?->id ?? 1,
            'titre'               => fake()->randomElement(self::$titres),
            'description'         => fake()->paragraph(2),
            'direction_id'        => $direction?->id ?? 1,
            'responsable_id'      => $responsable?->id,
            'date_debut'          => $dateDebut,
            'date_fin_prevue'     => $dateFinPrev,
            'date_fin_reelle'     => $statut === 'terminee'
                ? fake()->dateTimeBetween('-14 months', 'now') : null,
            'statut'              => $statut,
            'taux_avancement'     => $taux,
            'budget_previsionnel' => fake()->numberBetween(5_000_000, 300_000_000),
            'priorite'            => fake()->randomElement(['basse', 'normale', 'haute']),
            'observations'        => fake()->optional(0.4)->paragraph(),
            'created_by'          => $responsable?->id ?? 1,
        ];
    }

    public function terminee(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut'          => 'terminee',
            'taux_avancement' => 100,
            'date_fin_reelle' => fake()->dateTimeBetween('-6 months', 'now'),
        ]);
    }

    public function enRetard(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut'          => 'en_retard',
            'taux_avancement' => fake()->numberBetween(15, 60),
            'date_fin_prevue' => fake()->dateTimeBetween('-6 months', '-1 week'),
        ]);
    }

    public function enCours(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut'          => 'en_cours',
            'taux_avancement' => fake()->numberBetween(25, 80),
        ]);
    }

    public function planifiee(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut'          => 'planifiee',
            'taux_avancement' => 0,
            'date_debut'      => fake()->dateTimeBetween('+1 week', '+3 months'),
        ]);
    }
}
