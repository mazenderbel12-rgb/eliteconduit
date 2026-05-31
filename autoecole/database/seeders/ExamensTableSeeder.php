<?php

namespace Database\Seeders;

use App\Models\Candidat;
use App\Models\Examen;
use App\Models\Personnel;
use App\Services\CandidatProgressionService;
use Illuminate\Database\Seeder;

class ExamensTableSeeder extends Seeder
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

            if ($idx >= 6 && $idx <= 10) {
                Examen::factory()->create([
                    'Id_Candidat' => $candidat->Id_Candidat,
                    'Id_Personnel' => $moniteurId,
                    'TypeExamen' => 'code',
                    'DateExamen' => fake()->dateTimeBetween('-4 months', '-3 months')->format('Y-m-d'),
                    'Resultat' => 'echec',
                    'Lieu' => 'Tunis Centre',
                ]);
            }

            if ($idx >= 11) {
                if ($idx % 2 == 0) {
                    Examen::factory()->create([
                        'Id_Candidat' => $candidat->Id_Candidat,
                        'Id_Personnel' => $moniteurId,
                        'TypeExamen' => 'code',
                        'DateExamen' => fake()->dateTimeBetween('-5 months', '-4 months')->format('Y-m-d'),
                        'Resultat' => 'echec',
                        'Lieu' => 'Tunis Centre',
                    ]);
                }

                Examen::factory()->create([
                    'Id_Candidat' => $candidat->Id_Candidat,
                    'Id_Personnel' => $moniteurId,
                    'TypeExamen' => 'code',
                    'DateExamen' => fake()->dateTimeBetween('-4 months', '-3 months')->format('Y-m-d'),
                    'Resultat' => 'reussi',
                    'Lieu' => 'Tunis Centre',
                ]);
            }

            if ($idx >= 16) {
                Examen::factory()->create([
                    'Id_Candidat' => $candidat->Id_Candidat,
                    'Id_Personnel' => $moniteurId,
                    'TypeExamen' => 'conduite',
                    'DateExamen' => fake()->dateTimeBetween('-2 months', '-1 month')->format('Y-m-d'),
                    'Resultat' => 'reussi',
                    'Lieu' => 'Tunis Circuit',
                ]);
            }

            if ($idx >= 19) {
                Examen::factory()->create([
                    'Id_Candidat' => $candidat->Id_Candidat,
                    'Id_Personnel' => $moniteurId,
                    'TypeExamen' => 'parking',
                    'DateExamen' => fake()->dateTimeBetween('-1 week', 'now')->format('Y-m-d'),
                    'Resultat' => 'reussi',
                    'Lieu' => 'Tunis Parking',
                ]);
            }
        }

        $progression = app(CandidatProgressionService::class);
        foreach ($candidats as $candidat) {
            $progression->sync((string) $candidat->Id_Candidat);
        }
    }
}

