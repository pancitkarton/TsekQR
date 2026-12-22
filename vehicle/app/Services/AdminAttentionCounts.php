<?php

namespace App\Services;

use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleRegistration;
use App\Models\ViolationLog;
use App\Models\VehicleRenewalApplication;
use App\Enums\RenewalStatus;

class AdminAttentionCounts
{
    public function all(): array
    {
        $pendingVehicleCount = Vehicle::query()
            ->where('registration_status', 'pending')
            ->whereHas('driver', fn ($query) => $query->where('account_status', 'active'))
            ->count();

        $pendingAccountCount = User::query()
            ->where('account_status', 'pending')
            ->where('role', 'user')
            ->whereHas('drivenVehicles', fn ($query) => $query->where('registration_status', 'pending'))
            ->count();

        $openViolationCount = ViolationLog::query()
            ->whereIn('status', ['reported', 'under_review', 'confirmed'])
            ->count();
        $pendingRenewalCount = VehicleRenewalApplication::query()
            ->where('status', RenewalStatus::Pending)
            ->count()
            + VehicleRegistration::query()
                ->where('status', 'pending')
                ->count();

        return [
            'pending_accounts' => $pendingAccountCount,
            'pending_vehicles' => $pendingVehicleCount,
            'open_violations' => $openViolationCount,
            'pending_renewals' => $pendingRenewalCount,
        ];
    }
}
