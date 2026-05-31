<?php

namespace Database\Seeders;

use App\Models\Candidat;
use App\Models\QcmTest;
use App\Models\Resultat;
use Illuminate\Database\Seeder;

class ResultatsTableSeeder extends Seeder
{
    public function run(): void
    {
        $qcmId = QcmTest::query()->value('Id_qcmtests');
        $candidatId = Candidat::query()->value('Id_Candidat');

        if (!$qcmId || !$candidatId) {
            return;
        }

        Resultat::factory()->create([
            'Id_qcmtests' => $qcmId,
            'Id_Candidat' => $candidatId,
            'DateDebut' => '2026-02-20 10:00:00',
            'DateFin' => '2026-02-20 10:12:00',
            'Score' => 27,
            'Statut' => 'reussi',
        ]);
    }
}
