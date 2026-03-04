<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name'              => fake()->name(),
            'email'             => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password'          => static::$password ??= Hash::make('Ceeac@' . date('Y') . '!'),
            'remember_token'    => Str::random(10),
            'matricule'         => 'CEEAC-' . strtoupper(fake()->bothify('???-###')),
            'titre'             => fake()->randomElement([
                'Directeur', 'Chef de Service', 'Chargé de Programme',
                'Analyste Politique', 'Conseiller Technique', 'Expert Sectoriel',
                'Responsable de Programme', 'Coordinateur Régional',
            ]),
            'telephone'         => '+235 6' . fake()->numerify('########'),
            'actif'             => true,
            'direction_id'      => null,
            'dernier_acces_at'  => fake()->optional(0.7)->dateTimeBetween('-30 days', 'now'),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function inactif(): static
    {
        return $this->state(fn (array $attributes) => [
            'actif' => false,
        ]);
    }
}
