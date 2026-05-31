<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Candidat;
use App\Models\Examen;
use App\Models\Personnel;
use App\Models\Seance;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminDashboardController extends Controller
{
    /**
     * Display a listing of the resource for the admin dashboard.
     * Fixed relationships and added necessary Schema imports.
     */
    public function index(): JsonResponse
    {
        try {
            $user = auth()->user();
            $personnel = $user->personnel;
            $personnelId = $personnel ? $personnel->Id_Personnel : null;
            $role = mb_strtolower(trim((string) optional($user->role)->NomRole));
            $isAdmin = in_array($role, ['administrateur', 'admin'], true);

            $querySeances = Seance::with(['candidat.utilisateur', 'personnel.utilisateur']);
            $queryExamens = Examen::with(['candidat.utilisateur', 'personnel.utilisateur']);
            $queryCandidats = Candidat::query();

            if (!$isAdmin && $personnelId) {
                // Filter by personnel
                $querySeances->where('Id_Personnel', $personnelId);
                $queryExamens->where('Id_Personnel', $personnelId);

                // For candidates, strictly count those directly assigned to this monitor
                $queryCandidats->where('Id_Personnel', $personnelId);
            }

            $today = now()->format('Y-m-d');

            // 1. Core Statistics
            $totalCandidats = $queryCandidats->count();
            $totalPersonnels = $isAdmin ? Personnel::count() : 1; // Moniteur sees only themselves? or all moniteurs? usually just counts meaningful to them
            $totalSeances = $querySeances->count();
            $totalExamens = $queryExamens->count();

            // 3. Today's Data
            $seancesToday = (clone $querySeances)
                ->whereDate('DateSeance', $today)
                ->orderBy('HeureSeance')
                ->get();

            $examensToday = (clone $queryExamens)
                ->whereDate('DateExamen', $today)
                ->orderBy('HeureExamen')
                ->get();

            // 4. Upcoming Data
            $upcomingSeances = (clone $querySeances)
                ->whereDate('DateSeance', '>', $today)
                ->orderBy('DateSeance')
                ->orderBy('HeureSeance')
                ->limit(10)
                ->get();

            $upcomingExamens = (clone $queryExamens)
                ->whereDate('DateExamen', '>', $today)
                ->orderBy('DateExamen')
                ->orderBy('HeureExamen')
                ->limit(10)
                ->get();

            return response()->json([
                'candidat_count' => $totalCandidats,
                'personnel_count' => $totalPersonnels,
                'seance_count' => $totalSeances,
                'examen_count' => $totalExamens,
                'seances_today' => $seancesToday,
                'examens_today' => $examensToday,
                'upcoming_seances' => $upcomingSeances,
                'upcoming_examens' => $upcomingExamens,
                'recent_activities' => (clone $querySeances)->latest('DateSeance')->limit(5)->get(),
                'status' => 'success'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
                'candidat_count' => 0,
                'personnel_count' => 0,
                'seance_count' => 0,
                'examen_count' => 0,
                'seances_today' => [],
                'examens_today' => [],
                'upcoming_seances' => [],
                'upcoming_examens' => [],
                'recent_activities' => []
            ]);
        }
    }
}
