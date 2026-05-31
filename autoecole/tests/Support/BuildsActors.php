<?php

namespace Tests\Support;

use App\Models\Candidat;
use App\Models\Personnel;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

trait BuildsActors
{
    protected function createRole(string $name): Role
    {
        return Role::query()->firstOrCreate(['NomRole' => $name], ['NomRole' => $name]);
    }

    protected function createUserWithRole(string $roleName, string $password = 'Password@123'): User
    {
        $role = $this->createRole($roleName);

        return User::factory()->create([
            'Id_Role' => $role->Id_Role,
            'MotDePasse' => Hash::make($password),
        ]);
    }

    protected function createCandidatActor(string $password = 'Candidat@123'): array
    {
        $user = $this->createUserWithRole('candidat', $password);
        $candidat = Candidat::factory()->create([
            'Id_Utilisateur' => $user->Id_Utilisateur,
            'CodeValide' => 0,
            'ConduiteValide' => 0,
            'ParkingValide' => 0,
            'Permis' => 0,
        ]);

        return [$user, $candidat];
    }

    protected function createPersonnelActor(string $roleName, string $fonction, string $password = 'Password@123'): array
    {
        $user = $this->createUserWithRole($roleName, $password);
        $personnel = Personnel::factory()->create([
            'Id_Utilisateur' => $user->Id_Utilisateur,
            'Fonction' => $fonction,
        ]);

        return [$user, $personnel];
    }
}

