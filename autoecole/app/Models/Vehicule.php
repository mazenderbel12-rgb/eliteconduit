<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicule extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'vehicules';
    protected $primaryKey = 'Id_Vehicule';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'Matricule',
        'Marque',
        'Modele',
        'Disponibilite',
    ];

    protected function casts(): array
    {
        return [
            'Disponibilite' => 'boolean',
        ];
    }

    public function personnels(): HasMany
    {
        return $this->hasMany(Personnel::class, 'Id_Vehicule', 'Id_Vehicule');
    }
}
