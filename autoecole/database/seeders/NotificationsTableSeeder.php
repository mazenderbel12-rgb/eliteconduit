<?php

namespace Database\Seeders;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Seeder;

class NotificationsTableSeeder extends Seeder
{
    public function run(): void
    {
        $candidatUserId = User::query()->where('Login', 'candidat1')->firstOrFail()->Id_Utilisateur;
        $personnelUserId = User::query()->where('Login', 'personnel2')->firstOrFail()->Id_Utilisateur;

        Notification::factory()->create([
            'Id_Utilisateur' => $candidatUserId,
            'TypeNotification' => 'seance',
            'Titre' => 'Seance confirmee',
            'Message' => 'Votre seance de conduite est confirmee pour demain.',
            'Lien' => '/seances',
            'EstLue' => 0,
            'DateCreation' => '2026-02-23 08:00:00',
            'DateLecture' => null,
        ]);

        Notification::factory()->create([
            'Id_Utilisateur' => $personnelUserId,
            'TypeNotification' => 'paiement',
            'Titre' => 'Paiement en attente',
            'Message' => 'Un paiement candidat est en attente de validation.',
            'Lien' => '/paiements',
            'EstLue' => 1,
            'DateCreation' => '2026-02-23 07:00:00',
            'DateLecture' => '2026-02-23 07:15:00',
        ]);
    }
}
