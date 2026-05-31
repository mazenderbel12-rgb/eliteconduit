<?php

namespace Database\Factories;

use App\Models\QcmTest;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<QcmTest>
 */
class QcmTestFactory extends Factory
{
    protected $model = QcmTest::class;

    public function definition(): array
    {
        return [
            'Titre' => 'QCM '.fake()->words(3, true),
            'Description' => fake()->sentence(),
            'DureeMinutes' => fake()->numberBetween(10, 60),
        ];
    }
}
