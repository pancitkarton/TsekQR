<?php

namespace App\Livewire;

use App\Enums\RegistrationStatus;
use App\Enums\RenewalStatus;
use App\Enums\UserRole;
use App\Models\AccessLog;
use App\Models\VehicleRenewalApplication;
use App\Models\VehicleRegistration;
use App\Services\AdminAttentionCounts;
use Livewire\Attributes\On;
use Livewire\Component;

class AdminNotificationSummary extends Component
{
    #[On('admin-records-updated')]
    public function refreshSummary(): void
    {
    }

    public function render()
    {
        $items = [];
        $user = auth()->user();
        $role = $user?->role;
        $label = match ($role) {
            UserRole::RegisteredUser => 'Registration Alerts',
            UserRole::SecurityOfficer => 'Recent Security Alerts',
            UserRole::Administrator => 'Governance Alerts',
            default => 'Notifications',
        };

        if ($role === UserRole::RegisteredUser && $user) {
            $rejectedVehicles = $user->drivenVehicles()
                ->where('registration_status', RegistrationStatus::Rejected)
                ->count();
            $rejectedRenewals = VehicleRegistration::query()
                ->where('status', RegistrationStatus::Rejected)
                ->whereHas('vehicle', fn ($query) => $query->where('driver_user_id', $user->id))
                ->whereNotExists(fn ($query) => $query
                    ->selectRaw('1')
                    ->from('vehicle_registrations as newer')
                    ->whereColumn('newer.vehicle_id', 'vehicle_registrations.vehicle_id')
                    ->whereColumn('newer.id', '>', 'vehicle_registrations.id'))
                ->count();
            $rejectedApplications = VehicleRenewalApplication::query()
                ->where('user_id', $user->id)
                ->where('status', RenewalStatus::Rejected)
                ->count();

            if ($rejectedVehicles > 0) {
                $items[] = [
                    'label' => 'Rejected registrations',
                    'tab' => 'vehicle',
                    'count' => $rejectedVehicles,
                    'message' => 'Review the rejection details and update your registration.',
                ];
            }

            if ($rejectedRenewals + $rejectedApplications > 0) {
                $items[] = [
                    'label' => 'Declined renewals',
                    'tab' => 'vehicle',
                    'count' => $rejectedRenewals + $rejectedApplications,
                    'message' => 'Review the administrator feedback before resubmitting.',
                ];
            }
        } elseif ($role === UserRole::SecurityOfficer && $user) {
            $deniedScans = AccessLog::query()
                ->where('scanned_by_user_id', $user->id)
                ->where('verification_outcome', 'denied')
                ->where('scanned_at', '>=', now()->subDay())
                ->count();

            if ($deniedScans > 0) {
                $items[] = [
                    'label' => 'Denied scans',
                    'tab' => 'activity',
                    'count' => $deniedScans,
                    'message' => 'Recorded in the last 24 hours.',
                ];
            }
        } elseif ($role === UserRole::Administrator) {
            $counts = app(AdminAttentionCounts::class)->all();

            if ($counts['pending_accounts'] > 0) {
                $items[] = [
                    'label' => 'Account approvals',
                    'tab' => 'account-approvals',
                    'count' => $counts['pending_accounts'],
                    'message' => 'User account'.($counts['pending_accounts'] === 1 ? ' is' : 's are').' waiting for review.',
                ];
            }

            if ($counts['pending_vehicles'] > 0) {
                $items[] = [
                    'label' => 'Vehicle approvals',
                    'tab' => 'vehicle-approvals',
                    'count' => $counts['pending_vehicles'],
                    'message' => 'Vehicle registration'.($counts['pending_vehicles'] === 1 ? ' needs' : 's need').' attention.',
                ];
            }

            if ($counts['open_violations'] > 0) {
                $items[] = [
                    'label' => 'Violations',
                    'tab' => 'violations',
                    'count' => $counts['open_violations'],
                    'message' => 'Violation record'.($counts['open_violations'] === 1 ? ' needs' : 's need').' attention.',
                ];
            }

            if ($counts['pending_renewals'] > 0) {
                $items[] = [
                    'label' => 'Renewal review',
                    'tab' => 'renewal-applications',
                    'count' => $counts['pending_renewals'],
                    'message' => 'Vehicle renewal'.($counts['pending_renewals'] === 1 ? ' needs' : 's need').' administrator review.',
                ];
            }
        }

        $total = array_sum(array_column($items, 'count'));

        return view('livewire.admin-notification-summary', [
            'count' => $total,
            'items' => $items,
            'label' => $label,
        ]);
    }
}
