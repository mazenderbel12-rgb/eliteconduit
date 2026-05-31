<?php

namespace Tests\Feature;

use App\Models\Candidat;
use App\Models\Personnel;
use App\Models\Role;
use App\Models\Seance;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SeanceReservationFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_candidat_can_reserve_code_seance_as_pending(): void
    {
        [$candidatUser, $candidat] = $this->createCandidatActor();

        Sanctum::actingAs($candidatUser);

        $response = $this->postJson('/api/seances', [
            'TypeSeance' => 'code',
            'DateSeance' => '2026-03-20',
            'HeureSeance' => '10:00:00',
            'Duree' => '1h',
            'Remarque' => 'Demande test',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('seance.Statut', 'en_attente')
            ->assertJsonPath('seance.Id_Candidat', $candidat->Id_Candidat);

        $this->assertDatabaseHas('seances', [
            'Id_Candidat' => $candidat->Id_Candidat,
            'TypeSeance' => 'code',
            'Statut' => 'en_attente',
        ]);
    }

    public function test_candidat_cannot_reserve_conduite_before_code_validation(): void
    {
        [$candidatUser] = $this->createCandidatActor();

        Sanctum::actingAs($candidatUser);

        $response = $this->postJson('/api/seances', [
            'TypeSeance' => 'conduite',
            'DateSeance' => '2026-03-20',
            'HeureSeance' => '10:00:00',
            'Duree' => '1h',
        ]);

        $response->assertStatus(422);
    }

    public function test_moniteur_can_confirm_pending_seance(): void
    {
        [, $candidat] = $this->createCandidatActor();
        [$moniteurUser, $moniteurPersonnel] = $this->createPersonnelActor('moniteur', 'moniteur');

        $seance = Seance::factory()->create([
            'Id_Candidat' => $candidat->Id_Candidat,
            'Id_Personnel' => null,
            'TypeSeance' => 'code',
            'Statut' => 'en_attente',
        ]);

        Sanctum::actingAs($moniteurUser);

        $response = $this->patchJson('/api/seances/'.$seance->Id_Seance.'/confirm');

        $response->assertStatus(200)
            ->assertJsonPath('message', 'Seance confirmee.')
            ->assertJsonPath('seance.Id_Personnel', $moniteurPersonnel->Id_Personnel);

        $this->assertDatabaseMissing('seances', [
            'Id_Seance' => $seance->Id_Seance,
            'Statut' => 'en_attente',
        ]);
    }

    public function test_personnel_code_cannot_confirm_conduite_seance(): void
    {
        [, $candidat] = $this->createCandidatActor();
        [$personnelCodeUser] = $this->createPersonnelActor('personnel code', 'personnel code');

        $seance = Seance::factory()->create([
            'Id_Candidat' => $candidat->Id_Candidat,
            'Id_Personnel' => null,
            'TypeSeance' => 'conduite',
            'Statut' => 'en_attente',
        ]);

        Sanctum::actingAs($personnelCodeUser);

        $response = $this->patchJson('/api/seances/'.$seance->Id_Seance.'/confirm');

        $response->assertStatus(403);
    }

    public function test_moniteur_can_refuse_pending_seance(): void
    {
        [, $candidat] = $this->createCandidatActor();
        [$moniteurUser, $moniteurPersonnel] = $this->createPersonnelActor('moniteur', 'moniteur');

        $seance = Seance::factory()->create([
            'Id_Candidat' => $candidat->Id_Candidat,
            'Id_Personnel' => null,
            'TypeSeance' => 'code',
            'Statut' => 'en_attente',
            'Remarque' => 'Demande initiale',
        ]);

        Sanctum::actingAs($moniteurUser);

        $response = $this->patchJson('/api/seances/'.$seance->Id_Seance.'/refuse', [
            'MotifRefus' => 'Planning complet',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('message', 'Seance refusee.');

        $this->assertDatabaseHas('seances', [
            'Id_Seance' => $seance->Id_Seance,
            'Id_Personnel' => $moniteurPersonnel->Id_Personnel,
            'Statut' => 'annule',
        ]);
    }

    private function createCandidatActor(): array
    {
        $role = Role::factory()->create(['NomRole' => 'candidat']);
        $user = User::factory()->create(['Id_Role' => $role->Id_Role]);
        $candidat = Candidat::factory()->create([
            'Id_Utilisateur' => $user->Id_Utilisateur,
            'CodeValide' => 0,
            'ConduiteValide' => 0,
            'ParkingValide' => 0,
            'Permis' => 0,
        ]);

        return [$user, $candidat];
    }

    private function createPersonnelActor(string $roleName, string $fonction): array
    {
        $role = Role::factory()->create(['NomRole' => $roleName]);
        $user = User::factory()->create(['Id_Role' => $role->Id_Role]);
        $personnel = Personnel::factory()->create([
            'Id_Utilisateur' => $user->Id_Utilisateur,
            'Fonction' => $fonction,
        ]);

        return [$user, $personnel];
    }
}

