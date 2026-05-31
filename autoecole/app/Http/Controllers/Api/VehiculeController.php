<?php

namespace App\Http\Controllers\Api;

use App\Models\Vehicule;

class VehiculeController extends ApiCrudController
{
    protected string $modelClass = Vehicule::class;
}
