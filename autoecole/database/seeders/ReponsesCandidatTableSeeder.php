<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Models\Reponse;
use App\Models\ReponseCandidat;
use App\Models\Resultat;
use Illuminate\Database\Seeder;

class ReponsesCandidatTableSeeder extends Seeder
{
    public function run(): void
    {
        $resultatId = Resultat::query()->value('Id_Resultat');
        $questionIds = Question::query()->orderBy('Ordre')->pluck('Id_Question');
        $reponsesCandidat = [];

        foreach ($questionIds as $index => $questionId) {
            $bonneReponseId = Reponse::query()
                ->where('Id_Question', $questionId)
                ->where('Ordre', 1)
                ->value('Id_Reponse');
            $mauvaiseReponseId = Reponse::query()
                ->where('Id_Question', $questionId)
                ->where('Ordre', 2)
                ->value('Id_Reponse');

            $reponsesCandidat[] = [
                'Id_Resultat' => $resultatId,
                'Id_Question' => $questionId,
                'Id_Reponse' => $index < 27 ? $bonneReponseId : $mauvaiseReponseId,
            ];
        }

        foreach ($reponsesCandidat as $row) {
            ReponseCandidat::factory()->create($row);
        }
    }
}
