<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

abstract class ApiCrudController extends Controller
{
    protected string $modelClass;

    protected function modelInstance(): Model
    {
        return new $this->modelClass();
    }

    public function index(): JsonResponse
    {
        $rows = ($this->modelClass)::query()->get();

        return response()->json($rows);
    }

    public function store(Request $request): JsonResponse
    {
        $row = ($this->modelClass)::query()->create(
            $request->only($this->modelInstance()->getFillable())
        );

        return response()->json($row, 201);
    }

    public function show(string $id): JsonResponse
    {
        $row = ($this->modelClass)::query()->findOrFail($id);

        return response()->json($row);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $row = ($this->modelClass)::query()->findOrFail($id);
        $row->update($request->only($this->modelInstance()->getFillable()));

        return response()->json($row);
    }

    public function destroy(string $id): JsonResponse
    {
        $row = ($this->modelClass)::query()->findOrFail($id);
        $row->delete();

        return response()->json(['message' => 'Deleted successfully.']);
    }
}
