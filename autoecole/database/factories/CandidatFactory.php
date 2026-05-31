<?php

namespace Database\Factories;

use App\Models\Candidat;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Candidat>
 */
class CandidatFactory extends Factory
{
    protected $model = Candidat::class;

    public function definition(): array
    {
        return [
            'Id_Utilisateur' => User::query()->inRandomOrder()->value('Id_Utilisateur') ?? User::factory(),
            'DateNaissance' => fake()->date(),
            'DateInscription' => fake()->date(),
            'HeureCode' => (string) fake()->numberBetween(0, 30),
            'HeureConduite' => (string) fake()->numberBetween(0, 30),
            'HeureParking' => (string) fake()->numberBetween(0, 30),
            'Permis' => fake()->boolean(),
            'CodeValide' => fake()->boolean(),
            'ConduiteValide' => fake()->boolean(),
            'ParkingValide' => fake()->boolean(),
            'Niveau' => fake()->randomElement(['debutant', 'intermediaire', 'avance']),
        ];
    }
}
