<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\StoreExamenRequest;
use App\Http\Requests\Api\UpdateExamenRequest;
use App\Models\Candidat;
use App\Models\Examen;
use App\Models\Paiement;
use App\Models\Personnel;
use App\Models\Seance;
use App\Services\CandidatProgressionService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExamenController extends ApiCrudController
{
    protected string $modelClass = Examen::class;
    public function __construct(private readonly CandidatProgressionService $progressionService)
    {
    }

    public function index(): JsonResponse
    {
        $query = Examen::with(['candidat.utilisateur', 'personnel.utilisateur']);
        $this->applyOwnershipScope($query, request());

        return response()->json($query->get());
    }

    public function show(string $id): JsonResponse
    {
        $query = Examen::with(['candidat.utilisateur', 'personnel.utilisateur']);
        $this->applyOwnershipScope($query, request());

        return response()->json(
            $query->where('Id_Examen', $id)->firstOrFail()
        );
    }

    public function store(Request $request): JsonResponse
    {
        if ($this->isCandidat($request)) {
            return response()->json(['message' => 'Forbidden: role not allowed.'], 403);
        }

        if (!$this->isAdmin($request)) {
            $personnelId = $this->resolvePersonnelId($request);

            if (!$personnelId || (string) $request->input('Id_Personnel') !== $personnelId) {
                return response()->json(['message' => 'Forbidden: role not allowed.'], 403);
            }
        }

        $candidatId = (string) $request->input('Id_Candidat');
        $typeExamen = (string) $request->input('TypeExamen');
        $ruleCheck = $this->progressionService->canSubmitExam($candidatId, $typeExamen);
        if (!$ruleCheck['allowed']) {
            return response()->json(['message' => $ruleCheck['message']], 422);
        }

        $payload = $request->validate((new StoreExamenRequest())->rules(), (new StoreExamenRequest())->messages());
        if (empty($payload['Resultat'])) {
            $payload['Resultat'] = 'en_attente';
        }

        $this->rejectPendingForPastDate($payload['DateExamen'], $payload['Resultat']);
        $examen = Examen::query()->create($payload);

        $this->progressionService->sync((string) $examen->Id_Candidat);

        $examen->load(['candidat.utilisateur', 'personnel.utilisateur']);
        return response()->json($examen, 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        if ($this->isCandidat($request)) {
            return response()->json(['message' => 'Forbidden: role not allowed.'], 403);
        }

        $query = Examen::query();
        $this->applyOwnershipScope($query, $request);
        $examen = $query->where('Id_Examen', $id)->firstOrFail();
        $oldCandidatId = (string) $examen->Id_Candidat;

        if (!$this->isAdmin($request)) {
            $personnelId = $this->resolvePersonnelId($request);

            if (!$personnelId || (string) $request->input('Id_Personnel', $examen->Id_Personnel) !== $personnelId) {
                return response()->json(['message' => 'Forbidden: role not allowed.'], 403);
            }
        }

        $targetCandidatId = (string) $request->input('Id_Candidat', $examen->Id_Candidat);
        $targetType = (string) $request->input('TypeExamen', $examen->TypeExamen);
        $ruleCheck = $this->progressionService->canSubmitExam($targetCandidatId, $targetType, (string) $examen->Id_Examen);
        if (!$ruleCheck['allowed']) {
            return response()->json(['message' => $ruleCheck['message']], 422);
        }

        $payload = $request->validate((new UpdateExamenRequest())->rules(), (new UpdateExamenRequest())->messages());
        $targetDate = $payload['DateExamen'] ?? $examen->DateExamen;
        $targetResultat = $payload['Resultat'] ?? $examen->Resultat;
        $this->rejectPendingForPastDate($targetDate, $targetResultat);
        $examen->update($payload);
        $newCandidatId = (string) $examen->Id_Candidat;

        $this->progressionService->sync($oldCandidatId);
        if ($newCandidatId !== $oldCandidatId) {
            $this->progressionService->sync($newCandidatId);
        }

        $examen->load(['candidat.utilisateur', 'personnel.utilisateur']);
        return response()->json($examen);
    }

    public function destroy(string $id): JsonResponse
    {
        if ($this->isCandidat(request())) {
            return response()->json(['message' => 'Forbidden: role not allowed.'], 403);
        }

        $query = Examen::query();
        $this->applyOwnershipScope($query, request());
        $examen = $query->where('Id_Examen', $id)->firstOrFail();
        $candidatId = (string) $examen->Id_Candidat;
        $examen->delete();
        $this->progressionService->sync($candidatId);

        return response()->json(['message' => 'Deleted successfully.']);
    }

    private function applyOwnershipScope($query, Request $request): void
    {
        if ($this->isAdmin($request)) {
            return;
        }

        if ($this->isCandidat($request)) {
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

        $query->where('Id_Personnel', $personnelId);
    }

    private function resolvePersonnelId(Request $request): ?string
    {
        $personnelId = Personnel::query()
            ->where('Id_Utilisateur', $request->user()->Id_Utilisateur)
            ->value('Id_Personnel');

        return $personnelId ? (string) $personnelId : null;
    }

    private function isAdmin(Request $request): bool
    {
        $roleName = mb_strtolower(trim((string) optional($request->user()->role)->NomRole));

        return in_array($roleName, ['administrateur', 'admin'], true);
    }

    private function isCandidat(Request $request): bool
    {
        $roleName = mb_strtolower(trim((string) optional($request->user()->role)->NomRole));

        return $roleName === 'candidat';
    }

    private function rejectPendingForPastDate(string|\DateTimeInterface|null $date, ?string $resultat): void
    {
        if (!$date) {
            return;
        }

        $examDate = Carbon::parse($date)->startOfDay();
        $today = Carbon::today();
        $isPast = $examDate->lt($today);
        $isPending = mb_strtolower(trim((string) $resultat)) === 'en_attente';

        if ($isPast && $isPending) {
            abort(response()->json(['message' => 'Resultat en_attente interdit pour une date passee.'], 422));
        }
    }
}
