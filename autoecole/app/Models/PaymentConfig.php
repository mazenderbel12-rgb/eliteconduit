<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentConfig extends Model
{
    protected $table = 'payment_configs';

    protected $fillable = [
        'prix_heure_code',
        'prix_heure_conduite_parking',
        'prix_examen_code',
        'prix_examen_conduite',
        'prix_examen_parking',
    ];

    protected $casts = [
        'prix_heure_code' => 'double',
        'prix_heure_conduite_parking' => 'double',
        'prix_examen_code' => 'double',
        'prix_examen_conduite' => 'double',
        'prix_examen_parking' => 'double',
    ];
}
