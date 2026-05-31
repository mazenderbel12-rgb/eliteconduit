<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notification extends Model
{
    use HasFactory, HasUuids, SoftDeletes;
    
    protected static function booted()
    {
        static::created(function ($notification) {
            $user = $notification->utilisateur;
            if ($user && $user->fcm_token) {
                $fcmService = new \App\Services\FcmService();
                $fcmService->sendToUser(
                    $user->fcm_token,
                    $notification->Titre,
                    $notification->Message,
                    ['notification_id' => $notification->Id_Notification]
                );
            }
        });
    }

    protected $table = 'notifications';
    protected $primaryKey = 'Id_Notification';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'Id_Utilisateur',
        'Titre',
        'Message',
        'EstLue',
        'DateCreation',
        'DateLecture',
    ];

    protected function casts(): array
    {
        return [
            'EstLue' => 'boolean',
            'DateCreation' => 'datetime',
            'DateLecture' => 'datetime',
        ];
    }

    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'Id_Utilisateur', 'Id_Utilisateur');
    }
}
