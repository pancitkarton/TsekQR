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

    public function scanVehicle(): void
    {
        $this->vehicleID = null;
        $this->vehiclePlate = null;
        $this->driverId = null;
        $this->driverName = null;
        $this->driverEmail = null;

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
            ->with('driver')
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
        $this->driverId = $vehicle->driver->id;
        $this->driverName = $vehicle->driver->name;
        $this->driverEmail = $vehicle->driver->email;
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
        $this->driverId = null;
        $this->driverName = null;
        $this->driverEmail = null;
    }
}
