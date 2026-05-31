<?php

namespace App\Http\Controllers\Api;

use App\Models\Reponse;

class ReponseController extends ApiCrudController
{
    protected string $modelClass = Reponse::class;
}
