<?php

namespace Database\Factories;

use App\Models\Candidat;
use App\Models\Paiement;
use App\Models\Personnel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Paiement>
 */
class PaiementFactory extends Factory
{
    protected $model = Paiement::class;

    public function definition(): array
    {
        return [
            'Id_Candidat' => Candidat::query()->inRandomOrder()->value('Id_Candidat') ?? Candidat::factory(),
            'Id_Personnel' => Personnel::query()->inRandomOrder()->value('Id_Personnel') ?? Personnel::factory(),
            'Montant' => fake()->randomFloat(2, 100, 2000),
            'Date_Paiement' => fake()->date(),
            'Mode_Paiement' => fake()->randomElement(['cash', 'virement', 'carte']),
            'Statut' => fake()->randomElement(['en_attente', 'paye', 'annule']),
        ];
    }
}
