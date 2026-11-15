<?php

namespace App\Livewire;

use App\Enums\AccessEventType;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\GateVerificationService;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;

class GateScanner extends Component
{
    public string $qrToken = '';

    public ?int $selectedDriverID = null;

    public Collection $availableDrivers;

    public bool $requiresDriverSelection = false;

    public ?string $scanResult = null;

    public ?string $statusColor = null;

    public string $gate = 'Main Gate';

    public string $eventType = 'entry';

    public ?int $vehicleID = null;

    public ?string $vehiclePlate = null;

    public function mount(): void
    {
        $this->availableDrivers = new Collection;
    }

    public function scanVehicle(): void
    {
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
            ->with('drivers')
            ->where('qr_code_reference', $this->qrToken)
            ->first();

        if ($vehicle === null) {
            $this->setDenied('DENIED: Invalid QR code.');

            return;
        }

        $this->vehicleID = $vehicle->id;
        $this->vehiclePlate = $vehicle->plate_number;
        $this->availableDrivers = $vehicle->drivers;
        $this->selectedDriverID = null;
        $this->requiresDriverSelection = true;
        $this->scanResult = 'ACTION REQUIRED: Select the driver behind the wheel.';
        $this->statusColor = 'amber';
    }

    public function processScan(GateVerificationService $gateVerificationService): void
    {
        if ($this->selectedDriverID === null) {
            $this->scanResult = 'ACTION REQUIRED: Select an authorized driver.';
            $this->statusColor = 'amber';

            return;
        }

        try {
            $log = $gateVerificationService->verify(
                $this->qrToken,
                User::findOrFail($this->selectedDriverID),
                auth()->user(),
                $this->gate,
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
        $this->selectedDriverID = null;
        $this->availableDrivers = new Collection;
        $this->requiresDriverSelection = false;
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
        $this->availableDrivers = new Collection;
        $this->requiresDriverSelection = false;
    }
}
