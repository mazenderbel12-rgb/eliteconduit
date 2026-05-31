<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'questions';
    protected $primaryKey = 'Id_Question';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'Id_qcmtests',
        'QuestionText',
        'ImageQuestion',
        'Ordre',
    ];

    public function qcmTest(): BelongsTo
    {
        return $this->belongsTo(QcmTest::class, 'Id_qcmtests', 'Id_qcmtests');
    }

    public function reponses(): HasMany
    {
        return $this->hasMany(Reponse::class, 'Id_Question', 'Id_Question');
    }

    public function reponsesCandidat(): HasMany
    {
        return $this->hasMany(ReponseCandidat::class, 'Id_Question', 'Id_Question');
    }
}
