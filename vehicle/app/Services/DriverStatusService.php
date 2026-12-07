<?php

namespace App\Services;

use App\Enums\DriverStatus;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class DriverStatusService
{
    public function activate(
        User $driver,
        ?User $changedBy = null,
        ?string $reason = null,
        ?CarbonInterface $effectiveDate = null,
    ): User {
        return $this->transition($driver, DriverStatus::Active, $changedBy, $reason, $effectiveDate);
    }

    public function deactivate(
        User $driver,
        ?User $changedBy = null,
        ?string $reason = null,
        ?CarbonInterface $effectiveDate = null,
    ): User {
        return $this->transition($driver, DriverStatus::Inactive, $changedBy, $reason, $effectiveDate);
    }

    public function suspend(
        User $driver,
        ?User $changedBy = null,
        ?string $reason = null,
        ?CarbonInterface $effectiveDate = null,
    ): User {
        return $this->transition($driver, DriverStatus::Suspended, $changedBy, $reason, $effectiveDate);
    }

    public function transition(
        User $driver,
        DriverStatus $newStatus,
        ?User $changedBy = null,
        ?string $reason = null,
        ?CarbonInterface $effectiveDate = null,
    ): User {
        return DB::transaction(function () use ($driver, $newStatus, $changedBy, $reason, $effectiveDate): User {
            $currentDriver = User::query()
                ->lockForUpdate()
                ->findOrFail($driver->getKey());

            $previousStatus = $currentDriver->driver_status;

            if ($previousStatus === $newStatus) {
                throw new InvalidArgumentException(
                    "Driver {$currentDriver->getKey()} is already {$newStatus->value}."
                );
            }

            $currentDriver->update(['driver_status' => $newStatus]);
            $currentDriver->driverStatusHistories()->create([
                'previous_status' => $previousStatus,
                'new_status' => $newStatus,
                'reason' => $reason,
                'changed_by_user_id' => $changedBy?->getKey(),
                'effective_date' => $effectiveDate?->toDateString(),
            ]);

            return $currentDriver->refresh();
        });
    }
}
