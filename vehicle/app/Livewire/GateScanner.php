<?php

namespace App\Livewire;

use App\Enums\AccessEventType;
use App\Enums\VerificationOutcome;
use App\Models\AccessLog;
use App\Models\TemporaryVisitor;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\GateVerificationService;
use App\Services\EligibilityStatusService;
use Livewire\Attributes\On;
use App\Services\SqlCrudService;
use Livewire\Component;

class GateScanner extends Component
{
    public string $qrToken = '';
    public ?int $driverId = null;
    public ?int $temporaryVisitorId = null;
    public ?string $driverName = null;
    public ?string $driverEmail = null;
    public ?string $driverIdNumber = null;
    public ?string $scanResult = null;
    public ?string $statusColor = null;
    public string $eventType = 'entry';
    public ?int $vehicleID = null;
    public ?string $vehiclePlate = null;
    public ?string $vehicleType = null;
    public ?string $vehicleMakeModel = null;
    public ?string $vehicleColor = null;
    public ?string $vehicleOrExpiry = null;
    public ?string $vehicleStatus = null;
    public ?string $driverAffiliation = null;
    public ?string $driverStatus = null;
    public ?string $driverPhotoUrl = null;

    #[On('plate-vehicle-selected')]
    public function selectPlateVehicle(int $vehicleId): void
    {
        $vehicle = Vehicle::query()
            ->with('driver.documents')
            ->find($vehicleId);

        if ($vehicle === null) {
            $this->setDenied('DENIED: The selected vehicle could not be found.');
            return;
        }

        $this->loadRegisteredVehicle($vehicle);
    }

    public function scanVehicle(?string $qrToken = null): void
    {
        $this->resetScanDetails();
        if ($qrToken !== null) {
            $this->qrToken = $qrToken;
        }
        $this->qrToken = trim($this->qrToken, " \t\n\r\0\x0B\"'");

        $temporaryVisitor = TemporaryVisitor::query()
            ->where('qr_token', $this->qrToken)
            ->first();

        if ($temporaryVisitor) {
            $this->loadTemporaryPass($temporaryVisitor);
            return;
        }

        $vehicle = Vehicle::query()->with('driver.documents')->where('qr_code_reference', $this->qrToken)->first();

        if ($vehicle === null) {
            $this->setDenied('DENIED: Invalid QR code.');
            return;
        }

        $this->loadRegisteredVehicle($vehicle);
    }

    private function loadRegisteredVehicle(Vehicle $vehicle): void
    {
        $this->qrToken = $vehicle->qr_code_reference ?? '';

        if ($vehicle->driver === null) {
            $this->setDenied('DENIED: This vehicle has no registered driver.');
            return;
        }

        $this->vehicleID = $vehicle->id;
        $this->vehiclePlate = $vehicle->plate_number;
        $this->vehicleType = $vehicle->vehicle_type;
        $this->vehicleMakeModel = trim($vehicle->make.' '.$vehicle->model);
        $this->vehicleColor = $vehicle->color;
        $this->vehicleOrExpiry = $vehicle->or_expiry_date?->format('M d, Y');
        $this->vehicleStatus = ucfirst($vehicle->status?->value ?? 'unknown');
        $this->driverId = $vehicle->driver->id;
        $this->driverName = $vehicle->driver->name;
        $this->driverEmail = $vehicle->driver->email;
        $this->driverIdNumber = $vehicle->driver->id_number;
        $this->driverAffiliation = ucfirst($vehicle->driver->affiliation?->value ?? 'Not specified');
        $this->driverStatus = ucfirst($vehicle->driver->driver_status?->value ?? 'unknown');
        $driverPhoto = $vehicle->driver->documents->firstWhere('document_type', 'driver_photo');
        $this->driverPhotoUrl = $driverPhoto ? route('security.documents.view', $driverPhoto) : null;
        $denialReason = app(EligibilityStatusService::class)->denialReason($vehicle, $vehicle->driver);

        if ($denialReason !== null) {
            $this->scanResult = 'DENIED: '.$denialReason;
            $this->statusColor = 'red';
        } else {
            $this->scanResult = 'VERIFIED: Vehicle and driver are active. Choose entry or exit.';
            $this->statusColor = 'green';
        }
    }

    public function openViolationReport(): void
    {
        $this->dispatch(
            'prepare-violation-report',
            vehicleId: $this->vehicleID,
            temporaryVisitorId: $this->temporaryVisitorId,
            qrToken: $this->qrToken,
        );
    }

    public function processScan(GateVerificationService $gateVerificationService): void
    {
        if ($this->temporaryVisitorId !== null) {
            $this->processTemporaryPass();
            return;
        }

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
        $this->temporaryVisitorId = null;
        $this->driverName = null;
        $this->driverEmail = null;
        $this->driverIdNumber = null;
        $this->vehicleID = null;
        $this->vehiclePlate = null;
        $this->vehicleType = null;
        $this->vehicleMakeModel = null;
        $this->vehicleColor = null;
        $this->vehicleOrExpiry = null;
        $this->vehicleStatus = null;
        $this->driverAffiliation = null;
        $this->driverStatus = null;
        $this->driverPhotoUrl = null;
    }

    public function render()
    {
        return view('livewire.gate-scanner');
    }

    private function loadTemporaryPass(TemporaryVisitor $temporaryVisitor): void
    {
        if (! $temporaryVisitor->isUsable()) {
            $this->setDenied('DENIED: This temporary vehicle pass has expired or is no longer active.');
            return;
        }

        $this->temporaryVisitorId = $temporaryVisitor->id;
        $this->vehiclePlate = $temporaryVisitor->vehicle_plate;
        $this->vehicleType = $temporaryVisitor->vehicle_type;
        $this->vehicleMakeModel = trim($temporaryVisitor->vehicle_make.' '.$temporaryVisitor->vehicle_model);
        $this->vehicleColor = $temporaryVisitor->vehicle_color;
        $this->vehicleStatus = 'Temporary pass active';
        $this->driverName = $temporaryVisitor->owner_name;
        $this->driverEmail = $temporaryVisitor->owner_contact;
        $this->driverAffiliation = 'Temporary vehicle owner';
        $this->driverStatus = 'Pass valid until '.$temporaryVisitor->expires_at->format('M d, Y h:i A');
        $this->scanResult = 'ACTION REQUIRED: Confirm the temporary vehicle pass, then choose entry or exit.';
        $this->statusColor = 'amber';
    }

    private function processTemporaryPass(): void
    {
        $temporaryVisitor = TemporaryVisitor::find($this->temporaryVisitorId);

        if (! $temporaryVisitor || ! $temporaryVisitor->isUsable()) {
            $this->setDenied('DENIED: This temporary vehicle pass has expired or is no longer active.');
            return;
        }

        $accessValues = [
            'vehicle_id' => null,
            'temporary_visitor_id' => $temporaryVisitor->id,
            'driver_user_id' => null,
            'scanned_by_user_id' => auth()->id(),
            'gate' => 'Main Gate',
            'event_type' => AccessEventType::from($this->eventType),
            'verification_outcome' => VerificationOutcome::Allowed,
            'denial_reason' => null,
            'scanned_at' => now(),
        ];
        $accessLogId = app(SqlCrudService::class)->createAccessLog([
            ...$accessValues,
            'event_type' => $accessValues['event_type']->value,
            'verification_outcome' => $accessValues['verification_outcome']->value,
        ]);
        if (! $accessLogId) {
            AccessLog::create($accessValues);
        }

        $this->scanResult = 'AUTHORIZED: Temporary vehicle access logged successfully.';
        $this->statusColor = 'green';
        $this->resetScannerState();
    }

    private function resetScanDetails(): void
    {
        $this->scanResult = null;
        $this->statusColor = null;
        $this->driverId = null;
        $this->temporaryVisitorId = null;
        $this->driverName = null;
        $this->driverEmail = null;
        $this->driverIdNumber = null;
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
        $this->temporaryVisitorId = null;
        $this->driverName = null;
        $this->driverEmail = null;
        $this->driverAffiliation = null;
        $this->driverStatus = null;
        $this->driverPhotoUrl = null;
    }
}

