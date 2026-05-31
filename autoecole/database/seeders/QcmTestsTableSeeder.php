<?php

namespace Database\Seeders;

use App\Models\QcmTest;
use Illuminate\Database\Seeder;

class QcmTestsTableSeeder extends Seeder
{
    public function run(): void
    {
        QcmTest::factory()->create([
            'Titre' => 'QCM Code Route - Niveau Facile',
            'Description' => 'Test débutant de 30 questions. Chaque bonne réponse vaut 1 point. Score maximal : 30. Seuil de réussite : 24/30.',
            'DureeMinutes' => 15,
        ]);

        QcmTest::factory()->create([
            'Titre' => 'QCM Code Route - Niveau Moyen',
            'Description' => 'Test intermédiaire de 30 questions. Approfondissez vos connaissances du code. Seuil de réussite : 24/30.',
            'DureeMinutes' => 15,
        ]);

        QcmTest::factory()->create([
            'Titre' => 'QCM Code Route - Niveau Difficile',
            'Description' => 'Test expert de 30 questions. Testez vos limites sur les situations complexes. Seuil de réussite : 24/30.',
            'DureeMinutes' => 15,
        ]);
    }
}
