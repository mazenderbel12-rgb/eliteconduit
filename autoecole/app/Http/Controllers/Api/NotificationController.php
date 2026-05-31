<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\StoreNotificationRequest;
use App\Http\Requests\Api\UpdateNotificationRequest;
use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends ApiCrudController
{
    protected string $modelClass = Notification::class;

    public function index(): JsonResponse
    {
        $query = Notification::query();
        
        if ($this->isAdmin(request())) {
            $query->withTrashed();
        } else {
            $this->applyOwnershipScope($query, request());
        }

        return response()->json($query->get());
    }

    public function show(string $id): JsonResponse
    {
        $query = Notification::query();
        if ($this->isAdmin(request())) {
            $query->withTrashed();
        } else {
            $this->applyOwnershipScope($query, request());
        }

        return response()->json($query->where('Id_Notification', $id)->firstOrFail());
    }

    public function store(Request $request): JsonResponse
    {
        $payload = $request->validate((new StoreNotificationRequest())->rules(), (new StoreNotificationRequest())->messages());

        if (!$this->isAdmin($request)) {
            $payload['Id_Utilisateur'] = $request->user()->Id_Utilisateur;
        }

        $row = Notification::query()->create($payload);

        return response()->json($row, 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $query = Notification::query();
        $this->applyOwnershipScope($query, $request);
        $row = $query->where('Id_Notification', $id)->firstOrFail();

        $payload = $request->validate((new UpdateNotificationRequest())->rules(), (new UpdateNotificationRequest())->messages());
        if (!$this->isAdmin($request)) {
            unset($payload['Id_Utilisateur']);
        }

        $row->update($payload);

        return response()->json($row);
    }

    public function destroy(string $id): JsonResponse
    {
        $query = Notification::query();
        $this->applyOwnershipScope($query, request());
        $row = $query->where('Id_Notification', $id)->firstOrFail();

        // Lorsqu'un utilisateur (quel qu'il soit) supprime la notification dans sa boîte, on la marque comme lue automatiquement
        $row->update([
            'EstLue' => true,
            'DateLecture' => now(),
        ]);

        $row->delete();

        return response()->json(['message' => 'Deleted successfully.']);
    }

    public function markAsRead(string $id): JsonResponse
    {
        $query = Notification::query();
        $this->applyOwnershipScope($query, request());
        $row = $query->where('Id_Notification', $id)->firstOrFail();

        $row->update([
            'EstLue' => true,
            'DateLecture' => now(),
        ]);

        return response()->json($row);
    }

    private function applyOwnershipScope($query, Request $request): void
    {
        if ($this->isAdmin($request)) {
            return;
        }

        $query->where('Id_Utilisateur', $request->user()->Id_Utilisateur);
    }

    private function isAdmin(Request $request): bool
    {
        $roleName = mb_strtolower(trim((string) optional($request->user()->role)->NomRole));

        return in_array($roleName, ['administrateur', 'admin'], true);
    }
}
