<?php

namespace App\Services;

use App\Enums\AccessEventType;
use App\Enums\DriverStatus;
use App\Enums\VehicleStatus;
use App\Enums\VerificationOutcome;
use App\Models\AccessLog;
use App\Models\AcademicCutoff;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Support\Facades\DB;

class GateVerificationService
{
    public function verify(
        string $qrCodeReference,
        User $driver,
        User $securityOfficer,
        string $gate,
        AccessEventType $eventType,
    ): AccessLog {
        return DB::transaction(function () use (
            $qrCodeReference,
            $driver,
            $securityOfficer,
            $gate,
            $eventType,
        ): AccessLog {
            $vehicle = Vehicle::query()
                ->lockForUpdate()
                ->where('qr_code_reference', $qrCodeReference)
                ->firstOrFail();

            $currentDriver = User::query()
                ->lockForUpdate()
                ->findOrFail($driver->getKey());

            $denialReason = $this->denialReason($vehicle, $currentDriver);
            $outcome = $denialReason === null
                ? VerificationOutcome::Allowed
                : VerificationOutcome::Denied;

            return AccessLog::create([
                'vehicle_id' => $vehicle->getKey(),
                'driver_user_id' => $currentDriver->getKey(),
                'scanned_by_user_id' => $securityOfficer->getKey(),
                'gate' => $gate,
                'event_type' => $eventType,
                'verification_outcome' => $outcome,
                'denial_reason' => $denialReason,
            ]);
        });
    }

    protected function denialReason(Vehicle $vehicle, User $driver): ?string
    {
        $cutoff = AcademicCutoff::query()->latest('id')->first();
        $cutoffDate = match ($driver->affiliation?->value) {
            'student' => $cutoff?->semester_cutoff?->toDateString(),
            'faculty', 'staff' => $cutoff?->school_year_cutoff?->toDateString(),
            default => null,
        };

        if ($cutoffDate !== null && now()->toDateString() > $cutoffDate) {
            return 'Vehicle validity period has expired.';
        }

        if ($vehicle->status !== VehicleStatus::Active) {
            return 'Vehicle is inactive.';
        }

        if (! $vehicle->hasValidDriverAuthorization($driver)) {
            return 'Driver is not authorized for this vehicle.';
        }

        if ($driver->driver_status !== DriverStatus::Active) {
            return 'Driver is not active.';
        }

        return null;
    }
}
