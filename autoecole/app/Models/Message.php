<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'messages';
    protected $primaryKey = 'Id_Message';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'Id_Expediteur',
        'Id_Destinataire',
        'Contenu',
        'EstLu',
        'DateEnvoi',
        'DateLecture',
        'Supprime_Par_Expediteur',
        'Supprime_Par_Destinataire',
    ];

    protected function casts(): array
    {
        return [
            'EstLu' => 'boolean',
            'DateEnvoi' => 'datetime',
            'DateLecture' => 'datetime',
            'Supprime_Par_Expediteur' => 'boolean',
            'Supprime_Par_Destinataire' => 'boolean',
        ];
    }

    protected static function booted()
    {
        static::created(function ($message) {
            $destinataire = $message->destinataire;
            $expediteur = $message->expediteur;
            
            if ($destinataire && $destinataire->fcm_token) {
                $fcmService = new \App\Services\FcmService();
                $senderName = $expediteur ? $expediteur->Nom . ' ' . $expediteur->Prenom : 'Nouveau message';
                
                $notifBody = $message->Contenu;
                if (str_starts_with($notifBody, '[IMAGE]')) {
                    $notifBody = "📷 Photo";
                } elseif (str_starts_with($notifBody, '[LOCATION]')) {
                    $notifBody = "📍 Position";
                }

                $fcmService->sendToUser(
                    $destinataire->fcm_token,
                    $senderName,
                    $notifBody,
                    [
                        'type' => 'chat',
                        'message_id' => $message->Id_Message,
                        'sender_id' => $message->Id_Expediteur,
                    ]
                );
            }
        });
    }

    public function expediteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'Id_Expediteur', 'Id_Utilisateur');
    }

    public function destinataire(): BelongsTo
    {
        return $this->belongsTo(User::class, 'Id_Destinataire', 'Id_Utilisateur');
    }
}
