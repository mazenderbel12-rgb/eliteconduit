<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReponseCandidat extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'reponses_candidat';
    protected $primaryKey = 'Id_Reponse_candidat';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'Id_Resultat',
        'Id_Question',
        'Id_Reponse',
    ];

    public function resultat(): BelongsTo
    {
        return $this->belongsTo(Resultat::class, 'Id_Resultat', 'Id_Resultat');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class, 'Id_Question', 'Id_Question');
    }

    public function reponse(): BelongsTo
    {
        return $this->belongsTo(Reponse::class, 'Id_Reponse', 'Id_Reponse');
    }
}
