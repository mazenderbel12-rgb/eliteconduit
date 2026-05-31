<?php

namespace App\Http\Controllers\Api;

use App\Models\Candidat;
use App\Models\Examen;
use App\Models\Paiement;
use App\Models\Personnel;
use App\Models\Seance;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CandidatController extends ApiCrudController
{
    protected string $modelClass = Candidat::class;

    public function index(): JsonResponse
    {
        $request = request();
        $query = Candidat::with('utilisateur');
        $this->applyOwnershipScope($query, $request);

        return response()->json($query->get());
    }

    public function show(string $id): JsonResponse
    {
        $request = request();
        $query = Candidat::with('utilisateur');
        $this->applyOwnershipScope($query, $request);

        return response()->json(
            $query->where('Id_Candidat', $id)->firstOrFail()
        );
    }

    public function store(Request $request): JsonResponse
    {
        if (!$this->isAdmin($request)) {
            return response()->json(['message' => 'Forbidden: role not allowed.'], 403);
        }

        return parent::store($request);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $query = Candidat::query();
        $this->applyOwnershipScope($query, $request);
        $candidat = $query->where('Id_Candidat', $id)->firstOrFail();

        $candidat->update($request->only($this->modelInstance()->getFillable()));

        return response()->json($candidat);
    }

    public function destroy(string $id): JsonResponse
    {
        $request = request();
        $query = Candidat::query();
        $this->applyOwnershipScope($query, $request);
        $candidat = $query->where('Id_Candidat', $id)->firstOrFail();
        $candidat->delete();

        return response()->json(['message' => 'Deleted successfully.']);
    }

    private function applyOwnershipScope($query, \Illuminate\Http\Request $request): void
    {
        if ($this->isAdmin($request)) {
            return;
        }

        if ($this->isCandidat($request)) {
            $query->where('Id_Utilisateur', $request->user()->Id_Utilisateur);
            return;
        }

        // Personnels (Monitors)
        $personnel = Personnel::where('Id_Utilisateur', $request->user()->Id_Utilisateur)->first();
        $personnelId = $personnel ? $personnel->Id_Personnel : null;

        if (!$personnelId) {
            $query->whereRaw('1 = 0');
            return;
        }

        // Match the administrator's assignment strictly
        $candidateIds = Candidat::where('Id_Personnel', $personnelId)->pluck('Id_Candidat')->all();

        if (empty($candidateIds)) {
            $query->whereRaw('1 = 0');
            return;
        }

        $query->whereIn('Id_Candidat', $candidateIds);
    }

    private function isAdmin(\Illuminate\Http\Request $request): bool
    {
        $roleName = mb_strtolower(trim((string) optional($request->user()->role)->NomRole));

        return in_array($roleName, ['administrateur', 'admin'], true);
    }

    private function isCandidat(\Illuminate\Http\Request $request): bool
    {
        $roleName = mb_strtolower(trim((string) optional($request->user()->role)->NomRole));

        return $roleName === 'candidat';
    }
}
