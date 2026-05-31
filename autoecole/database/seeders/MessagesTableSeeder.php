<?php

namespace Database\Seeders;

use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Seeder;

class MessagesTableSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('Login', 'admin')->first();
        $moniteur = User::query()->where('Login', 'personnel2')->first();
        $candidat = User::query()->where('Login', 'candidat1')->first();

        if (!$moniteur || !$candidat) {
            return;
        }

        Message::factory()->create([
            'Id_Expediteur' => ($admin?->Id_Utilisateur) ?? $moniteur->Id_Utilisateur,
            'Id_Destinataire' => $candidat->Id_Utilisateur,
            'Contenu' => 'Bienvenue dans la plateforme auto-ecole.',
            'EstLu' => 1,
            'DateEnvoi' => '2026-02-21 09:00:00',
            'DateLecture' => '2026-02-21 09:05:00',
        ]);

        Message::factory()->create([
            'Id_Expediteur' => $candidat->Id_Utilisateur,
            'Id_Destinataire' => $moniteur->Id_Utilisateur,
            'Contenu' => 'Je veux planifier une seance de conduite.',
            'EstLu' => 0,
            'DateEnvoi' => '2026-02-22 16:00:00',
            'DateLecture' => null,
        ]);
    }
}
