<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QcmTest extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'qcmtests';
    protected $primaryKey = 'Id_qcmtests';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'Titre',
        'Description',
        'DureeMinutes',
    ];

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class, 'Id_qcmtests', 'Id_qcmtests');
    }

    public function resultats(): HasMany
    {
        return $this->hasMany(Resultat::class, 'Id_qcmtests', 'Id_qcmtests');
    }
}
