<?php

namespace Database\Factories;

use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Message>
 */
class MessageFactory extends Factory
{
    protected $model = Message::class;

    public function definition(): array
    {
        $expediteur = User::query()->inRandomOrder()->value('Id_Utilisateur') ?? User::factory();
        $destinataire = User::query()->inRandomOrder()->value('Id_Utilisateur') ?? User::factory();

        return [
            'Id_Expediteur' => $expediteur,
            'Id_Destinataire' => $destinataire,
            'Contenu' => fake()->sentence(),
            'EstLu' => fake()->boolean(),
            'DateEnvoi' => fake()->dateTimeBetween('-5 days', 'now'),
            'DateLecture' => fake()->boolean(60) ? fake()->dateTimeBetween('-4 days', 'now') : null,
        ];
    }
}
