<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, HasUuids;

    protected $table = 'utilisateurs';
    protected $primaryKey = 'Id_Utilisateur';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $with = ['role'];

    protected $fillable = [
        'Nom',
        'Prenom',
        'Email',
        'Telephone',
        'DateDeNaissance',
        'Login',
        'MotDePasse',
        'Id_Role',
        'EmailVerifiedAt',
        'EmailOtpCode',
        'EmailOtpExpiresAt',
        'EmailOtpAttempts',
        'PasswordResetChannel',
        'PasswordResetOtpCode',
        'PasswordResetOtpExpiresAt',
        'PasswordResetOtpAttempts',
        'fcm_token',
        'image',
    ];

    protected $hidden = [
        'MotDePasse',
        'EmailOtpCode',
        'PasswordResetOtpCode',
    ];

    protected function casts(): array
    {
        return [
            'DateDeNaissance' => 'date',
            'MotDePasse' => 'hashed',
            'EmailVerifiedAt' => 'datetime',
            'EmailOtpExpiresAt' => 'datetime',
            'EmailOtpAttempts' => 'integer',
            'PasswordResetOtpExpiresAt' => 'datetime',
            'PasswordResetOtpAttempts' => 'integer',
        ];
    }

    public function getAuthPassword(): string
    {
        return $this->MotDePasse;
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'Id_Role', 'Id_Role');
    }

    public function candidat(): HasOne
    {
        return $this->hasOne(Candidat::class, 'Id_Utilisateur', 'Id_Utilisateur');
    }

    public function personnel(): HasOne
    {
        return $this->hasOne(Personnel::class, 'Id_Utilisateur', 'Id_Utilisateur');
    }

    public function messagesEnvoyes(): HasMany
    {
        return $this->hasMany(Message::class, 'Id_Expediteur', 'Id_Utilisateur');
    }

    public function messagesRecus(): HasMany
    {
        return $this->hasMany(Message::class, 'Id_Destinataire', 'Id_Utilisateur');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'Id_Utilisateur', 'Id_Utilisateur');
    }
}

