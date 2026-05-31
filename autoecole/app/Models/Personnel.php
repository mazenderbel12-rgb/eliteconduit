<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Personnel extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'personnels';
    protected $primaryKey = 'Id_Personnel';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'Id_Utilisateur',
        'Fonction',
        'Id_Vehicule',
    ];

    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'Id_Utilisateur', 'Id_Utilisateur');
    }

    public function vehicule(): BelongsTo
    {
        return $this->belongsTo(Vehicule::class, 'Id_Vehicule', 'Id_Vehicule');
    }

    public function examens(): HasMany
    {
        return $this->hasMany(Examen::class, 'Id_Personnel', 'Id_Personnel');
    }

    public function paiements(): HasMany
    {
        return $this->hasMany(Paiement::class, 'Id_Personnel', 'Id_Personnel');
    }

    public function seances(): HasMany
    {
        return $this->hasMany(Seance::class, 'Id_Personnel', 'Id_Personnel');
    }

    public function candidats(): HasMany
    {
        return $this->hasMany(Candidat::class, 'Id_Personnel', 'Id_Personnel');
    }
}
