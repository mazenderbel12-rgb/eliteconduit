<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Models\Candidat;
use App\Models\Personnel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UtilisateurController extends ApiCrudController
{
    protected string $modelClass = User::class;

    public function show(string $id): JsonResponse
    {
        $user = User::with(['role', 'candidat', 'personnel.candidats', 'personnel.vehicule'])
            ->where('Id_Utilisateur', $id)
            ->firstOrFail();

        if ($user->personnel) {
            $user->assigned_candidates = $user->personnel->candidats;
        }

        $user->role_name = $user->role->NomRole ?? 'candidat';
        return response()->json($user);
    }

    public function index(): JsonResponse
    {
        $request = request();
        $query = User::with(['role', 'candidat', 'personnel.candidats', 'personnel.vehicule']);

        $user = auth()->user();
        $roleName = mb_strtolower(trim($user->role->NomRole ?? ''));
        $isAdmin = in_array($roleName, ['admin', 'administrateur']);
        $personnelId = $user->personnel->Id_Personnel ?? null;

        // Ownership filtering for monitors and code personnel
        if (!$isAdmin && in_array($roleName, ['moniteur', 'personnel code'])) {
            if ($personnelId) {
                // Strictly only candidates directly assigned to this monitor by the admin
                $cIds = Candidat::where('Id_Personnel', $personnelId)->pluck('Id_Candidat')->toArray();

                if (!empty($cIds)) {
                    $query->whereHas('candidat', function ($q) use ($cIds) {
                        $q->whereIn('Id_Candidat', $cIds);
                    });
                } else {
                    return response()->json([]);
                }
            } else {
                return response()->json([]);
            }
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('Nom', 'like', "%$s%")
                    ->orWhere('Prenom', 'like', "%$s%")
                    ->orWhere('Email', 'like', "%$s%")
                    ->orWhere('Telephone', 'like', "%$s%");
            });
        }

        $users = $query->get()->map(function ($u) {
            $u->role_name = $u->role->NomRole ?? 'candidat';
            if ($u->personnel) {
                $u->assigned_candidates = $u->personnel->candidats;
            }
            return $u;
        });

        return response()->json($users);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        try {
            DB::transaction(function () use ($request, $id) {
                $user = User::where('Id_Utilisateur', $id)->firstOrFail();

                // Process Image if it's base64
                $imagePath = $user->image;
                if ($request->has('image')) {
                    $imageData = $request->input('image');
                    if ($imageData && preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {
                        $data = substr($imageData, strpos($imageData, ',') + 1);
                        $type = strtolower($type[1]); // jpg, png, gif
                        
                        $data = base64_decode($data);
                        $imageName = 'profile_' . $id . '_' . time() . '.' . $type;
                        if (!file_exists(public_path('profiles'))) {
                            mkdir(public_path('profiles'), 0777, true);
                        }
                        file_put_contents(public_path('profiles/' . $imageName), $data);
                        $imagePath = 'profiles/' . $imageName;
                    } elseif (empty($imageData) || $imageData === 'null') {
                        if ($user->image && file_exists(public_path($user->image))) {
                            @unlink(public_path($user->image));
                        }
                        $imagePath = null;
                    } else {
                        $imagePath = $imageData;
                    }
                }

                // 1. Update Core User Info
                $user->update([
                    'Nom' => $request->input('Nom', $user->Nom),
                    'Prenom' => $request->input('Prenom', $user->Prenom),
                    'Email' => $request->input('Email', $user->Email),
                    'Telephone' => $request->input('Telephone', $user->Telephone),
                    'Login' => $request->input('Login', $user->Login),
                    'DateDeNaissance' => $request->input('DateDeNaissance', $user->DateDeNaissance),
                    'image' => $imagePath,
                ]);

                // 2. Update Role-Specific Data (Candidat)
                if ($user->candidat) {
                    $user->candidat->update([
                        'HeureCode' => (int) $request->input('HeureCode', $user->candidat->HeureCode),
                        'HeureConduite' => (int) $request->input('HeureConduite', $user->candidat->HeureConduite),
                        'HeureParking' => (int) $request->input('HeureParking', $user->candidat->HeureParking),
                        'Permis' => (bool) $request->input('Permis', $user->candidat->Permis),
                        'CodeValide' => (bool) $request->input('CodeValide', $user->candidat->CodeValide),
                        'ConduiteValide' => (bool) $request->input('ConduiteValide', $user->candidat->ConduiteValide),
                        'ParkingValide' => (bool) $request->input('ParkingValide', $user->candidat->ParkingValide),
                        'Niveau' => $request->input('Niveau', $user->candidat->Niveau),
                        'Id_Personnel' => $request->has('Id_Personnel') ? ($request->input('Id_Personnel') ?: null) : $user->candidat->Id_Personnel,
                    ]);
                }

                // 3. Update Role-Specific Data (Personnel)
                if ($user->personnel) {
                    $user->personnel->update([
                        'Fonction' => $request->input('Fonction', $user->personnel->Fonction),
                        'Id_Vehicule' => $request->input('Id_Vehicule', $user->personnel->Id_Vehicule),
                    ]);
                }
            });

            // Fetch fresh data with all relations loaded for the response
            $updatedUser = User::with(['role', 'candidat', 'personnel.candidats', 'personnel.vehicule'])
                ->where('Id_Utilisateur', $id)
                ->firstOrFail();

            if ($updatedUser->personnel) {
                $updatedUser->assigned_candidates = $updatedUser->personnel->candidats;
            }

            return response()->json($updatedUser);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function destroy(string $id): JsonResponse
    {
        try {
            $user = User::where('Id_Utilisateur', $id)->first();
            if (!$user) {
                return response()->json(['status' => 'already_deleted'], 200);
            }
            $user->delete();
            return response()->json(['status' => 'deleted']);
        } catch (\Throwable $e) {
            // Check if user was actually deleted despite the error
            if (!User::where('Id_Utilisateur', $id)->exists()) {
                return response()->json(['status' => 'deleted', 'warning' => $e->getMessage()]);
            }
            return response()->json(['error' => 'Deletion failed: ' . $e->getMessage()], 500);
        }
    }
}
