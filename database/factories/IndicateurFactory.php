<?php

namespace Database\Factories;

use App\Models\Action;
use App\Models\Indicateur;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Indicateur>
 */
class IndicateurFactory extends Factory
{
    protected static array $titres = [
        'Taux de réalisation des livrables (%)',
        'Nombre de réunions techniques organisées',
        'Nombre de bénéficiaires directs',
        'Taux d\'exécution budgétaire (%)',
        'Nombre de pays membres impliqués',
        'Nombre de rapports produits et validés',
        'Taux de satisfaction des participants (%)',
        'Nombre de formations dispensées',
        'Nombre d\'experts mobilisés',
        'Délai moyen de traitement (jours)',
        'Nombre de partenariats conclus',
        'Taux d\'atteinte des objectifs (%)',
        'Nombre de personnes formées',
        'Volume de ressources mobilisées (MXAF)',
    ];

    public function definition(): array
    {
        $action  = Action::inRandomOrder()->first();
        $creator = User::where('actif', true)->inRandomOrder()->first();
        $base    = fake()->numberBetween(0, 40);
        $cible   = $base + fake()->numberBetween(20, 60);
        $actuel  = fake()->numberBetween($base, (int) ($cible * 1.1));

        return [
            'action_id'        => $action?->id ?? 1,
            'titre'            => fake()->randomElement(self::$titres),
            'description'      => fake()->sentence(8),
            'unite'            => fake()->randomElement(['%', 'unités', 'personnes', 'jours', 'rapports', 'réunions']),
            'baseline'         => $base,
            'cible'            => $cible,
            'valeur_actuelle'  => $actuel,
            'type'             => fake()->randomElement(['quantitatif', 'qualitatif']),
            'frequence_mesure' => fake()->randomElement(['mensuelle', 'trimestrielle', 'semestrielle', 'annuelle']),
            'actif'            => true,
            'created_by'       => $creator?->id ?? 1,
        ];
    }
}
