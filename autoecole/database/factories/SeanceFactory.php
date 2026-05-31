<?php

namespace Database\Factories;

use App\Models\Candidat;
use App\Models\Personnel;
use App\Models\Seance;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Seance>
 */
class SeanceFactory extends Factory
{
    protected $model = Seance::class;

    public function definition(): array
    {
        $personnelId = Personnel::query()
            ->where('Fonction', 'moniteur')
            ->inRandomOrder()
            ->value('Id_Personnel')
            ?? Personnel::factory()->create(['Fonction' => 'moniteur'])->Id_Personnel;

        return [
            'Id_Candidat' => Candidat::query()->inRandomOrder()->value('Id_Candidat') ?? Candidat::factory(),
            'Id_Personnel' => $personnelId,
            'DateSeance' => fake()->date(),
            'HeureSeance' => fake()->time('H:i:s'),
            'TypeSeance' => fake()->randomElement(['code', 'conduite', 'parking']),
            'Duree' => fake()->randomElement(['1h', '2h']),
            'Statut' => fake()->randomElement(['en_cours', 'termine', 'annule']),
            'Remarque' => fake()->sentence(),
        ];
    }
}
