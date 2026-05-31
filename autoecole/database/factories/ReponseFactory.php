<?php

namespace Database\Factories;

use App\Models\Question;
use App\Models\Reponse;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reponse>
 */
class ReponseFactory extends Factory
{
    protected $model = Reponse::class;

    public function definition(): array
    {
        return [
            'Id_Question' => Question::query()->inRandomOrder()->value('Id_Question') ?? Question::factory(),
            'TexteReponse' => fake()->sentence(),
            'EstCorrecte' => fake()->boolean(35),
            'Ordre' => fake()->numberBetween(1, 3),
        ];
    }
}
