<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\CreateCandidatAccountRequest;
use App\Http\Requests\Api\CreateMoniteurAccountRequest;
use App\Http\Requests\Api\CreatePersonnelCodeAccountRequest;
use App\Models\Candidat;
use App\Models\Personnel;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\AccountCreated;
use Illuminate\Validation\ValidationException;

class AccountCreationController extends Controller
{
    public function createCandidat(CreateCandidatAccountRequest $request): JsonResponse
    {
        $data = $request->validated();
        $roleId = $this->resolveRoleId('candidat');

        $payload = DB::transaction(function () use ($data, $roleId): array {
            $user = User::query()->create([
                ...$data,
                'Id_Role' => $roleId,
            ]);

            $candidat = Candidat::query()->create([
                'Id_Utilisateur' => $user->Id_Utilisateur,
                'DateNaissance' => $data['DateDeNaissance'],
                'DateInscription' => now()->toDateString(),
                'HeureCode' => '0',
                'HeureConduite' => '0',
                'HeureParking' => '0',
                'Permis' => 0,
                'CodeValide' => 0,
                'ConduiteValide' => 0,
                'ParkingValide' => 0,
                'Niveau' => 'nouveau',
                'Id_Personnel' => $data['Id_Personnel'] ?? null,
            ]);

            return [$user, $candidat];
        });

        [$user, $candidat] = $payload;

        try {
            Mail::to($user->Email)->send(new AccountCreated($user, $data['MotDePasse']));
        } catch (\Throwable $e) {
            // Log error or ignore if mail server is down
        }

        return response()->json([
            'message' => 'Candidat account created successfully.',
            'user' => $user->load('role'),
            'candidat' => $candidat,
        ], 201);
    }

    public function createMoniteur(CreateMoniteurAccountRequest $request): JsonResponse
    {
        return $this->createPersonnelWithRole($request->validated(), 'moniteur', 'moniteur');
    }

    public function createPersonnelCode(CreatePersonnelCodeAccountRequest $request): JsonResponse
    {
        return $this->createPersonnelWithRole($request->validated(), 'personnel code', 'personnel code');
    }

    private function createPersonnelWithRole(array $data, string $roleName, string $fonction): JsonResponse
    {
        $roleId = $this->resolveRoleId($roleName);

        $payload = DB::transaction(function () use ($data, $roleId, $fonction): array {
            $user = User::query()->create([
                ...$data,
                'Id_Role' => $roleId,
            ]);

            $personnel = Personnel::query()->create([
                'Id_Utilisateur' => $user->Id_Utilisateur,
                'Fonction' => $fonction,
                'Id_Vehicule' => $data['Id_Vehicule'] ?? null,
            ]);

            return [$user, $personnel];
        });

        [$user, $personnel] = $payload;

        try {
            Mail::to($user->Email)->send(new AccountCreated($user, $data['MotDePasse']));
        } catch (\Throwable $e) {
            // Log error
        }

        return response()->json([
            'message' => ucfirst($fonction) . ' account created successfully.',
            'user' => $user->load('role'),
            'personnel' => $personnel,
        ], 201);
    }

    private function resolveRoleId(string $roleName): string
    {
        $id = Role::query()->where('NomRole', $roleName)->value('Id_Role');

        if (!$id) {
            throw ValidationException::withMessages([
                'role' => ['Role "' . $roleName . '" introuvable.'],
            ]);
        }

        return (string) $id;
    }
}
