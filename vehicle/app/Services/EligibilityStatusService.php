<?php

namespace App\Services;

use App\Enums\AccountStatus;
use App\Enums\Affiliation;
use App\Enums\DriverStatus;
use App\Enums\VehicleStatus;
use App\Models\AcademicCutoff;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleRenewalApplication;
use App\Enums\RenewalReason;
use App\Enums\RenewalStatus;
use Illuminate\Support\Facades\DB;

class EligibilityStatusService
{
    public function denialReason(Vehicle $vehicle, User $user): ?string
    {
        $academicReason = $this->academicReason($user);
        if ($academicReason !== null) {
            return 'Vehicle validity period has expired.';
        }

        if ($this->orReason($vehicle) !== null) {
            return 'Vehicle OR has expired.';
        }

        if ($vehicle->status !== VehicleStatus::Active) {
            return 'Vehicle is inactive.';
        }

        if (! $vehicle->hasValidDriverAuthorization($user)) {
            return 'Driver is not authorized for this vehicle.';
        }

        if ($user->account_status !== AccountStatus::Active) {
            return 'Driver is not active.';
        }

        if ($user->driver_status !== DriverStatus::Active) {
            return 'Driver is not active.';
        }

        return null;
    }

    public function sync(): array
    {
        $today = now()->setTimezone('Asia/Manila')->startOfDay();
        $cutoff = AcademicCutoff::query()->latest('id')->first();
        $academicUpdates = 0;
        $orUpdates = 0;

        DB::transaction(function () use ($today, $cutoff, &$academicUpdates, &$orUpdates): void {
            if ($cutoff) {
                foreach (User::query()->where('role', 'user')->with('drivenVehicles')->get() as $owner) {
                    $approvedAcademicRenewal = VehicleRenewalApplication::query()
                        ->where('user_id', $owner->id)
                        ->where('renewal_reason', RenewalReason::AcademicCutoff)
                        ->where('status', RenewalStatus::Approved)
                        ->exists();

                    if ($approvedAcademicRenewal) {
                        continue;
                    }

                    $applicableCutoff = match ($owner->affiliation) {
                        Affiliation::Student => $cutoff->semester_cutoff,
                        Affiliation::Faculty, Affiliation::Staff => $cutoff->school_year_cutoff,
                        default => null,
                    };

                    if (! $applicableCutoff || $today->lt($applicableCutoff->copy()->setTimezone('Asia/Manila')->startOfDay())) {
                        continue;
                    }

                    if ($owner->account_status === AccountStatus::Active) {
                        $owner->account_status = AccountStatus::Inactive;
                        $owner->save();
                        $academicUpdates++;
                    }

                    foreach ($owner->drivenVehicles as $vehicle) {
                        if ($vehicle->status === VehicleStatus::Active) {
                            $vehicle->status = VehicleStatus::Inactive;
                            $vehicle->save();
                        }
                    }
                }
            }

            foreach (Vehicle::query()->where('status', VehicleStatus::Active->value)->get() as $vehicle) {
                if (! $vehicle->or_expiry_date || $today->lt($vehicle->or_expiry_date->copy()->setTimezone('Asia/Manila')->startOfDay())) {
                    continue;
                }

                $vehicle->status = VehicleStatus::Inactive;
                $vehicle->save();
                $orUpdates++;
            }
        });

        return [
            'academic_cutoff_accounts' => $academicUpdates,
            'or_expired_vehicles' => $orUpdates,
        ];
    }

    public function academicReason(User $owner): ?string
    {
        $approvedAcademicRenewal = VehicleRenewalApplication::query()
            ->where('user_id', $owner->id)
            ->where('renewal_reason', RenewalReason::AcademicCutoff)
            ->where('status', RenewalStatus::Approved)
            ->exists();

        if ($approvedAcademicRenewal) {
            return null;
        }

        $cutoff = AcademicCutoff::query()->latest('id')->first();
        if (! $cutoff) {
            return null;
        }

        $applicableCutoff = match ($owner->affiliation) {
            Affiliation::Student => $cutoff->semester_cutoff,
            Affiliation::Faculty, Affiliation::Staff => $cutoff->school_year_cutoff,
            default => null,
        };

        $today = now()->setTimezone('Asia/Manila')->startOfDay();
        if (! $applicableCutoff || $today->lt($applicableCutoff->copy()->setTimezone('Asia/Manila')->startOfDay())) {
            return null;
        }

        return 'Academic cutoff reached ('.
            ($owner->affiliation === Affiliation::Student ? 'semester' : 'school year').
            ' cutoff: '.$applicableCutoff->format('M d, Y').')';
    }

    public function orReason(Vehicle $vehicle): ?string
    {
        if (! $vehicle->or_expiry_date) {
            return null;
        }

        $today = now()->setTimezone('Asia/Manila')->startOfDay();
        if ($today->lt($vehicle->or_expiry_date->copy()->setTimezone('Asia/Manila')->startOfDay())) {
            return null;
        }

        return 'OR expired on '.$vehicle->or_expiry_date->format('M d, Y');
    }
}
