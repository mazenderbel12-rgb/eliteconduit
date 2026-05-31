<?php

namespace Database\Seeders;

use App\Models\Candidat;
use App\Models\Paiement;
use App\Models\Personnel;
use Illuminate\Database\Seeder;

class PaiementsTableSeeder extends Seeder
{
    public function run(): void
    {
        $personnelId = Personnel::query()->where('Fonction', 'personnel code')->value('Id_Personnel')
            ?? Personnel::query()->where('Fonction', 'moniteur')->value('Id_Personnel');
        $candidatIds = Candidat::query()->orderBy('Id_Candidat')->limit(2)->pluck('Id_Candidat')->values();

        if (!$personnelId || $candidatIds->count() < 2) {
            return;
        }

        Paiement::factory()->create([
            'Id_Candidat' => $candidatIds[0],
            'Id_Personnel' => $personnelId,
            'Montant' => 350.00,
            'Date_Paiement' => '2026-02-05',
            'Mode_Paiement' => 'cash',
            'Statut' => 'paye',
        ]);

        Paiement::factory()->create([
            'Id_Candidat' => $candidatIds[1],
            'Id_Personnel' => $personnelId,
            'Montant' => 220.00,
            'Date_Paiement' => '2026-02-18',
            'Mode_Paiement' => 'virement',
            'Statut' => 'en_attente',
        ]);
    }
}
