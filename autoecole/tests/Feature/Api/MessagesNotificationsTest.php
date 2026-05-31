<?php

namespace Tests\Feature\Api;

use App\Models\Seance;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\Support\BuildsActors;
use Tests\TestCase;

class MessagesNotificationsTest extends TestCase
{
    use RefreshDatabase;
    use BuildsActors;

    public function test_moniteur_can_send_message_to_his_candidate_and_candidate_reads_it(): void
    {
        [$candidatUser, $candidat] = $this->createCandidatActor();
        [$moniteurUser, $personnel] = $this->createPersonnelActor('moniteur', 'moniteur');

        Seance::factory()->create([
            'Id_Candidat' => $candidat->Id_Candidat,
            'Id_Personnel' => $personnel->Id_Personnel,
            'TypeSeance' => 'code',
            'Statut' => 'termine',
        ]);

        Sanctum::actingAs($moniteurUser);
        $send = $this->postJson('/api/messages', [
            'Id_Destinataire' => $candidatUser->Id_Utilisateur,
            'Contenu' => 'Bonjour candidat',
        ]);
        $send->assertStatus(201);
        $messageId = $send->json('Id_Message');

        Sanctum::actingAs($candidatUser);
        $this->getJson('/api/messages/'.$messageId)
            ->assertOk()
            ->assertJsonPath('EstLu', true);
    }

    public function test_user_can_create_notification_for_self(): void
    {
        [$candidatUser] = $this->createCandidatActor();
        Sanctum::actingAs($candidatUser);

        $this->postJson('/api/notifications', [
            'TypeNotification' => 'info',
            'Titre' => 'Test',
            'Message' => 'Notification test',
        ])->assertStatus(201);
    }
}

