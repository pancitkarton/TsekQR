<?php

namespace App\Services;

use App\Enums\RegistrationStatus;
use App\Models\Vehicle;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use LogicException;

class QrCodeService
{
    public function issue(Vehicle $vehicle): Vehicle
    {
        return DB::transaction(function () use ($vehicle): Vehicle {
            $currentVehicle = $this->lockVehicle($vehicle);

            $this->ensureApproved($currentVehicle);

            if ($currentVehicle->qr_code_reference !== null) {
                return $currentVehicle;
            }

            return $this->saveToken($currentVehicle);
        });
    }

    public function reissue(Vehicle $vehicle): Vehicle
    {
        return DB::transaction(function () use ($vehicle): Vehicle {
            $currentVehicle = $this->lockVehicle($vehicle);

            $this->ensureApproved($currentVehicle);

            return $this->saveToken($currentVehicle);
        });
    }

    public function revoke(Vehicle $vehicle): Vehicle
    {
        return DB::transaction(function () use ($vehicle): Vehicle {
            $currentVehicle = $this->lockVehicle($vehicle);
            $currentVehicle->update(['qr_code_reference' => null]);

            return $currentVehicle->refresh();
        });
    }

    protected function lockVehicle(Vehicle $vehicle): Vehicle
    {
        return Vehicle::query()
            ->lockForUpdate()
            ->findOrFail($vehicle->getKey());
    }

    protected function ensureApproved(Vehicle $vehicle): void
    {
        if ($vehicle->registration_status !== RegistrationStatus::Approved) {
            throw new LogicException('A QR code can only be issued for an approved vehicle.');
        }
    }

    protected function saveToken(Vehicle $vehicle): Vehicle
    {
        do {
            $token = Str::random(64);
        } while (Vehicle::query()->where('qr_code_reference', $token)->exists());

        $vehicle->update(['qr_code_reference' => $token]);

        return $vehicle->refresh();
    }
}
