<?php

namespace Database\Factories;

use App\Models\Vehicule;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vehicule>
 */
class VehiculeFactory extends Factory
{
    protected $model = Vehicule::class;

    public function definition(): array
    {
        return [
            'Matricule' => strtoupper(fake()->bothify('??-####-??')),
            'Marque' => fake()->randomElement(['Renault', 'Peugeot', 'Volkswagen', 'Toyota']),
            'Modele' => fake()->word(),
            'Disponibilite' => fake()->boolean(),
        ];
    }
}
