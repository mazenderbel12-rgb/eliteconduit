<?php

namespace App\Http\Controllers\Api;

use App\Models\Question;

class QuestionController extends ApiCrudController
{
    protected string $modelClass = Question::class;
}
