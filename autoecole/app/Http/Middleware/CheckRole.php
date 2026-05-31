<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string ...$allowedRoles): Response
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $roleId = (string) $user->Id_Role;
        $roleName = (string) optional($user->role)->NomRole;
        $normalizedRoleName = mb_strtolower(trim($roleName));
        $normalizedAllowed = array_map(
            static fn (string $role): string => mb_strtolower(trim($role)),
            $allowedRoles
        );

        if (
            in_array($roleId, $allowedRoles, true)
            || in_array($normalizedRoleName, $normalizedAllowed, true)
            || ($normalizedRoleName === 'admin' && in_array('administrateur', $normalizedAllowed, true))
            || ($normalizedRoleName === 'administrateur' && in_array('admin', $normalizedAllowed, true))
        ) {
            return $next($request);
        }

        return response()->json(['message' => 'Forbidden: role not allowed.'], 403);
    }
}
