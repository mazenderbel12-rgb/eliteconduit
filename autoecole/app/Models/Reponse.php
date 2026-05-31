<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reponse extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'reponses';
    protected $primaryKey = 'Id_Reponse';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'Id_Question',
        'TexteReponse',
        'EstCorrecte',
        'Ordre',
    ];

    protected function casts(): array
    {
        return [
            'EstCorrecte' => 'boolean',
        ];
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class, 'Id_Question', 'Id_Question');
    }

    public function reponsesCandidat(): HasMany
    {
        return $this->hasMany(ReponseCandidat::class, 'Id_Reponse', 'Id_Reponse');
    }
}
