<?php

namespace Database\Factories;

use App\Models\Decision;
use App\Models\Direction;
use App\Models\Instance;
use App\Models\TypeActe;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Decision>
 */
class DecisionFactory extends Factory
{
    protected static int $counter = 0;

    protected static array $titres = [
        'Décision portant harmonisation des politiques douanières de la sous-région',
        'Décision relative à la promotion de la libre circulation des personnes',
        'Décision portant création du Mécanisme d\'Alerte Rapide Régional',
        'Directive sur l\'interconnexion des systèmes électriques nationaux',
        'Résolution relative au financement du Programme Régional de Paix',
        'Décision portant adoption du cadre stratégique de développement durable',
        'Recommandation sur la gestion durable des ressources forestières',
        'Décision portant sur la sécurité alimentaire et nutritionnelle',
        'Directive sur la sécurité routière et la normalisation du transport',
        'Résolution sur le renforcement des capacités institutionnelles',
        'Décision portant adoption du programme régional de numérisation',
        'Directive sur la gouvernance économique et la convergence financière',
        'Décision relative à la protection des réfugiés et déplacés internes',
        'Résolution portant création du Fonds Régional de Stabilisation',
        'Décision sur la coopération judiciaire et policière en zone CEEAC',
        'Recommandation sur le développement du secteur agropastoral',
        'Décision portant harmonisation des systèmes d\'enseignement supérieur',
        'Directive sur la protection de l\'environnement et de la biodiversité',
        'Décision relative aux investissements dans les infrastructures régionales',
        'Résolution sur la promotion de la réconciliation et de la cohésion sociale',
    ];

    public function definition(): array
    {
        self::$counter++;

        $instance     = Instance::inRandomOrder()->first();
        $typeActe     = TypeActe::inRandomOrder()->first();
        $createur     = User::where('actif', true)->inRandomOrder()->first();
        $dirPilote    = Direction::inRandomOrder()->first();
        $dateAdoption = fake()->dateTimeBetween('-20 months', '-1 month');
        $annee        = (int) $dateAdoption->format('Y');
        $instCode     = $instance?->code ?? 'CDM';
        $ref          = sprintf('DEC-%s-%d-%03d', $instCode, $annee, self::$counter + 100);

        $statut = fake()->randomElement([
            'draft', 'soumis', 'valide_commissaire', 'consolide_cabinet',
            'valide_vp', 'valide_president', 'publie', 'publie', 'rejete', 'cloture',
        ]);

        return [
            'numero_reference'    => $ref,
            'titre'               => fake()->randomElement(self::$titres),
            'objet'               => fake()->paragraph(2),
            'contenu'             => fake()->paragraphs(3, true),
            'instance_id'         => $instance?->id,
            'type_acte_id'        => $typeActe?->id,
            'date_adoption'       => $dateAdoption,
            'date_echeance'       => fake()->optional(0.75)->dateTimeBetween($dateAdoption, '+2 years'),
            'session_reference'   => $instCode . '-' . $annee . '-S' . fake()->numberBetween(1, 4),
            'lieu_adoption'       => fake()->randomElement([
                'Libreville (Gabon)', 'Yaoundé (Cameroun)', 'Kinshasa (RDC)',
                'Brazzaville (Congo)', 'Bangui (RCA)', 'N\'Djamena (Tchad)',
            ]),
            'statut'              => $statut,
            'priorite'            => fake()->randomElement(['basse', 'normale', 'haute', 'urgente']),
            'confidentiel'        => fake()->boolean(10),
            'langue'              => 'fr',
            'taux_execution'      => match ($statut) {
                'cloture'          => 100,
                'publie'           => fake()->numberBetween(60, 95),
                'valide_president' => fake()->numberBetween(40, 70),
                'draft'            => 0,
                default            => fake()->numberBetween(5, 55),
            },
            'motif_rejet'         => $statut === 'rejete' ? fake()->randomElement([
                'Dossier incomplet — pièces justificatives manquantes',
                'Non-conformité avec les textes fondateurs de la CEEAC',
                'Impact budgétaire non évalué — étude d\'impact requise',
            ]) : null,
            'created_by'          => $createur?->id,
            'direction_pilote_id' => $dirPilote?->id,
            'date_publication'    => in_array($statut, ['publie', 'cloture'])
                ? fake()->dateTimeBetween($dateAdoption, 'now')
                : null,
        ];
    }

    public function publie(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut'           => 'publie',
            'date_publication' => fake()->dateTimeBetween('-12 months', '-1 month'),
            'taux_execution'   => fake()->numberBetween(60, 95),
        ]);
    }

    public function cloture(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut'         => 'cloture',
            'taux_execution' => 100,
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut'         => 'draft',
            'taux_execution' => 0,
        ]);
    }

    public function rejete(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut'      => 'rejete',
            'motif_rejet' => 'Dossier incomplet — pièces justificatives manquantes',
        ]);
    }
}
