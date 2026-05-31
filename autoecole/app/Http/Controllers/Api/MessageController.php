<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\StoreMessageRequest;
use App\Http\Requests\Api\UpdateMessageRequest;
use App\Models\Candidat;
use App\Models\Examen;
use App\Models\Message;
use App\Models\Paiement;
use App\Models\Personnel;
use App\Models\Seance;
use App\Models\User;
use App\Events\MessageSent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class MessageController extends ApiCrudController
{
    protected string $modelClass = Message::class;

    public function index(): JsonResponse
    {
        $query = Message::query();
        $this->applyOwnershipScope($query, request());

        return response()->json($query->get());
    }

    public function show(string $id): JsonResponse
    {
        $query = Message::query();
        $request = request();
        $this->applyOwnershipScope($query, $request);

        $row = $query->where('Id_Message', $id)->firstOrFail();

        $this->markAsReadIfRecipient($row, $request);

        return response()->json($row->fresh());
    }

    public function conversations(Request $request): JsonResponse
    {
        $userId = (string) $request->user()->Id_Utilisateur;
        $allowed = $this->allowedContactUserIds($request);

        $messages = Message::query()
            ->where(function (Builder $q) use ($userId): void {
                $q->where(function (Builder $sq) use ($userId): void {
                    $sq->where('Id_Expediteur', $userId)
                        ->where('Supprime_Par_Expediteur', false);
                })->orWhere(function (Builder $sq) use ($userId): void {
                    $sq->where('Id_Destinataire', $userId)
                        ->where('Supprime_Par_Destinataire', false);
                });
            })
            ->orderByDesc('DateEnvoi')
            ->orderByDesc('Id_Message')
            ->get();

        $byOtherUser = [];
        foreach ($messages as $message) {
            $otherId = (string) ($message->Id_Expediteur === $userId ? $message->Id_Destinataire : $message->Id_Expediteur);

            if (!$this->isAdmin($request) && !in_array($otherId, $allowed, true)) {
                continue;
            }

            if (!isset($byOtherUser[$otherId])) {
                $byOtherUser[$otherId] = $message;
            }
        }

        $users = User::query()
            ->whereIn('Id_Utilisateur', array_keys($byOtherUser))
            ->get()
            ->keyBy('Id_Utilisateur');

        $rows = [];
        foreach ($byOtherUser as $otherId => $lastMessage) {
            $rows[] = [
                'other_user' => $users->get($otherId),
                'last_message' => $lastMessage,
            ];
        }

        return response()->json($rows);
    }

    public function contacts(Request $request): JsonResponse
    {
        $allowed = $this->allowedContactUserIds($request);
        if ($allowed === []) {
            return response()->json([]);
        }

        $query = User::query()->whereIn('Id_Utilisateur', $allowed);

        if ($request->has('q') && !empty($request->input('q'))) {
            $search = $request->input('q');
            $query->where(function ($q) use ($search) {
                $q->where('Nom', 'like', "%{$search}%")
                    ->orWhere('Prenom', 'like', "%{$search}%")
                    ->orWhere('Email', 'like', "%{$search}%")
                    ->orWhereRaw("CONCAT(Prenom, ' ', Nom) LIKE ?", ["%{$search}%"])
                    ->orWhereRaw("CONCAT(Nom, ' ', Prenom) LIKE ?", ["%{$search}%"]);
            });
        }

        $users = $query->get();

        return response()->json($users);
    }

    public function conversation(Request $request, string $otherUserId): JsonResponse
    {
        if (!$this->canTalkTo($request, $otherUserId)) {
            return response()->json(['message' => 'Forbidden: role not allowed.'], 403);
        }

        $userId = (string) $request->user()->Id_Utilisateur;
        $rows = Message::query()
            ->where(function (Builder $q) use ($userId, $otherUserId): void {
                $q->where(function (Builder $sq) use ($userId, $otherUserId): void {
                    $sq->where('Id_Expediteur', $userId)
                        ->where('Id_Destinataire', $otherUserId)
                        ->where('Supprime_Par_Expediteur', false);
                })->orWhere(function (Builder $sq) use ($userId, $otherUserId): void {
                    $sq->where('Id_Expediteur', $otherUserId)
                        ->where('Id_Destinataire', $userId)
                        ->where('Supprime_Par_Destinataire', false);
                });
            })
            ->orderBy('DateEnvoi')
            ->orderBy('Id_Message')
            ->get();

        Message::query()
            ->where('Id_Expediteur', $otherUserId)
            ->where('Id_Destinataire', $userId)
            ->where('EstLu', false)
            ->update([
                'EstLu' => true,
                'DateLecture' => Carbon::now(),
            ]);

        return response()->json($rows);
    }

    public function store(Request $request): JsonResponse
    {
        $payload = $request->validate((new StoreMessageRequest())->rules(), (new StoreMessageRequest())->messages());

        if (!isset($payload['Id_Expediteur']) || !$payload['Id_Expediteur']) {
            $payload['Id_Expediteur'] = $request->user()->Id_Utilisateur;
        }

        if (!$this->isAdmin($request)) {
            $destinataireId = (string) ($payload['Id_Destinataire'] ?? '');
            if (!$this->canTalkTo($request, $destinataireId)) {
                return response()->json(['message' => 'Forbidden: role not allowed.'], 403);
            }
        }

        if (!isset($payload['DateEnvoi']) || !$payload['DateEnvoi']) {
            $payload['DateEnvoi'] = Carbon::now();
        }

        $row = Message::query()->create($payload);

        try {
            event(new MessageSent($row));
        } catch (\Throwable $e) {
            report($e);
        }

        return response()->json($row, 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $query = Message::query();
        $this->applyOwnershipScope($query, $request);
        $row = $query->where('Id_Message', $id)->firstOrFail();

        $payload = $request->validate((new UpdateMessageRequest())->rules(), (new UpdateMessageRequest())->messages());
        if (!$this->isAdmin($request)) {
            unset($payload['Id_Expediteur']);
        }

        $row->update($payload);

        return response()->json($row);
    }

    public function deleteForMe(Request $request, string $id): JsonResponse
    {
        $userId = (string) $request->user()->Id_Utilisateur;
        $message = Message::query()->where('Id_Message', $id)->firstOrFail();

        if ((string) $message->Id_Expediteur === $userId) {
            $message->update(['Supprime_Par_Expediteur' => true]);
        } elseif ((string) $message->Id_Destinataire === $userId) {
            $message->update(['Supprime_Par_Destinataire' => true]);
        }

        // If both sides deleted it, we could actually delete from DB, 
        // but keeping it as simple soft-delete for now.

        return response()->json(['message' => 'Message hidden for you.']);
    }

    public function destroy(string $id): JsonResponse
    {
        $query = Message::query();
        $this->applyOwnershipScope($query, request());
        $row = $query->where('Id_Message', $id)->firstOrFail();
        $row->delete();

        return response()->json(['message' => 'Deleted successfully.']);
    }

    private function applyOwnershipScope($query, Request $request): void
    {
        if ($this->isAdmin($request)) {
            return;
        }

        $userId = (string) $request->user()->Id_Utilisateur;
        $allowed = $this->allowedContactUserIds($request);

        if ($allowed === []) {
            $query->whereRaw('1 = 0');
            return;
        }

        $query->where(function (Builder $q) use ($userId, $allowed): void {
            $q->where(function (Builder $sq) use ($userId, $allowed): void {
                $sq->where('Id_Expediteur', $userId)
                    ->whereIn('Id_Destinataire', $allowed);
            })->orWhere(function (Builder $sq) use ($userId, $allowed): void {
                $sq->where('Id_Destinataire', $userId)
                    ->whereIn('Id_Expediteur', $allowed);
            });
        });
    }

    private function canTalkTo(Request $request, string $otherUserId): bool
    {
        if ($otherUserId === '') {
            return false;
        }

        if ($this->isAdmin($request)) {
            return true;
        }

        return in_array($otherUserId, $this->allowedContactUserIds($request), true);
    }

    private function allowedContactUserIds(Request $request): array
    {
        if ($this->isAdmin($request)) {
            return User::query()
                ->where('Id_Utilisateur', '!=', $request->user()->Id_Utilisateur)
                ->pluck('Id_Utilisateur')
                ->map(static fn($id): string => (string) $id)
                ->all();
        }

        $userId = (string) $request->user()->Id_Utilisateur;
        $allowed = collect();

        // Always allow talking to Admins
        $adminUserIds = User::query()
            ->whereHas('role', function ($q) {
                $q->whereIn('NomRole', ['Administrateur', 'Admin', 'administrateur', 'admin']);
            })
            ->pluck('Id_Utilisateur');
        $allowed = $allowed->merge($adminUserIds);

        $candidatId = Candidat::query()
            ->where('Id_Utilisateur', $userId)
            ->value('Id_Candidat');

        if ($candidatId) {
            $assignedPersonnelId = Candidat::query()->where('Id_Candidat', $candidatId)->value('Id_Personnel');

            $personnelIds = Seance::query()->where('Id_Candidat', $candidatId)->pluck('Id_Personnel')
                ->merge([$assignedPersonnelId])
                ->merge(Examen::query()->where('Id_Candidat', $candidatId)->pluck('Id_Personnel'))
                ->merge(Paiement::query()->where('Id_Candidat', $candidatId)->pluck('Id_Personnel'))
                ->filter()
                ->unique()
                ->values();

            if ($personnelIds->isNotEmpty()) {
                $allowed = $allowed->merge(
                    Personnel::query()
                        ->whereIn('Id_Personnel', $personnelIds)
                        ->pluck('Id_Utilisateur')
                );
            }
        }

        $personnelId = Personnel::query()
            ->where('Id_Utilisateur', $userId)
            ->value('Id_Personnel');

        if ($personnelId) {
            $allowed = $allowed->merge(
                Personnel::query()->pluck('Id_Utilisateur')
            );

            $candidatIds = Seance::query()->where('Id_Personnel', $personnelId)->pluck('Id_Candidat')
                ->merge(Examen::query()->where('Id_Personnel', $personnelId)->pluck('Id_Candidat'))
                ->merge(Paiement::query()->where('Id_Personnel', $personnelId)->pluck('Id_Candidat'))
                ->unique()
                ->values();

            if ($candidatIds->isNotEmpty()) {
                $allowed = $allowed->merge(
                    Candidat::query()
                        ->whereIn('Id_Candidat', $candidatIds)
                        ->pluck('Id_Utilisateur')
                );
            }
        }

        return $allowed
            ->map(static fn($id): string => (string) $id)
            ->filter(fn(string $id): bool => $id !== $userId)
            ->unique()
            ->values()
            ->all();
    }

    private function isAdmin(Request $request): bool
    {
        $roleName = mb_strtolower(trim((string) optional($request->user()->role)->NomRole));

        return in_array($roleName, ['administrateur', 'admin'], true);
    }

    private function markAsReadIfRecipient(Message $message, Request $request): void
    {
        if ((string) $message->Id_Destinataire !== (string) $request->user()->Id_Utilisateur) {
            return;
        }

        if ((bool) $message->EstLu) {
            return;
        }

        $message->update([
            'EstLu' => true,
            'DateLecture' => Carbon::now(),
        ]);
    }
}
