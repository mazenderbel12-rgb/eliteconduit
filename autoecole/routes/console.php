<?php

use App\Models\Seance;
use App\Services\CandidatProgressionService;
use Carbon\Carbon;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('seances:sync-statuses', function () {
    $timezone = config('app.timezone', 'UTC');
    $seances = Seance::query()
        ->whereNotIn('Statut', ['annule', 'absence', 'en_attente'])
        ->whereNotNull('DateSeance')
        ->whereNotNull('HeureSeance')
        ->get();

    $updatedCandidatIds = [];
    $updatedCount = 0;

    foreach ($seances as $seance) {
        $datePart = Carbon::parse((string) $seance->DateSeance)->toDateString();
        $timePart = Carbon::parse((string) $seance->HeureSeance)->format('H:i:s');
        $start = Carbon::parse($datePart.' '.$timePart, $timezone);
        $minutes = extractSeanceMinutes($seance->Duree);
        $end = $start->copy()->addMinutes($minutes);
        $now = Carbon::now($timezone);

        $newStatus = $now->lt($start) ? 'a_venir' : ($now->lt($end) ? 'en_cours' : 'termine');

        if ((string) $seance->Statut !== $newStatus) {
            Seance::query()
                ->where('Id_Seance', $seance->Id_Seance)
                ->update(['Statut' => $newStatus]);
            $updatedCount++;
            $updatedCandidatIds[] = (string) $seance->Id_Candidat;
        }
    }

    /** @var CandidatProgressionService $progression */
    $progression = app(CandidatProgressionService::class);
    foreach (array_unique($updatedCandidatIds) as $candidatId) {
        $progression->sync((string) $candidatId);
    }

    $this->info("Synced seance statuses: {$updatedCount} updated.");
})->purpose('Synchronise les statuts des seances automatiquement.');

Schedule::command('seances:sync-statuses')->everyMinute();
Schedule::command('app:send-reminders')->everyMinute();

if (!function_exists('extractSeanceMinutes')) {
    function extractSeanceMinutes(mixed $duree): int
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
}
