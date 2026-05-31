<?php

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\Support\BuildsActors;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;
    use BuildsActors;

    public function test_login_success_returns_token(): void
    {
        $user = $this->createUserWithRole('administrateur', 'Admin@123');

        $response = $this->postJson('/api/auth/login', [
            'login' => $user->Login,
            'password' => 'Admin@123',
        ]);

        $response->assertOk()->assertJsonStructure(['token', 'token_type', 'user']);
    }

    public function test_login_invalid_credentials_returns_401(): void
    {
        $user = $this->createUserWithRole('administrateur', 'Admin@123');

        $response = $this->postJson('/api/auth/login', [
            'login' => $user->Login,
            'password' => 'Wrong@123',
        ]);

        $response->assertStatus(401)->assertJsonPath('message', 'Login ou mot de passe incorrect.');
    }

    public function test_me_requires_auth_and_returns_user_when_authenticated(): void
    {
        $user = $this->createUserWithRole('candidat');

        $this->getJson('/api/auth/me')->assertStatus(401);

        Sanctum::actingAs($user);
        $this->getJson('/api/auth/me')->assertOk()->assertJsonPath('Id_Utilisateur', $user->Id_Utilisateur);
    }
}

