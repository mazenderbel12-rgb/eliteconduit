<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Candidat extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'candidats';
    protected $primaryKey = 'Id_Candidat';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'Id_Utilisateur',
        'DateNaissance',
        'DateInscription',
        'HeureCode',
        'HeureConduite',
        'HeureParking',
        'Permis',
        'CodeValide',
        'ConduiteValide',
        'ParkingValide',
        'Niveau',
        'Id_Personnel',
    ];

    protected function casts(): array
    {
        return [
            'DateNaissance' => 'date',
            'DateInscription' => 'date',
            'Permis' => 'boolean',
            'CodeValide' => 'boolean',
            'ConduiteValide' => 'boolean',
            'ParkingValide' => 'boolean',
        ];
    }

    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'Id_Utilisateur', 'Id_Utilisateur');
    }

    public function examens(): HasMany
    {
        return $this->hasMany(Examen::class, 'Id_Candidat', 'Id_Candidat');
    }

    public function paiements(): HasMany
    {
        return $this->hasMany(Paiement::class, 'Id_Candidat', 'Id_Candidat');
    }

    public function seances(): HasMany
    {
        return $this->hasMany(Seance::class, 'Id_Candidat', 'Id_Candidat');
    }

    public function resultats(): HasMany
    {
        return $this->hasMany(Resultat::class, 'Id_Candidat', 'Id_Candidat');
    }

    public function personnel(): BelongsTo
    {
        return $this->belongsTo(Personnel::class, 'Id_Personnel', 'Id_Personnel');
    }
}
