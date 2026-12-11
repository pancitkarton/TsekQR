<?php

namespace App\Livewire;

use App\Enums\AccessEventType;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\GateVerificationService;
use Livewire\Component;

class GateScanner extends Component
{
    public string $qrToken = '';

    public ?int $driverId = null;

    public ?string $driverName = null;

    public ?string $driverEmail = null;

    public ?string $scanResult = null;

    public ?string $statusColor = null;

    public string $eventType = 'entry';

    public ?int $vehicleID = null;

    public ?string $vehiclePlate = null;

    public ?string $vehicleType = null;

    public ?string $vehicleMakeModel = null;

    public ?string $vehicleColor = null;

    public ?string $vehicleStatus = null;

    public ?string $driverAffiliation = null;

    public ?string $driverStatus = null;

    public ?string $driverPhotoUrl = null;

    public function scanVehicle(): void
    {
        $this->vehicleID = null;
        $this->vehiclePlate = null;
        $this->vehicleType = null;
        $this->vehicleMakeModel = null;
        $this->vehicleColor = null;
        $this->vehicleStatus = null;
        $this->driverId = null;
        $this->driverName = null;
        $this->driverEmail = null;
        $this->driverAffiliation = null;
        $this->driverStatus = null;
        $this->driverPhotoUrl = null;

        $this->qrToken = trim($this->qrToken);

        if (strlen($this->qrToken) >= 2) {
            $firstCharacter = $this->qrToken[0];
            $lastCharacter = $this->qrToken[strlen($this->qrToken) - 1];

            if (($firstCharacter === '"' && $lastCharacter === '"')
                || ($firstCharacter === "'" && $lastCharacter === "'")) {
                $this->qrToken = substr($this->qrToken, 1, -1);
            }
        }

        $vehicle = Vehicle::query()
            ->with('driver.documents')
            ->where('qr_code_reference', $this->qrToken)
            ->first();

        if ($vehicle === null) {
            $this->setDenied('DENIED: Invalid QR code.');

            return;
        }

        if ($vehicle->driver === null) {
            $this->setDenied('DENIED: This vehicle has no registered driver.');

            return;
        }

        $this->vehicleID = $vehicle->id;
        $this->vehiclePlate = $vehicle->plate_number;
        $this->vehicleType = $vehicle->vehicle_type;
        $this->vehicleMakeModel = trim($vehicle->make.' '.$vehicle->model);
        $this->vehicleColor = $vehicle->color;
        $this->vehicleStatus = ucfirst($vehicle->status?->value ?? 'unknown');
        $this->driverId = $vehicle->driver->id;
        $this->driverName = $vehicle->driver->name;
        $this->driverEmail = $vehicle->driver->email;
        $this->driverAffiliation = ucfirst($vehicle->driver->affiliation?->value ?? 'Not specified');
        $this->driverStatus = ucfirst($vehicle->driver->driver_status?->value ?? 'unknown');
        $driverPhoto = $vehicle->driver->documents->firstWhere('document_type', 'driver_photo');
        $this->driverPhotoUrl = $driverPhoto
            ? route('security.documents.view', $driverPhoto)
            : null;
        $this->scanResult = 'ACTION REQUIRED: Visually confirm the driver, then choose entry or exit.';
        $this->statusColor = 'amber';
    }

    public function processScan(GateVerificationService $gateVerificationService): void
    {
        if ($this->driverId === null) {
            $this->scanResult = 'ACTION REQUIRED: Scan a vehicle first.';
            $this->statusColor = 'amber';

            return;
        }

        try {
            $log = $gateVerificationService->verify(
                $this->qrToken,
                User::findOrFail($this->driverId),
                auth()->user(),
                'Main Gate',
                AccessEventType::from($this->eventType),
            );

            if ($log->isAllowed()) {
                $this->scanResult = 'AUTHORIZED: Access logged successfully.';
                $this->statusColor = 'green';
            } else {
                $this->setDenied('DENIED: '.$log->denial_reason);
            }
        } catch (\Throwable) {
            $this->setDenied('DENIED: The selected driver or QR code is invalid.');
        }

        $this->resetScannerState();
    }

    public function resetScannerState(): void
    {
        $this->qrToken = '';
        $this->driverId = null;
        $this->driverName = null;
        $this->driverEmail = null;
        $this->vehicleID = null;
        $this->vehiclePlate = null;
        $this->vehicleType = null;
        $this->vehicleMakeModel = null;
        $this->vehicleColor = null;
        $this->vehicleStatus = null;
        $this->driverAffiliation = null;
        $this->driverStatus = null;
        $this->driverPhotoUrl = null;
    }

    public function render()
    {
        return view('livewire.gate-scanner');
    }

    private function setDenied(string $message): void
    {
        $this->scanResult = $message;
        $this->statusColor = 'red';
        $this->vehicleID = null;
        $this->vehiclePlate = null;
        $this->vehicleType = null;
        $this->vehicleMakeModel = null;
        $this->vehicleColor = null;
        $this->vehicleStatus = null;
        $this->driverId = null;
        $this->driverName = null;
        $this->driverEmail = null;
        $this->driverAffiliation = null;
        $this->driverStatus = null;
        $this->driverPhotoUrl = null;
    }
}
