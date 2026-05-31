<?php

namespace Database\Factories;

use App\Models\Personnel;
use App\Models\User;
use App\Models\Vehicule;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Personnel>
 */
class PersonnelFactory extends Factory
{
    protected $model = Personnel::class;

    public function definition(): array
    {
        $fonction = fake()->randomElement(['moniteur', 'personnel code', 'admin']);

        return [
            'Id_Utilisateur' => User::query()->inRandomOrder()->value('Id_Utilisateur') ?? User::factory(),
            'Fonction' => $fonction,
            'Id_Vehicule' => $fonction === 'moniteur'
                ? (Vehicule::query()->inRandomOrder()->value('Id_Vehicule') ?? Vehicule::factory())
                : null,
        ];
    }
}
