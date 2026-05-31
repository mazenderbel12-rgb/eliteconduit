<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Paiement extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'paiements';
    protected $primaryKey = 'Id_Paiement';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'Id_Candidat',
        'Id_Personnel',
        'Montant',
        'Date_Paiement',
        'Mode_Paiement',
        'Statut',
    ];

    protected function casts(): array
    {
        return [
            'Montant' => 'decimal:2',
            'Date_Paiement' => 'date',
        ];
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
