<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Seance extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'seances';
    protected $primaryKey = 'Id_Seance';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'Id_Candidat',
        'Id_Personnel',
        'DateSeance',
        'HeureSeance',
        'TypeSeance',
        'Duree',
        'Statut',
        'Remarque',
    ];

    protected function casts(): array
    {
        return [
            'DateSeance' => 'date:Y-m-d',
            'HeureSeance' => 'datetime:H:i:s',
        ];
    }

    protected static function booted()
    {
        static::created(function ($seance) {
            if ((string) $seance->Statut === 'en_attente') {
                $seance->notifyPersonnelOfReservation();
            } else {
                $seance->sendSessionNotification("Nouvelle séance planifiée 📅");
            }
        });

        static::updated(function ($seance) {
            $originalStatut = (string) $seance->getOriginal('Statut');
            $currentStatut = (string) $seance->Statut;

            // Notify candidate when a pending request is processed (accepted or refused)
            if ($originalStatut === 'en_attente' && $currentStatut !== 'en_attente') {
                if ($currentStatut === 'annule') {
                    $seance->notifyCandidateOfResult(false);
                } else {
                    $seance->notifyCandidateOfResult(true);
                }
            } 
            // Notify candidate if an already confirmed session is modified
            elseif (
                $originalStatut !== 'en_attente' &&
                $seance->isDirty(['DateSeance', 'HeureSeance'])
            ) {
                $seance->sendSessionNotification("Votre séance a été modifiée 🔄");
            }
        });
    }

    /**
     * Notifies the personnel (monitor) when a candidate makes a reservation request.
     */
    public function notifyPersonnelOfReservation()
    {
        $personnel = $this->personnel;
        if (!$personnel && $this->candidat) {
            $personnel = $this->candidat->personnel;
        }

        $user = $personnel ? $personnel->utilisateur : null;
        if ($user && $user->fcm_token) {
            $fcmService = new \App\Services\FcmService();
            $candidatName = $this->candidat && $this->candidat->utilisateur 
                ? $this->candidat->utilisateur->Prenom . ' ' . $this->candidat->utilisateur->Nom 
                : 'Un candidat';
            
            $date = \Carbon\Carbon::parse($this->DateSeance)->format('d/m/Y');
            $moment = 'journée';
            
            try {
                $heure = \Carbon\Carbon::parse($this->HeureSeance);
                $moment = $heure->hour < 12 ? 'Matin' : 'aprés midi';
            } catch (\Exception $e) {
                // Keep default if parsing fails
            }

            $title = "Demande de réservation d’une séance";
            $message = "Demander par {$candidatName} le {$date} à {$moment}.";

            $fcmService->sendToUser(
                $user->fcm_token,
                $title,
                $message,
                [
                    'type' => 'reservation_request',
                    'seance_id' => $this->Id_Seance,
                ]
            );
        }
    }

    /**
     * Notifies the candidate of the acceptance or refusal of their reservation.
     */
    public function notifyCandidateOfResult(bool $accepted)
    {
        $title = $accepted ? "Réservation acceptée ✅" : "Réservation refusée ❌";
        $statusText = $accepted ? "acceptée" : "refusée";
        
        $date = \Carbon\Carbon::parse($this->DateSeance)->format('d/m/Y');
        $heure = \Carbon\Carbon::parse($this->HeureSeance)->format('H:i');
        
        $message = "Votre demande de séance du {$date} à {$heure} a été {$statusText}.";
        
        // If refused, try to include the motive from the remark
        if (!$accepted && $this->Remarque) {
            if (str_contains($this->Remarque, 'Refus:')) {
                $parts = explode('Refus:', $this->Remarque);
                $motif = trim(end($parts));
                if ($motif) {
                    $message .= " Motif: " . $motif;
                }
            }
        }

        $this->sendSessionNotification($title, $message);
    }

    /**
     * Sends a reminder notification to the candidate 1 hour before the session.
     */
    public function sendReminderNotification()
    {
        $heure = \Carbon\Carbon::parse($this->HeureSeance)->format('H:i');
        $title = "Rappel de séance ⏰";
        $message = "Votre séance de {$this->TypeSeance} commence dans 1 heure (à {$heure}).";

        $this->sendSessionNotification($title, $message);
    }

    public function sendSessionNotification($title, $customMessage = null)
    {
        $candidat = $this->candidat;
        $user = $candidat ? $candidat->utilisateur : null;

        if ($user && $user->fcm_token) {
            $fcmService = new \App\Services\FcmService();
            $date = \Carbon\Carbon::parse($this->DateSeance)->format('d/m/Y');
            $heure = \Carbon\Carbon::parse($this->HeureSeance)->format('H:i');

            $message = $customMessage ?? "Séance de {$this->TypeSeance} prévue le {$date} à {$heure}.";

            $fcmService->sendToUser(
                $user->fcm_token,
                $title,
                $message,
                [
                    'type' => 'seance',
                    'seance_id' => $this->Id_Seance,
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
