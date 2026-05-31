<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Examen extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'examens';
    protected $primaryKey = 'Id_Examen';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'Id_Candidat',
        'Id_Personnel',
        'DateExamen',
        'HeureExamen',
        'TypeExamen',
        'Lieu',
        'Resultat',
    ];

    protected function casts(): array
    {
        return [
            'DateExamen' => 'date',
            'HeureExamen' => 'datetime:H:i:s',
        ];
    }

    protected static function booted()
    {
        static::created(function ($examen) {
            $examen->sendExamNotification("Nouvel examen planifié 📅");
        });

        static::updated(function ($examen) {
            if ($examen->isDirty(['DateExamen', 'HeureExamen', 'Lieu'])) {
                $examen->sendExamNotification("Votre examen a été modifié 🔄");
            }
        });
    }

    public function sendReminderNotification()
    {
        $heure = \Carbon\Carbon::parse($this->HeureExamen)->format('H:i');
        $title = "Rappel d'examen ⏰";
        $message = "Votre examen de type {$this->TypeExamen} commence dans 1 heure (à {$heure}).";

        $this->sendExamNotification($title, $message);
    }

    public function sendExamNotification($title, $customMessage = null)
    {
        $candidat = $this->candidat;
        $user = $candidat ? $candidat->utilisateur : null;

        if ($user && $user->fcm_token) {
            $fcmService = new \App\Services\FcmService();
            $date = \Carbon\Carbon::parse($this->DateExamen)->format('d/m/Y');
            $heure = \Carbon\Carbon::parse($this->HeureExamen)->format('H:i');
            $lieu = $this->Lieu ?? 'Non spécifié';

            $message = $customMessage ?? "Votre examen de type {$this->TypeExamen} est planifié le {$date} à {$heure} au lieu : {$lieu}.";

            // Send exam notification via FCM
            $fcmService->sendToUser(
                $user->fcm_token,
                $title,
                $message,
                [
                    'type' => 'examen',
                    'examen_id' => $this->Id_Examen,
                ]
            );
        }
    }

    public function candidat(): BelongsTo
    {
        return $this->belongsTo(Candidat::class, 'Id_Candidat', 'Id_Candidat');
    }

    public function personnel(): BelongsTo
    {
        return $this->belongsTo(Personnel::class, 'Id_Personnel', 'Id_Personnel');
    }
}
