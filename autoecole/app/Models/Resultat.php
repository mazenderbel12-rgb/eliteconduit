<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Resultat extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'resultats';
    protected $primaryKey = 'Id_Resultat';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'Id_qcmtests',
        'Id_Candidat',
        'DateDebut',
        'DateFin',
        'Score',
        'Statut',
    ];

    protected function casts(): array
    {
        return [
            'DateDebut' => 'datetime',
            'DateFin' => 'datetime',
            'Score' => 'decimal:2',
        ];
    }

    public function qcmTest(): BelongsTo
    {
        return $this->belongsTo(QcmTest::class, 'Id_qcmtests', 'Id_qcmtests');
    }

    public function candidat(): BelongsTo
    {
        return $this->belongsTo(Candidat::class, 'Id_Candidat', 'Id_Candidat');
    }

    public function reponsesCandidat(): HasMany
    {
        return $this->hasMany(ReponseCandidat::class, 'Id_Resultat', 'Id_Resultat');
    }
}
