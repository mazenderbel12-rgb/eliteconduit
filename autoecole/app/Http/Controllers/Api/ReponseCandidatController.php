<?php

namespace App\Http\Controllers\Api;

use App\Models\ReponseCandidat;

class ReponseCandidatController extends ApiCrudController
{
    protected string $modelClass = ReponseCandidat::class;

    public function store(\Illuminate\Http\Request $request): \Illuminate\Http\JsonResponse
    {
        if ($request->has('responses') && is_array($request->input('responses'))) {
            $responses = [];
            foreach ($request->input('responses') as $resp) {
                $responses[] = ReponseCandidat::create($resp);
            }
            return response()->json($responses, 201);
        }

        return parent::store($request);
    }
}
