<?php

namespace App\Console\Commands;

use App\Models\Examen;
use App\Models\Seance;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class SendReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send reminder notifications for sessions and exams starting in 1 hour';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $now = Carbon::now();
        $targetTime = $now->copy()->addHour();
        
        // Look for sessions/exams starting in 50 to 70 minutes from now
        // This range combined with Cache ensures we catch them even if the cron doesn't run exactly on the minute.
        $startTime = $now->copy()->addMinutes(50)->format('H:i:00');
        $endTime = $now->copy()->addMinutes(70)->format('H:i:59');
        $today = $now->toDateString();

        $this->info("Checking for reminders starting between {$startTime} and {$endTime} on {$today}");

        // 1. Sessions
        $seances = Seance::query()
            ->where('DateSeance', $today)
            ->whereBetween('HeureSeance', [$startTime, $endTime])
            ->whereNotIn('Statut', ['annule', 'absence', 'en_attente'])
            ->get();

        foreach ($seances as $seance) {
            $cacheKey = "reminder_sent_seance_{$seance->Id_Seance}";
            if (!Cache::has($cacheKey)) {
                $this->info("Sending reminder for Seance: {$seance->Id_Seance}");
                $seance->sendReminderNotification();
                Cache::put($cacheKey, true, now()->addHours(2));
            }
        }

        // 2. Exams
        $examens = Examen::query()
            ->where('DateExamen', $today)
            ->whereBetween('HeureExamen', [$startTime, $endTime])
            ->get();

        foreach ($examens as $examen) {
            $cacheKey = "reminder_sent_examen_{$examen->Id_Examen}";
            if (!Cache::has($cacheKey)) {
                $this->info("Sending reminder for Examen: {$examen->Id_Examen}");
                $examen->sendReminderNotification();
                Cache::put($cacheKey, true, now()->addHours(2));
            }
        }

        $this->info('Reminders check completed.');
    }
}
