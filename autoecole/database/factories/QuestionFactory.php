<?php

namespace Database\Factories;

use App\Models\QcmTest;
use App\Models\Question;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Question>
 */
class QuestionFactory extends Factory
{
    protected $model = Question::class;

    public function definition(): array
    {
        return [
            'Id_qcmtests' => QcmTest::query()->inRandomOrder()->value('Id_qcmtests') ?? QcmTest::factory(),
            'QuestionText' => fake()->sentence().' ?',
            'ImageQuestion' => 'questions/'.fake()->numberBetween(1, 30).'.jpg',
            'Ordre' => fake()->numberBetween(1, 30),
        ];
    }
}
