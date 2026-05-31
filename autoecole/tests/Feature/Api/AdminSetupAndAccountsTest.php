<?php

namespace Tests\Feature\Api;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\Support\BuildsActors;
use Tests\TestCase;

class AdminSetupAndAccountsTest extends TestCase
{
    use RefreshDatabase;
    use BuildsActors;

    public function test_setup_admin_creates_first_admin_only_once(): void
    {
        $this->createRole('administrateur');

        $payload = [
            'Nom' => 'Admin',
            'Prenom' => 'Root',
            'Email' => 'admin@autoecole.test',
            'Telephone' => '+21622123456',
            'DateDeNaissance' => '1990-01-01',
            'Login' => 'admin_root',
            'MotDePasse' => 'Admin@123',
        ];

        $this->postJson('/api/auth/setup-admin', $payload)->assertStatus(201);
        $this->postJson('/api/auth/setup-admin', $payload)->assertStatus(422);
    }

    public function test_admin_can_create_accounts(): void
    {
        $admin = $this->createUserWithRole('administrateur');
        $this->createRole('candidat');
        $this->createRole('moniteur');
        $this->createRole('personnel code');

        Sanctum::actingAs($admin);

        $this->postJson('/api/accounts/candidat', [
            'Nom' => 'Candidat',
            'Prenom' => 'One',
            'Email' => 'candidat.one@test.com',
            'Telephone' => '+21622111111',
            'DateDeNaissance' => '2000-01-01',
            'Login' => 'candidat_one',
            'MotDePasse' => 'Candidat@123',
        ])->assertStatus(201);

        $this->assertDatabaseHas('utilisateurs', ['Login' => 'candidat_one']);
    }

    public function test_non_admin_cannot_create_accounts(): void
    {
        $candidat = $this->createUserWithRole('candidat');
        $this->createRole('candidat');

        Sanctum::actingAs($candidat);

        $this->postJson('/api/accounts/candidat', [
            'Nom' => 'X',
            'Prenom' => 'Y',
            'Email' => 'x@y.z',
            'Telephone' => '+21622000000',
            'DateDeNaissance' => '2000-01-01',
            'Login' => 'xy',
            'MotDePasse' => 'Xy@12345',
        ])->assertStatus(403);
    }
}
