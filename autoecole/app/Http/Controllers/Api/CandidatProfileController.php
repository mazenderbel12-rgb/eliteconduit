<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ChangeCandidatPasswordRequest;
use App\Http\Requests\Api\UpdateCandidatProfileRequest;
use App\Models\Candidat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CandidatProfileController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $user = $request->user()->load('role');
        $candidat = Candidat::query()
            ->where('Id_Utilisateur', $user->Id_Utilisateur)
            ->firstOrFail();

        $profileCandidat = collect($candidat->toArray())->except([
            'HeureCode',
            'HeureConduite',
            'HeureParking',
            'CodeValide',
            'ConduiteValide',
            'ParkingValide',
            'Permis',
            'Niveau',
        ]);

        return response()->json([
            'utilisateur' => $user,
            'candidat' => $profileCandidat,
        ]);
    }

    public function progression(Request $request): JsonResponse
    {
        // Ensure automatic statuses (like "termine" for past seances) are updated
        app(\App\Http\Controllers\Api\SeanceController::class)->syncStatuses();

        $candidat = Candidat::query()
            ->where('Id_Utilisateur', $request->user()->Id_Utilisateur)
            ->firstOrFail();

        return response()->json([
            'Niveau' => $candidat->Niveau,
            'HeureCode' => $candidat->HeureCode,
            'HeureConduite' => $candidat->HeureConduite,
            'HeureParking' => $candidat->HeureParking,
            'CodeValide' => (int) $candidat->CodeValide,
            'ConduiteValide' => (int) $candidat->ConduiteValide,
            'ParkingValide' => (int) $candidat->ParkingValide,
            'Permis' => (int) $candidat->Permis,
        ]);
    }

    public function update(UpdateCandidatProfileRequest $request): JsonResponse
    {
        $user = $request->user();
        $candidat = Candidat::query()
            ->where('Id_Utilisateur', $user->Id_Utilisateur)
            ->firstOrFail();

        $data = $request->validated();

        DB::transaction(function () use ($user, $candidat, $data): void {
            $userData = array_filter([
                'Nom' => $data['Nom'] ?? null,
                'Prenom' => $data['Prenom'] ?? null,
                'Email' => $data['Email'] ?? null,
                'Telephone' => $data['Telephone'] ?? null,
                'DateDeNaissance' => $data['DateDeNaissance'] ?? null,
                'Login' => $data['Login'] ?? null,
            ], static fn($value): bool => $value !== null);

            if (!empty($userData)) {
                $user->update($userData);
            }

            if (array_key_exists('DateDeNaissance', $data)) {
                $candidat->update([
                    'DateNaissance' => $data['DateDeNaissance'],
                ]);
            }
        });

        return response()->json([
            'message' => 'Profil mis a jour.',
            'utilisateur' => $user->fresh()->load('role'),
            'candidat' => $candidat->fresh(),
        ]);
    }

    public function changePassword(ChangeCandidatPasswordRequest $request): JsonResponse
    {
        $user = $request->user();
        $data = $request->validated();

        if (!Hash::check($data['current_password'], $user->MotDePasse)) {
            return response()->json([
                'message' => 'Changement mot de passe refuse.',
                'reason' => 'Ancien mot de passe incorrect.',
                'errors' => [
                    'current_password' => 'Ancien mot de passe incorrect.',
                ],
            ], 422);
        }

        $user->update([
            'MotDePasse' => $data['new_password'],
        ]);

        return response()->json([
            'message' => 'Mot de passe mis a jour.',
        ]);
    }
}
