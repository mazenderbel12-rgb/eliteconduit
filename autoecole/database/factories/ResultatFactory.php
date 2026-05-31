<?php

namespace Database\Factories;

use App\Models\Candidat;
use App\Models\QcmTest;
use App\Models\Resultat;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Resultat>
 */
class ResultatFactory extends Factory
{
    protected $model = Resultat::class;

    public function definition(): array
    {
        return [
            'Id_qcmtests' => QcmTest::query()->inRandomOrder()->value('Id_qcmtests') ?? QcmTest::factory(),
            'Id_Candidat' => Candidat::query()->inRandomOrder()->value('Id_Candidat') ?? Candidat::factory(),
            'DateDebut' => fake()->dateTimeBetween('-7 days', '-1 day'),
            'DateFin' => fake()->dateTimeBetween('-1 day', 'now'),
            'Score' => fake()->numberBetween(0, 30),
            'Statut' => fake()->randomElement(['en_cours', 'termine', 'reussi', 'echoue']),
        ];
    }
}
