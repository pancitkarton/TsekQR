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
        $allowsInactiveAccount = in_array('user', $roles, true);
        $allowedStatuses = $allowsInactiveAccount
            ? [AccountStatus::Active, AccountStatus::Inactive]
            : [AccountStatus::Active];

        abort_unless(in_array($user->account_status, $allowedStatuses, true), 403, 'Your account is not active.');

        $hasAllowedRole = collect($roles)
            ->map(fn (string $role): ?UserRole => UserRole::tryFrom($role))
            ->filter()
            ->contains(fn (UserRole $role): bool => $user->role === $role);

        abort_unless($hasAllowedRole, 403, 'You are not authorized to access this page.');

        return $next($request);
    }
}
