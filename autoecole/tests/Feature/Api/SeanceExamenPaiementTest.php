<?php

namespace Tests\Feature\Api;

use App\Models\Seance;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\Support\BuildsActors;
use Tests\TestCase;

class SeanceExamenPaiementTest extends TestCase
{
    use RefreshDatabase;
    use BuildsActors;

    public function test_end_to_end_seance_reservation_confirm_and_refuse(): void
    {
        [$candidatUser, $candidat] = $this->createCandidatActor();
        [$moniteurUser] = $this->createPersonnelActor('moniteur', 'moniteur');

        Sanctum::actingAs($candidatUser);
        $reserve = $this->postJson('/api/seances', [
            'TypeSeance' => 'code',
            'DateSeance' => '2026-03-20',
            'HeureSeance' => '10:00:00',
            'Duree' => '1h',
        ]);
        $reserve->assertStatus(201)->assertJsonPath('seance.Statut', 'en_attente');
        $seanceId = $reserve->json('seance.Id_Seance');

        Sanctum::actingAs($moniteurUser);
        $this->patchJson('/api/seances/'.$seanceId.'/confirm')->assertOk();

        Sanctum::actingAs($candidatUser);
        $reserve2 = $this->postJson('/api/seances', [
            'TypeSeance' => 'code',
            'DateSeance' => '2026-03-21',
            'HeureSeance' => '11:00:00',
            'Duree' => '1h',
        ]);
        $reserve2Id = $reserve2->json('seance.Id_Seance');

        Sanctum::actingAs($moniteurUser);
        $this->patchJson('/api/seances/'.$reserve2Id.'/refuse', [
            'MotifRefus' => 'Planning complet',
        ])->assertOk()->assertJsonPath('message', 'Seance refusee.');
    }

    public function test_moniteur_can_create_code_exam_after_completed_code_hours(): void
    {
        [, $candidat] = $this->createCandidatActor();
        [$moniteurUser, $personnel] = $this->createPersonnelActor('moniteur', 'moniteur');

        Seance::factory()->create([
            'Id_Candidat' => $candidat->Id_Candidat,
            'Id_Personnel' => $personnel->Id_Personnel,
            'TypeSeance' => 'code',
            'Statut' => 'termine',
            'Duree' => '2h',
        ]);

        Sanctum::actingAs($moniteurUser);
        $this->postJson('/api/examens', [
            'Id_Candidat' => $candidat->Id_Candidat,
            'Id_Personnel' => $personnel->Id_Personnel,
            'DateExamen' => '2026-03-25',
            'HeureExamen' => '09:00:00',
            'TypeExamen' => 'code',
            'Lieu' => 'Centre test',
            'Resultat' => 'reussi',
        ])->assertStatus(201);
    }

    public function test_personnel_code_can_create_paiement_for_candidate(): void
    {
        [, $candidat] = $this->createCandidatActor();
        [$personnelCodeUser, $personnelCode] = $this->createPersonnelActor('personnel code', 'personnel code');

        Sanctum::actingAs($personnelCodeUser);
        $this->postJson('/api/paiements', [
            'Id_Candidat' => $candidat->Id_Candidat,
            'Id_Personnel' => $personnelCode->Id_Personnel,
            'Montant' => 120.50,
            'Date_Paiement' => '2026-03-10',
            'Mode_Paiement' => 'cash',
            'Statut' => 'en_attente',
        ])->assertStatus(201);
    }
}
