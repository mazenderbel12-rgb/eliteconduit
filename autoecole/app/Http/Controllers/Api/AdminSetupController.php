<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\CreateAdminRequest;
use App\Models\Personnel;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdminSetupController extends Controller
{
    public function __invoke(CreateAdminRequest $request): JsonResponse
    {
        $adminRoleId = Role::query()
            ->where('NomRole', 'administrateur')
            ->value('Id_Role');

        if (!$adminRoleId) {
            throw ValidationException::withMessages([
                'role' => ['Role "administrateur" introuvable.'],
            ]);
        }

        $adminExists = User::query()->where('Id_Role', $adminRoleId)->exists();

        if ($adminExists) {
            return response()->json([
                'message' => 'Compte admin déja existe.',
            ], 403);
        }

        $data = $request->validated();

        $admin = DB::transaction(function () use ($data, $adminRoleId) {
            $user = User::query()->create([
                ...$data,
                'Id_Role' => $adminRoleId,
            ]);

            Personnel::query()->create([
                'Id_Utilisateur' => $user->Id_Utilisateur,
                'Fonction' => 'administrateur',
                'Id_Vehicule' => null,
            ]);

            return $user;
        });

        $token = $admin->createToken('admin-setup')->plainTextToken;

        return response()->json([
            'message' => 'Admin account created successfully.',
            'user' => $admin->load('role'),
            'token' => $token,
            'token_type' => 'Bearer',
        ], 201);
    }
}
