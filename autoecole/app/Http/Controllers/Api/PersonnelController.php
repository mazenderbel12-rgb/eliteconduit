<?php

namespace App\Http\Controllers\Api;

use App\Models\Personnel;

class PersonnelController extends ApiCrudController
{
    protected string $modelClass = Personnel::class;
}
