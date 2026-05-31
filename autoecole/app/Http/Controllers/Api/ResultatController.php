<?php

namespace App\Http\Controllers\Api;

use App\Models\Candidat;
use App\Models\Personnel;
use App\Models\Resultat;
use Illuminate\Http\Request;

class ResultatController extends ApiCrudController
{
    protected string $modelClass = Resultat::class;

    public function index(): \Illuminate\Http\JsonResponse
    {
        $request = request();
        $query = Resultat::with(['candidat.utilisateur', 'qcmTest']);
        $this->applyOwnershipScope($query, $request);

        $results = $query->get();
        return response()->json($results);
    }

    private function applyOwnershipScope($query, Request $request): void
    {
        if ($this->isAdmin($request)) {
            return;
        }

        if ($this->isCandidat($request)) {
            $candidat = $request->user()->candidat;
            if (!$candidat?->Id_Candidat) {
                $query->whereRaw('1 = 0');
                return;
            }

            $query->where('Id_Candidat', $candidat->Id_Candidat);
            return;
        }

        // Personnels (Monitors and Personnel Code)
        $personnel = $request->user()->personnel ?? Personnel::where('Id_Utilisateur', $request->user()->Id_Utilisateur)->first();
        $personnelId = $personnel?->Id_Personnel;

        if (!$personnelId) {
            $query->whereRaw('1 = 0');
            return;
        }

        // Match the personnel's assignment strictly
        $candidateIds = Candidat::where('Id_Personnel', $personnelId)->pluck('Id_Candidat')->all();

        if (empty($candidateIds)) {
            $query->whereRaw('1 = 0');
            return;
        }

        $query->whereIn('Id_Candidat', $candidateIds);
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
}
