<?php

namespace Database\Factories;

use App\Models\Departement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Departement>
 */
class DepartementFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code'    => strtoupper(fake()->unique()->bothify('DEPT-??-##')),
            'libelle' => 'Département ' . fake()->words(3, true),
            'type'    => fake()->randomElement(['COMMISSARIAT', 'SG', 'PRESIDENCE', 'CABINET']),
            'actif'   => true,
        ];
    }
}
