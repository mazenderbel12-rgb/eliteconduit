<?php

namespace App\Http\Controllers\Api;

use App\Models\Role;

class RoleController extends ApiCrudController
{
    protected string $modelClass = Role::class;
}
