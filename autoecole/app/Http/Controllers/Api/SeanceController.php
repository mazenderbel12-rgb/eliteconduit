<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\StoreSeanceRequest;
use App\Http\Requests\Api\UpdateSeanceRequest;
use App\Models\Examen;
use App\Models\Paiement;
use App\Models\Candidat;
use App\Models\Personnel;
use App\Models\Seance;
use App\Services\CandidatProgressionService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SeanceController extends ApiCrudController
{
    protected string $modelClass = Seance::class;
    public function __construct(private readonly CandidatProgressionService $progressionService)
    {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $this->syncAutomaticStatusesInDatabase();
        
        $query = Seance::with(['candidat.utilisateur', 'personnel.utilisateur']);
        $this->applyOwnershipScope($query, request());
        return response()->json($query->get());
    }

    public function show(string $id): JsonResponse
    {
        $query = Seance::with(['candidat.utilisateur', 'personnel.utilisateur']);
        $this->applyOwnershipScope($query, request());
        return response()->json($query->where('Id_Seance', $id)->firstOrFail());
    }

    public function store(Request $request): JsonResponse
    {
        if ($request->has('DateSeance')) {
            $request->merge([
                'DateSeance' => $this->normalizeDate($request->input('DateSeance')),
            ]);
        }

        if ($this->_isCandidat($request)) {
            $candidat = Candidat::query()
                ->where('Id_Utilisateur', $request->user()->Id_Utilisateur)
                ->first();

            if (!$candidat) {
                return response()->json(['message' => 'Candidat introuvable.'], 422);
            }

            $request->merge([
                'Id_Candidat' => $candidat->Id_Candidat,
                'Id_Personnel' => $candidat->Id_Personnel,
            ]);
        }

        $payload = $request->validate((new StoreSeanceRequest())->rules(), (new StoreSeanceRequest())->messages());
        if (array_key_exists('DateSeance', $payload)) {
            $payload['DateSeance'] = $this->normalizeDate($payload['DateSeance']);
        }
        $payload['Duree'] = $this->normalizeDuration($payload['Duree'] ?? null);

        if (!$this->_isAdmin($request)) {
            if ($this->_isCandidat($request)) {
                $payload['Statut'] = 'en_attente';

                $ruleCheck = $this->progressionService->canSubmitSeance(
                    (string) $payload['Id_Candidat'],
                    (string) ($payload['TypeSeance'] ?? '')
                );
                if (!$ruleCheck['allowed']) {
                    return response()->json(['message' => $ruleCheck['message']], 422);
                }

                $seance = Seance::query()->create($payload);

                return response()->json([
                    'message' => 'Demande de seance envoyee. En attente de confirmation.',
                    'seance' => $seance,
                ], 201);
            }

            $personnelId = $this->resolvePersonnelId($request);

            if (!$personnelId) {
                return response()->json(['message' => 'Forbidden: role not allowed.'], 403);
            }

            $payload['Id_Personnel'] = $personnelId;
        }

        $ruleCheck = $this->progressionService->canSubmitSeance(
            (string) ($payload['Id_Candidat'] ?? $request->input('Id_Candidat')),
            (string) ($payload['TypeSeance'] ?? $request->input('TypeSeance'))
        );
        if (!$ruleCheck['allowed']) {
            return response()->json(['message' => $ruleCheck['message']], 422);
        }

        $payload['Statut'] = $this->computeAutomaticStatus(
            $payload['DateSeance'] ?? null,
            $payload['HeureSeance'] ?? null,
            $payload['Duree'] ?? null
        );

        $seance = Seance::query()->create($payload);

        $this->progressionService->sync((string) $seance->Id_Candidat);

        $seance->load(['candidat.utilisateur', 'personnel.utilisateur']);
        return response()->json($seance, 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        if ($request->has('DateSeance')) {
            $request->merge([
                'DateSeance' => $this->normalizeDate($request->input('DateSeance')),
            ]);
        }

        if ($this->_isCandidat($request)) {
            return response()->json(['message' => 'Forbidden: role not allowed.'], 403);
        }

        $query = Seance::query();
        $this->applyOwnershipScope($query, $request);
        $seance = $query->where('Id_Seance', $id)->firstOrFail();
        $oldCandidatId = (string) $seance->Id_Candidat;
        $payload = $request->validate((new UpdateSeanceRequest())->rules(), (new UpdateSeanceRequest())->messages());
        if (array_key_exists('DateSeance', $payload)) {
            $payload['DateSeance'] = $this->normalizeDate($payload['DateSeance']);
        }
        if (array_key_exists('Duree', $payload)) {
            $payload['Duree'] = $this->normalizeDuration($payload['Duree']);
        }

        if (!$this->_isAdmin($request)) {
            $personnelId = $this->resolvePersonnelId($request);

            if (!$personnelId) {
                return response()->json(['message' => 'Forbidden: role not allowed.'], 403);
            }

            $payload['Id_Personnel'] = $personnelId;
        }

        $manualStatus = $this->normalizeManualStatus($request->input('Statut'));
        $statusWasProvided = $request->has('Statut');

        if ($statusWasProvided && $manualStatus === null) {
            return response()->json([
                'message' => 'Statut invalide. Valeurs autorisees en modification: annule, absence, a_venir, en_cours, termine.',
            ], 422);
        }

        if ($manualStatus === null) {
            $ruleCheck = $this->progressionService->canSubmitSeance(
                (string) ($payload['Id_Candidat'] ?? $seance->Id_Candidat),
                (string) ($payload['TypeSeance'] ?? $seance->TypeSeance)
            );
            if (!$ruleCheck['allowed']) {
                return response()->json(['message' => $ruleCheck['message']], 422);
            }
        }

        if ($manualStatus !== null) {
            $payload['Statut'] = $manualStatus;
        } elseif (in_array((string) $seance->Statut, ['annule', 'absence'], true)) {
            $payload['Statut'] = (string) $seance->Statut;
        } else {
            $payload['Statut'] = $this->computeAutomaticStatus(
                $payload['DateSeance'] ?? $seance->DateSeance,
                $payload['HeureSeance'] ?? $seance->HeureSeance,
                $payload['Duree'] ?? $seance->Duree
            );
        }

        $seance->update($payload);
        $newCandidatId = (string) $seance->Id_Candidat;

        $this->progressionService->sync($oldCandidatId);
        if ($newCandidatId !== $oldCandidatId) {
            $this->progressionService->sync($newCandidatId);
        }

        $seance->load(['candidat.utilisateur', 'personnel.utilisateur']);
        return response()->json($seance);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        if ($this->_isCandidat(request())) {
            return response()->json(['message' => 'Forbidden: role not allowed.'], 403);
        }

        $query = Seance::query();
        $this->applyOwnershipScope($query, request());
        $seance = $query->where('Id_Seance', $id)->firstOrFail();
        $candidatId = (string) $seance->Id_Candidat;
        $seance->delete();
        $this->progressionService->sync($candidatId);

        return response()->json(['message' => 'Deleted successfully.']);
    }

    public function confirm(Request $request, string $id): JsonResponse
    {
        if ($this->_isCandidat($request)) {
            return response()->json(['message' => 'Forbidden: role not allowed.'], 403);
        }

        $seance = Seance::query()->where('Id_Seance', $id)->firstOrFail();

        if ((string) $seance->Statut !== 'en_attente') {
            return response()->json(['message' => 'Seance deja traitee.'], 422);
        }

        $personnelId = null;
        if ($this->_isAdmin($request)) {
            $personnelId = (string) $request->input('Id_Personnel', '');
            if ($personnelId === '') {
                return response()->json(['message' => 'Id_Personnel requis pour confirmation admin.'], 422);
            }
        } else {
            $personnelId = $this->resolvePersonnelId($request);
            if (!$personnelId) {
                return response()->json(['message' => 'Forbidden: role not allowed.'], 403);
            }

            $type = mb_strtolower((string) $seance->TypeSeance);
            if ($this->_isPersonnelCode($request) && $type !== 'code') {
                return response()->json(['message' => 'Personnel code peut confirmer uniquement les seances code.'], 403);
            }
        }

        $personnel = Personnel::query()->where('Id_Personnel', $personnelId)->first();
        if (!$personnel) {
            return response()->json(['message' => 'Personnel introuvable.'], 422);
        }

        $type = mb_strtolower((string) $seance->TypeSeance);
        if (in_array($type, ['conduite', 'parking'], true) && mb_strtolower((string) $personnel->Fonction) !== 'moniteur') {
            return response()->json(['message' => 'Seances conduite/parking doivent etre confirmees par un moniteur.'], 422);
        }

        $seance->update([
            'Id_Personnel' => $personnelId,
            'Statut' => $this->computeAutomaticStatus($seance->DateSeance, $seance->HeureSeance, $seance->Duree),
        ]);

        $this->progressionService->sync((string) $seance->Id_Candidat);

        return response()->json([
            'message' => 'Seance confirmee.',
            'seance' => $seance->fresh(['candidat.utilisateur', 'personnel.utilisateur']),
        ]);
    }

    public function refuse(Request $request, string $id): JsonResponse
    {
        if ($this->_isCandidat($request)) {
            return response()->json(['message' => 'Forbidden: role not allowed.'], 403);
        }

        $seance = Seance::query()->where('Id_Seance', $id)->firstOrFail();

        if ((string) $seance->Statut !== 'en_attente') {
            return response()->json(['message' => 'Seance deja traitee.'], 422);
        }

        $personnelId = $this->resolvePersonnelId($request);
        $motif = trim((string) $request->input('MotifRefus', ''));
        $suffix = $motif !== '' ? ' | Refus: ' . $motif : ' | Refus.';

        if (!$this->_isAdmin($request)) {
            if (!$personnelId) {
                return response()->json(['message' => 'Forbidden: role not allowed.'], 403);
            }

            $type = mb_strtolower((string) $seance->TypeSeance);
            if ($this->_isPersonnelCode($request) && $type !== 'code') {
                return response()->json(['message' => 'Personnel code peut refuser uniquement les seances code.'], 403);
            }
        }

        $newRemark = trim((string) $seance->Remarque);
        $newRemark = $newRemark === '' ? ltrim($suffix, ' |') : $newRemark . $suffix;

        $seance->update([
            'Id_Personnel' => $personnelId ?? $seance->Id_Personnel,
            'Statut' => 'annule',
            'Remarque' => $newRemark,
        ]);

        return response()->json([
            'message' => 'Seance refusee.',
            'seance' => $seance->fresh(['candidat.utilisateur', 'personnel.utilisateur']),
        ]);
    }

    public function syncStatuses(): JsonResponse
    {
        $updated = $this->syncAutomaticStatusesInDatabase();

        return response()->json([
            'message' => 'Seance statuses synced successfully.',
            'updated' => $updated,
        ]);
    }

    private function applyOwnershipScope($query, Request $request): void
    {
        if ($this->_isAdmin($request)) {
            return;
        }

        if ($this->_isCandidat($request)) {
            $candidatId = Candidat::query()
                ->where('Id_Utilisateur', $request->user()->Id_Utilisateur)
                ->value('Id_Candidat');

            if (!$candidatId) {
                $query->whereRaw('1 = 0');
                return;
            }

            $query->where('Id_Candidat', $candidatId);
            return;
        }

        $personnelId = $this->resolvePersonnelId($request);
        if (!$personnelId) {
            $query->whereRaw('1 = 0');
            return;
        }

        $query->where(function ($q) use ($personnelId, $request): void {
            // 1. Sessions explicitly assigned to this personnel
            $q->where('Id_Personnel', $personnelId);

            // 2. OR Pending requests for relevant candidates/types
            $q->orWhere(function ($sub) use ($personnelId, $request): void {
                $sub->where('Statut', 'en_attente');

                if ($this->_isPersonnelCode($request)) {
                    $sub->where('TypeSeance', 'code');
                } else {
                    // Monitor: only for their own candidates
                    $sub->whereHas('candidat', function ($c) use ($personnelId) {
                        $c->where('Id_Personnel', $personnelId);
                    });
                }
            });
        });
    }

    private function resolvePersonnelId(Request $request): ?string
    {
        $personnelId = Personnel::query()
            ->where('Id_Utilisateur', $request->user()->Id_Utilisateur)
            ->value('Id_Personnel');

        return $personnelId ? (string) $personnelId : null;
    }

    private function _isAdmin(Request $request): bool
    {
        $roleName = mb_strtolower(trim((string) optional($request->user()->role)->NomRole));

        return in_array($roleName, ['administrateur', 'admin'], true);
    }

    private function _isCandidat(Request $request): bool
    {
        $roleName = mb_strtolower(trim((string) optional($request->user()->role)->NomRole));
        return $roleName === 'candidat';
    }

    private function _isPersonnelCode(Request $request): bool
    {
        $roleName = mb_strtolower(trim((string) optional($request->user()->role)->NomRole));
        $normalized = trim(str_replace('_', ' ', $roleName));

        return $normalized === 'personnel code';
    }

    private function _isMoniteur(Request $request): bool
    {
        $roleName = mb_strtolower(trim((string) optional($request->user()->role)->NomRole));

        return $roleName === 'moniteur';
    }

    private function syncAutomaticStatusesInDatabase(): int
    {
        $seances = Seance::query()
            ->whereNotIn('Statut', ['annule', 'absence', 'en_attente'])
            ->whereNotNull('DateSeance')
            ->whereNotNull('HeureSeance')
            ->get();

        $updatedCandidatIds = [];
        $updatedCount = 0;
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
                $updatedCount++;
                $updatedCandidatIds[] = (string) $seance->Id_Candidat;
            }
        }

        foreach (array_unique($updatedCandidatIds) as $candidatId) {
            $this->progressionService->sync((string) $candidatId);
        }

        return $updatedCount;
    }

    private function computeAutomaticStatus(mixed $dateSeance, mixed $heureSeance, mixed $duree): string
    {
        if (!$dateSeance || !$heureSeance) {
            return 'a_venir';
        }

        $timezone = config('app.timezone', 'UTC');
        
        try {
            $date = ($dateSeance instanceof Carbon) ? $dateSeance->copy() : Carbon::parse((string) $dateSeance);
            $time = ($heureSeance instanceof Carbon) ? $heureSeance : Carbon::parse((string) $heureSeance);
            
            $start = $date->setTime($time->hour, $time->minute, $time->second)->setTimezone($timezone);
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
        } catch (\Throwable $e) {
            \Log::error("Error computing automatic status: " . $e->getMessage(), [
                'date' => (string)$dateSeance,
                'time' => (string)$heureSeance,
                'duree' => (string)$duree
            ]);
            return 'a_venir';
        }
    }

    private function extractDurationMinutes(mixed $duree): int
    {
        $text = mb_strtolower(trim((string) $duree));
        if ($text === '') {
            return 60;
        }

        if (preg_match('/(\d+(?:[.,]\d+)?)/', $text, $matches)) {
            $hours = (float) str_replace(',', '.', $matches[1]);
            return max(1, (int) round($hours * 60));
        }

        return 60;
    }

    private function normalizeDuration(mixed $duree): string
    {
        $text = trim((string) $duree);
        if ($text === '') {
            return '1';
        }
        return $text;
    }

    private function normalizeDate(mixed $date): ?string
    {
        if ($date === null || $date === '') {
            return null;
        }
        $raw = trim((string) $date);
        if ($raw === '') {
            return null;
        }
        // Always keep the literal date part (YYYY-MM-DD) to avoid timezone shifting the day.
        if (preg_match('/\d{4}-\d{2}-\d{2}/', $raw, $matches)) {
            return $matches[0];
        }
        $timezone = config('app.timezone', 'UTC');
        try {
            $parsed = Carbon::parse($raw, $timezone);
            return $parsed->toDateString();
        } catch (\Throwable) {
            return $raw;
        }
    }

    private function normalizeManualStatus(mixed $status): ?string
    {
        if ($status === null) {
            return null;
        }

        $normalized = mb_strtolower(trim((string) $status));

        return match ($normalized) {
            'annule', 'annuler' => 'annule',
            'absence' => 'absence',
            'a_venir' => 'a_venir',
            'en_cours' => 'en_cours',
            'termine' => 'termine',
            default => null,
        };
    }
}

