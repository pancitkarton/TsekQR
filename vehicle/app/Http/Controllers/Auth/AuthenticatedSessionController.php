<?php

namespace App\Http\Controllers\Auth;

use App\Enums\AccountStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use App\Enums\UserRole;

class AuthenticatedSessionController extends Controller
{
    public function create(): View|RedirectResponse
    {
        if (Auth::check()) {
            $dashboardRoute = match (Auth::user()->role) {
                UserRole::Administrator => 'admin.dashboard',
                UserRole::SecurityOfficer => 'security.dashboard',
                UserRole::RegisteredUser => 'vehicle-owner.dashboard',
            };

            return redirect()->route($dashboardRoute);
        }

        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ]);

        $authenticated = Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'account_status' => AccountStatus::Active->value,
        ], $request->boolean('remember'));

        if (! $authenticated) {
            throw ValidationException::withMessages([
                'email' => 'These credentials are invalid or the account is not active.',
            ]);
        }

        $request->session()->regenerate();

        $dashboardRoute = match ($request->user()->role) {
            UserRole::Administrator => 'admin.dashboard',
            UserRole::SecurityOfficer => 'security.dashboard',
            UserRole::RegisteredUser => 'vehicle-owner.dashboard',
        };

        return redirect()->route($dashboardRoute);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
