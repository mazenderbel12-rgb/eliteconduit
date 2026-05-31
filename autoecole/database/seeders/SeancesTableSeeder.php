<?php

namespace Database\Seeders;

use App\Models\Candidat;
use App\Models\Personnel;
use App\Models\Seance;
use Illuminate\Database\Seeder;

class SeancesTableSeeder extends Seeder
{
    public function run(): void
    {
        $candidats = Candidat::query()->orderBy('Id_Candidat')->get();

        foreach ($candidats as $index => $candidat) {
            $moniteurId = $candidat->Id_Personnel;
            if (!$moniteurId) {
                continue;
            }

            $idx = $index + 1;

            // Scenario 1: Always create some CODE sessions for everyone
            for ($j = 1; $j <= 5; $j++) {
                Seance::factory()->create([
                    'Id_Candidat' => $candidat->Id_Candidat,
                    'Id_Personnel' => $moniteurId,
                    'TypeSeance' => 'code',
                    'DateSeance' => fake()->dateTimeBetween('-6 months', '-5 months')->format('Y-m-d'),
                    'Statut' => 'termine',
                    'Duree' => '1h',
                    'Remarque' => 'Séance Code n°' . $j,
                ]);
            }

            // Scenario 2: Candidats 11-20 are in CONDUITE or beyond
            if ($idx >= 11) {
                for ($j = 6; $j <= 10; $j++) {
                    Seance::factory()->create([
                        'Id_Candidat' => $candidat->Id_Candidat,
                        'Id_Personnel' => $moniteurId,
                        'TypeSeance' => 'code',
                        'DateSeance' => fake()->dateTimeBetween('-5 months', '-4 months')->format('Y-m-d'),
                        'Statut' => 'termine',
                        'Duree' => '1h',
                    ]);
                }

                for ($j = 1; $j <= 10; $j++) {
                    Seance::factory()->create([
                        'Id_Candidat' => $candidat->Id_Candidat,
                        'Id_Personnel' => $moniteurId,
                        'TypeSeance' => 'conduite',
                        'DateSeance' => fake()->dateTimeBetween('-4 months', '-2 months')->format('Y-m-d'),
                        'Statut' => 'termine',
                        'Duree' => '1h',
                        'Remarque' => 'Séance Conduite n°' . $j,
                    ]);
                }
            }

            // Scenario 3: Candidats 16-20 are in PARKING or beyond
            if ($idx >= 16) {
                for ($j = 11; $j <= 15; $j++) {
                    Seance::factory()->create([
                        'Id_Candidat' => $candidat->Id_Candidat,
                        'Id_Personnel' => $moniteurId,
                        'TypeSeance' => 'conduite',
                        'DateSeance' => fake()->dateTimeBetween('-2 months', '-1 month')->format('Y-m-d'),
                        'Statut' => 'termine',
                        'Duree' => '1h',
                    ]);
                }

                for ($j = 1; $j <= 5; $j++) {
                    Seance::factory()->create([
                        'Id_Candidat' => $candidat->Id_Candidat,
                        'Id_Personnel' => $moniteurId,
                        'TypeSeance' => 'parking',
                        'DateSeance' => fake()->dateTimeBetween('-1 month', '-1 week')->format('Y-m-d'),
                        'Statut' => 'termine',
                        'Duree' => '1h',
                        'Remarque' => 'Séance Parking n°' . $j,
                    ]);
                }
            }

            // Future session
            $futureType = $idx >= 16 ? 'parking' : ($idx >= 11 ? 'conduite' : 'code');
            Seance::factory()->create([
                'Id_Candidat' => $candidat->Id_Candidat,
                'Id_Personnel' => $moniteurId,
                'DateSeance' => fake()->dateTimeBetween('+1 week', '+1 month')->format('Y-m-d'),
                'Statut' => 'a_venir',
                'TypeSeance' => $futureType,
            ]);
        }
    }
}
