<?php

namespace App\Http\Controllers\Api;

use App\Models\Candidat;
use App\Models\Examen;
use App\Models\Personnel;
use App\Models\Seance;
use App\Models\User;
use App\Models\Vehicule;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MoniteurDashboardController
{
    public function show(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized.'], 401);
        }

        $role = mb_strtolower(trim((string) optional($user->role)->NomRole));
        if ($role !== 'moniteur') {
            return response()->json(['message' => 'Forbidden: role not allowed.'], 403);
        }

        $personnel = Personnel::query()
            ->where('Id_Utilisateur', $user->Id_Utilisateur)
            ->first();

        if (!$personnel) {
            return response()->json(['message' => 'Personnel introuvable.'], 404);
        }

        $this->syncAutomaticStatusesForPersonnel((string) $personnel->Id_Personnel);

        $seances = Seance::query()
            ->where('Id_Personnel', $personnel->Id_Personnel)
            ->get();

        $candidatIds = $seances->pluck('Id_Candidat')->filter()->unique()->values();
        $vehiculeIds = $seances->pluck('Id_Vehicule')->filter()->unique()->values();

        $codeValidatedIds = Candidat::query()
            ->where('CodeValide', 1)
            ->pluck('Id_Candidat')
            ->filter()
            ->unique()
            ->values();

        $allCandidateIds = $candidatIds->merge($codeValidatedIds)->unique()->values();

        $candidats = $allCandidateIds->isEmpty()
            ? collect()
            : Candidat::query()->whereIn('Id_Candidat', $allCandidateIds)->get();

        $userIds = $candidats->pluck('Id_Utilisateur')->filter()->unique()->values();
        $userIds = $userIds->push($user->Id_Utilisateur)->unique()->values();

        $utilisateurs = $userIds->isEmpty()
            ? collect()
            : User::query()->whereIn('Id_Utilisateur', $userIds)->get();

        $vehicules = $vehiculeIds->isEmpty()
            ? collect()
            : Vehicule::query()->whereIn('Id_Vehicule', $vehiculeIds)->get();

        return response()->json([
            'user' => $user,
            'personnel' => $personnel,
            'seances' => $seances,
            'candidats' => $candidats,
            'utilisateurs' => $utilisateurs,
            'vehicules' => $vehicules,
        ]);
    }

    public function showPersonnelCode(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized.'], 401);
        }

        $role = mb_strtolower(trim((string) optional($user->role)->NomRole));
        $normalizedRole = trim(str_replace('_', ' ', $role));
        if (!in_array($normalizedRole, ['personnel code'], true)) {
            return response()->json(['message' => 'Forbidden: role not allowed.'], 403);
        }

        $personnel = Personnel::query()
            ->where('Id_Utilisateur', $user->Id_Utilisateur)
            ->first();

        if (!$personnel) {
            return response()->json(['message' => 'Personnel introuvable.'], 404);
        }

        $this->syncAutomaticStatusesForPersonnel((string) $personnel->Id_Personnel);

        $seances = Seance::query()
            ->where(function ($q) use ($personnel): void {
                $q->where('Id_Personnel', $personnel->Id_Personnel)
                    ->where('TypeSeance', 'code')
                    ->orWhere(function ($sub): void {
                        $sub->where('Statut', 'en_attente')
                            ->where('TypeSeance', 'code');
                    });
            })
            ->get();

        // Personnel code should not see candidates who already validated code.
        $candidats = Candidat::query()
            ->where(function ($q): void {
                $q->whereNull('CodeValide')
                    ->orWhere('CodeValide', 0);
            })
            ->get();

        $userIds = $candidats->pluck('Id_Utilisateur')->filter()->unique()->values();
        $userIds = $userIds->push($user->Id_Utilisateur)->unique()->values();

        $utilisateurs = $userIds->isEmpty()
            ? collect()
            : User::query()->whereIn('Id_Utilisateur', $userIds)->get();

        return response()->json([
            'user' => $user,
            'personnel' => $personnel,
            'seances' => $seances,
            'candidats' => $candidats,
            'utilisateurs' => $utilisateurs,
            'vehicules' => [],
        ]);
    }

    public function examensPlanning(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized.'], 401);
        }

        $role = mb_strtolower(trim((string) optional($user->role)->NomRole));
        if ($role !== 'moniteur') {
            return response()->json(['message' => 'Forbidden: role not allowed.'], 403);
        }

        $personnel = Personnel::query()
            ->where('Id_Utilisateur', $user->Id_Utilisateur)
            ->first();

        if (!$personnel) {
            return response()->json(['message' => 'Personnel introuvable.'], 404);
        }

        $examens = Examen::query()
            ->where('Id_Personnel', $personnel->Id_Personnel)
            ->get();

        $candidatIds = $examens->pluck('Id_Candidat')->filter()->unique()->values();
        $candidats = $candidatIds->isEmpty()
            ? collect()
            : Candidat::query()->whereIn('Id_Candidat', $candidatIds)->get();

        $userIds = $candidats->pluck('Id_Utilisateur')->filter()->unique()->values();
        $userIds = $userIds->push($user->Id_Utilisateur)->unique()->values();

        $utilisateurs = $userIds->isEmpty()
            ? collect()
            : User::query()->whereIn('Id_Utilisateur', $userIds)->get();

        return response()->json([
            'user' => $user,
            'personnel' => $personnel,
            'examens' => $examens,
            'candidats' => $candidats,
            'utilisateurs' => $utilisateurs,
        ]);
    }

    public function examensPlanningPersonnelCode(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized.'], 401);
        }

        $role = mb_strtolower(trim((string) optional($user->role)->NomRole));
        $normalizedRole = trim(str_replace('_', ' ', $role));
        if (!in_array($normalizedRole, ['personnel code'], true)) {
            return response()->json(['message' => 'Forbidden: role not allowed.'], 403);
        }

        $personnel = Personnel::query()
            ->where('Id_Utilisateur', $user->Id_Utilisateur)
            ->first();

        if (!$personnel) {
            return response()->json(['message' => 'Personnel introuvable.'], 404);
        }

        $examens = Examen::query()
            ->where('Id_Personnel', $personnel->Id_Personnel)
            ->where('TypeExamen', 'code')
            ->get();

        $candidatIds = $examens->pluck('Id_Candidat')->filter()->unique()->values();
        $candidats = $candidatIds->isEmpty()
            ? collect()
            : Candidat::query()->whereIn('Id_Candidat', $candidatIds)->get();

        $userIds = $candidats->pluck('Id_Utilisateur')->filter()->unique()->values();
        $userIds = $userIds->push($user->Id_Utilisateur)->unique()->values();

        $utilisateurs = $userIds->isEmpty()
            ? collect()
            : User::query()->whereIn('Id_Utilisateur', $userIds)->get();

        return response()->json([
            'user' => $user,
            'personnel' => $personnel,
            'examens' => $examens,
            'candidats' => $candidats,
            'utilisateurs' => $utilisateurs,
        ]);
    }

    public function examensPlanningAdmin(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized.'], 401);
        }

        $role = mb_strtolower(trim((string) optional($user->role)->NomRole));
        if (!in_array($role, ['administrateur', 'admin'], true)) {
            return response()->json(['message' => 'Forbidden: role not allowed.'], 403);
        }

        $examens = Examen::query()->get();

        // Admin needs full lists to plan new examens (not only those already linked to an examen).
        $candidats = Candidat::query()->get();
        $personnels = Personnel::query()->get();

        $userIds = $candidats->pluck('Id_Utilisateur')
            ->merge($personnels->pluck('Id_Utilisateur'))
            ->filter()
            ->unique()
            ->values();
        $userIds = $userIds->push($user->Id_Utilisateur)->unique()->values();

        $utilisateurs = $userIds->isEmpty()
            ? collect()
            : User::query()->whereIn('Id_Utilisateur', $userIds)->get();

        return response()->json([
            'user' => $user,
            'examens' => $examens,
            'candidats' => $candidats,
            'personnels' => $personnels,
            'utilisateurs' => $utilisateurs,
        ]);
    }

    private function syncAutomaticStatusesForPersonnel(string $personnelId): void
    {
        $seances = Seance::query()
            ->where('Id_Personnel', $personnelId)
            ->whereNotIn('Statut', ['annule', 'absence', 'en_attente'])
            ->whereNotNull('DateSeance')
            ->whereNotNull('HeureSeance')
            ->get();

        foreach ($seances as $seance) {
            $updates = [];
            if (trim((string) $seance->Duree) === '') {
                $updates['Duree'] = '1';
            }
            $newStatus = $this->computeAutomaticStatus($seance->DateSeance, $seance->HeureSeance, $seance->Duree);
            if ((string) $seance->Statut !== $newStatus) {
                $updates['Statut'] = $newStatus;
            }
            if (!empty($updates)) {
                Seance::query()
                    ->where('Id_Seance', $seance->Id_Seance)
                    ->update($updates);
            }
        }
    }

    private function computeAutomaticStatus(mixed $dateSeance, mixed $heureSeance, mixed $duree): string
    {
        if (!$dateSeance || !$heureSeance) {
            return 'a_venir';
        }

        $timezone = config('app.timezone', 'UTC');
        $datePart = Carbon::parse((string) $dateSeance)->toDateString();
        $timePart = Carbon::parse((string) $heureSeance)->format('H:i:s');
        $start = Carbon::parse($datePart . ' ' . $timePart, $timezone);
        $minutes = $this->extractDurationMinutes($duree);
        $end = $start->copy()->addMinutes($minutes);
        $now = Carbon::now($timezone);

        if ($now->lt($start)) {
            return 'a_venir';
        }

        if ($now->lt($end)) {
            return 'en_cours';
        }

        return 'termine';
    }

    private function extractDurationMinutes(mixed $duree): int
    {
        $text = mb_strtolower(trim((string) $duree));
        if ($text === '') {
            return 60;
        }

        if (preg_match('/(\\d+(?:[.,]\\d+)?)/', $text, $matches)) {
            $hours = (float) str_replace(',', '.', $matches[1]);
            return max(1, (int) round($hours * 60));
        }

        return 60;
    }
}
