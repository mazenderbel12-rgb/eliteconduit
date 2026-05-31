<?php

namespace Database\Factories;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Notification>
 */
class NotificationFactory extends Factory
{
    protected $model = Notification::class;

    public function definition(): array
    {
        return [
            'Id_Utilisateur' => User::query()->inRandomOrder()->value('Id_Utilisateur') ?? User::factory(),
            'TypeNotification' => fake()->randomElement(['seance', 'paiement', 'examen', 'message']),
            'Titre' => fake()->sentence(3),
            'Message' => fake()->sentence(),
            'Lien' => '/'.fake()->randomElement(['seances', 'paiements', 'examens', 'messages']),
            'EstLue' => fake()->boolean(),
            'DateCreation' => fake()->dateTimeBetween('-7 days', 'now'),
            'DateLecture' => fake()->boolean(50) ? fake()->dateTimeBetween('-7 days', 'now') : null,
        ];
    }
}
