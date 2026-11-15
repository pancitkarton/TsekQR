<?php

namespace App\Http\Middleware;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        abort_unless($user !== null, 401);
        abort_unless($user->account_status === AccountStatus::Active, 403, 'Your account is not active.');

        $hasAllowedRole = collect($roles)
            ->map(fn (string $role): ?UserRole => UserRole::tryFrom($role))
            ->filter()
            ->contains(fn (UserRole $role): bool => $user->role === $role);

        abort_unless($hasAllowedRole, 403, 'You are not authorized to access this page.');

        return $next($request);
    }
}
