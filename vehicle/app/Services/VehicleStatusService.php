<?php

namespace App\Services;

use App\Enums\VehicleStatus;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class VehicleStatusService
{
    public function activate(Vehicle $vehicle, ?User $changedBy = null, ?string $reason = null): Vehicle
    {
        return $this->transition($vehicle, VehicleStatus::Active, $changedBy, $reason);
    }

    public function deactivate(Vehicle $vehicle, ?User $changedBy = null, ?string $reason = null): Vehicle
    {
        return $this->transition($vehicle, VehicleStatus::Inactive, $changedBy, $reason);
    }

    public function transition(
        Vehicle $vehicle,
        VehicleStatus $newStatus,
        ?User $changedBy = null,
        ?string $reason = null,
    ): Vehicle {
        return DB::transaction(function () use ($vehicle, $newStatus, $changedBy, $reason): Vehicle {
            $currentVehicle = Vehicle::query()
                ->lockForUpdate()
                ->findOrFail($vehicle->getKey());

            $previousStatus = $currentVehicle->status;

            if ($previousStatus === $newStatus) {
                throw new InvalidArgumentException(
                    "Vehicle {$currentVehicle->getKey()} is already {$newStatus->value}."
                );
            }

            $currentVehicle->update(['status' => $newStatus]);
            $currentVehicle->statusHistories()->create([
                'previous_status' => $previousStatus,
                'new_status' => $newStatus,
                'reason' => $reason,
                'changed_by_user_id' => $changedBy?->getKey(),
            ]);

            return $currentVehicle->refresh();
        });
    }
}
