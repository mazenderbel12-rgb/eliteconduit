<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\StorePaiementRequest;
use App\Http\Requests\Api\UpdatePaiementRequest;
use App\Models\Candidat;
use App\Models\Examen;
use App\Models\Paiement;
use App\Models\Personnel;
use App\Models\Seance;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaiementController extends ApiCrudController
{
    protected string $modelClass = Paiement::class;

    public function index(): JsonResponse
    {
        $query = Paiement::with(['candidat.utilisateur', 'personnel.utilisateur']);
        $this->applyOwnershipScope($query, request());

        return response()->json($query->get());
    }

    public function show(string $id): JsonResponse
    {
        $query = Paiement::query();
        $this->applyOwnershipScope($query, request());

        return response()->json(
            $query->where('Id_Paiement', $id)->firstOrFail()
        );
    }

    public function store(Request $request): JsonResponse
    {
        if ($this->isCandidat($request)) {
            return response()->json(['message' => 'Forbidden: role not allowed.'], 403);
        }

        if (!$this->isAdmin($request)) {
            $personnelId = $this->resolvePersonnelId($request);

            if (!$personnelId) {
                return response()->json(['message' => 'Forbidden: Personnel record not found.'], 403);
            }

            // Force the Id_Personnel to be the one of the authenticated personnel
            $request->merge(['Id_Personnel' => $personnelId]);
        }

        $payload = $request->validate((new StorePaiementRequest())->rules(), (new StorePaiementRequest())->messages());
        $paiement = Paiement::query()->create($payload);

        $paiement->load(['candidat.utilisateur', 'personnel.utilisateur']);
        return response()->json($paiement, 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        if ($this->isCandidat($request)) {
            return response()->json(['message' => 'Forbidden: role not allowed.'], 403);
        }

        $query = Paiement::query();
        $this->applyOwnershipScope($query, $request);
        $paiement = $query->where('Id_Paiement', $id)->firstOrFail();

        if (!$this->isAdmin($request)) {
            $personnelId = $this->resolvePersonnelId($request);

            if (!$personnelId || (string) $request->input('Id_Personnel', $paiement->Id_Personnel) !== $personnelId) {
                return response()->json(['message' => 'Forbidden: role not allowed.'], 403);
            }
        }

        $payload = $request->validate((new UpdatePaiementRequest())->rules(), (new UpdatePaiementRequest())->messages());
        $paiement->update($payload);

        $paiement->load(['candidat.utilisateur', 'personnel.utilisateur']);
        return response()->json($paiement);
    }

    public function destroy(string $id): JsonResponse
    {
        if ($this->isCandidat(request())) {
            return response()->json(['message' => 'Forbidden: role not allowed.'], 403);
        }

        $query = Paiement::query();
        $this->applyOwnershipScope($query, request());
        $paiement = $query->where('Id_Paiement', $id)->firstOrFail();
        $paiement->delete();

        return response()->json(['message' => 'Deleted successfully.']);
    }

    public function getConfig(): JsonResponse
    {
        $config = \App\Models\PaymentConfig::query()->first();
        if (!$config) {
            $config = \App\Models\PaymentConfig::query()->create([
                'prix_heure_code' => 0,
                'prix_heure_conduite_parking' => 0,
                'prix_examen_code' => 0,
                'prix_examen_conduite' => 0,
                'prix_examen_parking' => 0,
            ]);
        }
        return response()->json(['data' => $config]);
    }

    public function updateConfig(Request $request): JsonResponse
    {
        if (!$this->isAdmin($request)) {
            return response()->json(['message' => 'Forbidden: admin role required.'], 403);
        }

        $payload = $request->validate([
            'prix_heure_code' => 'required|numeric|min:0',
            'prix_heure_conduite_parking' => 'required|numeric|min:0',
            'prix_examen_code' => 'required|numeric|min:0',
            'prix_examen_conduite' => 'required|numeric|min:0',
            'prix_examen_parking' => 'required|numeric|min:0',
        ]);

        $config = \App\Models\PaymentConfig::query()->first();
        if (!$config) {
            $config = \App\Models\PaymentConfig::query()->create($payload);
        } else {
            $config->update($payload);
        }

        return response()->json(['data' => $config]);
    }

    public function getBillingSummary(?string $candidatId = null, Request $request): JsonResponse
    {
        if (!$candidatId) {
            if ($this->isCandidat($request)) {
                $candidatId = Candidat::query()
                    ->where('Id_Utilisateur', $request->user()->Id_Utilisateur)
                    ->value('Id_Candidat');
            } else {
                return response()->json(['message' => 'Candidate ID required.'], 400);
            }
        }

        if (!$candidatId) {
            return response()->json(['message' => 'Candidate not found.'], 404);
        }

        $config = \App\Models\PaymentConfig::query()->first();
        if (!$config) {
            $config = (object) [
                'prix_heure_code' => 0,
                'prix_heure_conduite_parking' => 0,
                'prix_examen_code' => 0,
                'prix_examen_conduite' => 0,
                'prix_examen_parking' => 0,
            ];
        }

        // Calculate Sessions Cost
        $seances = Seance::where('Id_Candidat', $candidatId)
            ->whereNotIn('Statut', ['en_cours', 'a_venir', 'annule'])
            ->get();
        $totalSessionsCost = 0;
        foreach ($seances as $s) {
            $dureeStr = mb_strtolower(trim((string) ($s->Duree ?? '')));
            $hours = 0;
            if ($dureeStr === '') {
                $hours = 1.0;
            } elseif (preg_match('/(\d+(?:[.,]\d+)?)/', $dureeStr, $matches)) {
                $hours = (float) str_replace(',', '.', $matches[1]);
            }

            $price = 0;
            $type = mb_strtolower($s->TypeSeance ?? '');
            if (str_contains($type, 'code')) {
                $price = $config->prix_heure_code;
            } else {
                $price = $config->prix_heure_conduite_parking;
            }
            $totalSessionsCost += ($hours * $price);
        }

        // Calculate Exams Cost
        $examens = Examen::where('Id_Candidat', $candidatId)->get();
        $totalExamsCost = 0;
        foreach ($examens as $e) {
            $type = mb_strtolower($e->TypeExamen ?? '');
            $price = 0;
            if (str_contains($type, 'code')) {
                $price = $config->prix_examen_code;
            } elseif (str_contains($type, 'conduite')) {
                $price = $config->prix_examen_conduite;
            } elseif (str_contains($type, 'parking')) {
                $price = $config->prix_examen_parking;
            }
            $totalExamsCost += $price;
        }

        $totalToPay = $totalSessionsCost + $totalExamsCost;

        // Calculate Total Paid
        $totalPaid = Paiement::where('Id_Candidat', $candidatId)
            ->where('Statut', 'paye')
            ->sum('Montant');

        $remainingBalance = $totalToPay - $totalPaid;

        return response()->json([
            'total_to_pay' => round((float)$totalToPay, 2),
            'total_paid' => round((float)$totalPaid, 2),
            'remaining_balance' => round((float)$remainingBalance, 2),
            'sessions_count' => $seances->count(),
            'exams_count' => $examens->count(),
            'details' => [
                'sessions_cost' => round((float)$totalSessionsCost, 2),
                'exams_cost' => round((float)$totalExamsCost, 2),
                'config_used' => $config,
            ]
        ]);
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

        // Monitors and Personnel Code can see:
        // 1. Payments they recorded (Recaisseur)
        // 2. Payments made by/for candidates assigned to them
        $query->where(function ($q) use ($personnelId) {
            $q->where('paiements.Id_Personnel', $personnelId)
              ->orWhereIn('paiements.Id_Candidat', function ($sub) use ($personnelId) {
                  $sub->select('Id_Candidat')
                      ->from('candidats')
                      ->where('Id_Personnel', $personnelId);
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

    private function isPersonnelCode(Request $request): bool
    {
        $roleName = mb_strtolower(trim((string) optional($request->user()->role)->NomRole));
        $normalized = trim(str_replace('_', ' ', $roleName));
        return $normalized === 'personnel code';
    }

    private function isMonitor(Request $request): bool
    {
        $roleName = mb_strtolower(trim((string) optional($request->user()->role)->NomRole));
        return $roleName === 'moniteur';
    }
}
