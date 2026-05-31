<?php

namespace App\Http\Controllers\Api;

use App\Models\QcmTest;

class QcmTestController extends ApiCrudController
{
    protected string $modelClass = QcmTest::class;

    public function show(string $id): \Illuminate\Http\JsonResponse
    {
        $test = QcmTest::with(['questions.reponses'])->findOrFail($id);
        return response()->json($test);
    }
}
