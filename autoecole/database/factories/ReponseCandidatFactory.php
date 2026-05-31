<?php

namespace Database\Factories;

use App\Models\Question;
use App\Models\Reponse;
use App\Models\ReponseCandidat;
use App\Models\Resultat;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReponseCandidat>
 */
class ReponseCandidatFactory extends Factory
{
    protected $model = ReponseCandidat::class;

    public function definition(): array
    {
        return [
            'Id_Resultat' => Resultat::query()->inRandomOrder()->value('Id_Resultat') ?? Resultat::factory(),
            'Id_Question' => Question::query()->inRandomOrder()->value('Id_Question') ?? Question::factory(),
            'Id_Reponse' => Reponse::query()->inRandomOrder()->value('Id_Reponse') ?? Reponse::factory(),
        ];
    }
}
