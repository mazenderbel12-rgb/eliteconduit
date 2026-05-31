<?php

namespace Database\Factories;

use App\Models\Candidat;
use App\Models\Examen;
use App\Models\Personnel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Examen>
 */
class ExamenFactory extends Factory
{
    protected $model = Examen::class;

    public function definition(): array
    {
        return [
            'Id_Candidat' => Candidat::query()->inRandomOrder()->value('Id_Candidat') ?? Candidat::factory(),
            'Id_Personnel' => Personnel::query()->inRandomOrder()->value('Id_Personnel') ?? Personnel::factory(),
            'DateExamen' => fake()->date(),
            'HeureExamen' => fake()->time('H:i:s'),
            'TypeExamen' => fake()->randomElement(['code', 'conduite', 'parking']),
            'Lieu' => fake()->city(),
            'Resultat' => fake()->randomElement(['reussi', 'echoue', null]),
        ];
    }
}
