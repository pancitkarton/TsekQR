<?php

namespace App\Services;

use App\Enums\VehicleFSMStatus;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class VehicleFSMService
{
    public function activate(Vehicle $vehicle, ?User $changedBy = null, ?string $reason = null): Vehicle
    {
        return $this->transition($vehicle, VehicleFSMStatus::Active, $changedBy, $reason);
    }

    public function deactivate(Vehicle $vehicle, ?User $changedBy = null, ?string $reason = null): Vehicle
    {
        return $this->transition($vehicle, VehicleFSMStatus::Inactive, $changedBy, $reason);
    }

    public function transition(
        Vehicle $vehicle,
        VehicleFSMStatus $newStatus,
        ?User $changedBy = null,
        ?string $reason = null,
    ): Vehicle {
        return DB::transaction(function () use ($vehicle, $newStatus, $changedBy, $reason): Vehicle {
            $currentVehicle = Vehicle::query()
                ->lockForUpdate()
                ->findOrFail($vehicle->getKey());

            $previousStatus = $currentVehicle->fsm_status;

            if ($previousStatus === $newStatus) {
                throw new InvalidArgumentException(
                    "Vehicle {$currentVehicle->getKey()} is already {$newStatus->value}."
                );
            }

            $currentVehicle->update([
                'fsm_status' => $newStatus,
            ]);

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
