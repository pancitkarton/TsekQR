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
use App\Models\VehicleRegistration;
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
        $registration = VehicleRegistration::query()
            ->where('vehicle_id', $vehicle->getKey())
            ->where('status', 'approved')
            ->orderByDesc('reviewed_at')
            ->orderByDesc('id')
            ->first();

        $orExpiryDate = $registration?->or_expiry_date?->toDateString()
            ?? $vehicle->or_expiry_date?->toDateString();

        if ($orExpiryDate !== null && now()->toDateString() > $orExpiryDate) {
            return 'OR/CR has expired.';
        }

        if ($registration !== null && $registration->valid_until !== null) {
            if (now()->toDateString() > $registration->valid_until->toDateString()) {
                return 'Campus registration has expired.';
            }
        } elseif ($registration !== null) {
            return 'Campus registration validity is not set.';
        } elseif ($registration === null) {
            // Compatibility for pre-history records in test/transition databases.
            // The registration-history migration backfills existing approved vehicles.
            $cutoff = AcademicCutoff::query()->latest('id')->first();
            $cutoffDate = match ($driver->affiliation?->value) {
                'student' => $cutoff?->semester_cutoff?->toDateString(),
                'faculty', 'staff' => $cutoff?->school_year_cutoff?->toDateString(),
                default => null,
            };

            if ($cutoffDate !== null && now()->toDateString() > $cutoffDate) {
                return 'Campus registration has expired.';
            }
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
