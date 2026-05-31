<?php

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\Support\BuildsActors;
use Tests\TestCase;

class CandidatProfileTest extends TestCase
{
    use RefreshDatabase;
    use BuildsActors;

    public function test_candidat_can_show_profile_and_progression(): void
    {
        [$user] = $this->createCandidatActor();
        Sanctum::actingAs($user);

        $this->getJson('/api/candidat/profile')->assertOk()->assertJsonStructure(['utilisateur', 'candidat']);
        $this->getJson('/api/candidat/progression')->assertOk()->assertJsonStructure([
            'Niveau',
            'HeureCode',
            'HeureConduite',
            'HeureParking',
            'CodeValide',
            'ConduiteValide',
            'ParkingValide',
            'Permis',
        ]);
    }

    public function test_candidat_can_update_profile(): void
    {
        [$user] = $this->createCandidatActor();
        Sanctum::actingAs($user);

        $this->putJson('/api/candidat/profile', [
            'Nom' => 'NouveauNom',
            'Prenom' => 'NouveauPrenom',
            'Email' => 'new.candidat@test.com',
            'Telephone' => '+21622999999',
            'DateDeNaissance' => '1999-01-01',
            'Login' => 'new_login_test',
        ])->assertOk()->assertJsonPath('message', 'Profil mis a jour.');
    }

    public function test_candidat_can_change_password_with_valid_current_password(): void
    {
        [$user] = $this->createCandidatActor('Old@12345');
        Sanctum::actingAs($user);

        $this->putJson('/api/candidat/profile/password', [
            'current_password' => 'Old@12345',
            'new_password' => 'New@12345',
            'new_password_confirmation' => 'New@12345',
        ])->assertOk()->assertJsonPath('message', 'Mot de passe mis a jour.');
    }
}

