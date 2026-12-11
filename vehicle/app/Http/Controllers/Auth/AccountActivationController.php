<?php

namespace App\Http\Controllers\Auth;

use App\Enums\AccountStatus;
use App\Enums\DriverStatus;
use App\Enums\RegistrationStatus;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AccountActivationController extends Controller
{
    public function activate(Request $request, User $user): RedirectResponse
    {
        if ($user->account_status === AccountStatus::Active) {
            return redirect()
                ->route('login')
                ->with('status', 'Your account is already active.');
        }

        $approvedVehicleExists = $user->drivenVehicles()
            ->where('registration_status', RegistrationStatus::Approved)
            ->exists();

        if (! $approvedVehicleExists) {
            abort(403, 'Your application has not been approved yet.');
        }

        $user->forceFill([
            'account_status' => AccountStatus::Active,
            'driver_status' => DriverStatus::Active,
            'email_verified_at' => now(),
        ])->save();

        return redirect()
            ->route('login')
            ->with('status', 'Your account has been activated. You may now sign in.');
    }
}