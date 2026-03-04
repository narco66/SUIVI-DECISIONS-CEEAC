<?php

namespace Database\Factories;

use App\Models\Direction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Direction>
 */
class DirectionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code'    => strtoupper(fake()->unique()->bothify('DIR-??-##')),
            'sigle'   => strtoupper(fake()->lexify('????')),
            'libelle' => 'Direction ' . fake()->words(3, true),
            'type'    => fake()->randomElement([
                'technique', 'appui_soutien', 'departement_commissaire', 'cabinet', 'presidence',
            ]),
            'actif'   => true,
            'ordre'   => fake()->numberBetween(1, 100),
        ];
    }
}
