<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = Auth::guard('api')->user();
        $allowedRoles = array_map(static fn (string $role): string => strtoupper(trim($role)), $roles);
        $currentRole = strtoupper((string) ($user->role ?? ''));

        if (! $user || $allowedRoles === [] || ! in_array($currentRole, $allowedRoles, true)) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden.',
                'data' => null,
            ], 403);
        }

        return $next($request);
    }
}
