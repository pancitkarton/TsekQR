<?php

namespace App\Livewire;

use App\Enums\ViolationStatus;
use App\Models\Document;
use App\Models\TemporaryVisitor;
use App\Models\Vehicle;
use App\Models\ViolationLog;
use App\Services\SqlCrudService;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class SecurityViolationReport extends Component
{
    use WithFileUploads;

    public string $qrToken = '';
    public string $lookup = '';
    public string $violationType = '';
    public string $details = '';
    public array $proofImages = [];
    public array $searchResults = [];
    public ?int $vehicleId = null;
    public ?int $temporaryVisitorId = null;
    public ?int $offendingUserId = null;
    public ?string $subjectLabel = null;
    public ?string $message = null;
    public ?string $messageType = null;

    #[On('prepare-violation-report')]
    public function prepareFromScan(?int $vehicleId = null, ?int $temporaryVisitorId = null, ?string $qrToken = null): void
    {
        $this->resetSubject();

        if ($vehicleId || $qrToken) {
            $vehicle = Vehicle::with('driver')->when(
                $vehicleId,
                fn ($query) => $query->whereKey($vehicleId),
                fn ($query) => $query->where('qr_code_reference', $qrToken),
            )->first();

            if ($vehicle) {
                $this->selectVehicle($vehicle);
            }
        } elseif ($temporaryVisitorId) {
            $temporaryVisitor = TemporaryVisitor::find($temporaryVisitorId);

            if ($temporaryVisitor) {
                $this->selectTemporaryPass($temporaryVisitor);
            }
        }

        $this->setMessage(
            $this->subjectLabel
                ? 'Scanned vehicle selected for reporting.'
                : 'The scanned record could not be found.',
            $this->subjectLabel ? 'success' : 'error',
        );

        $this->dispatch('section-changed', section: 'violations');
    }

    public function findSubject(): void
    {
        $this->resetSubject();

        $lookup = trim($this->lookup ?: $this->qrToken, " \t\n\r\0\x0B\"'");

        if ($lookup === '') {
            $this->setMessage('Enter a QR token, plate number, or owner name.', 'error');

            return;
        }

        $temporaryPasses = TemporaryVisitor::query()
            ->where('qr_token', $lookup)
            ->orWhere('vehicle_plate', $lookup)
            ->orWhere('owner_name', 'like', '%'.$lookup.'%')
            ->get();

        $vehicles = Vehicle::query()
            ->with('driver')
            ->where('qr_code_reference', $lookup)
            ->orWhere('plate_number', $lookup)
            ->orWhereHas('driver', fn ($query) => $query->where('name', 'like', '%'.$lookup.'%'))
            ->get();

        $this->searchResults = [
            ...$vehicles->map(fn (Vehicle $vehicle): array => [
                'kind' => 'vehicle',
                'id' => $vehicle->id,
                'label' => $vehicle->plate_number,
                'description' => trim($vehicle->make.' '.$vehicle->model).' · '.($vehicle->driver?->name ?? 'Registered vehicle'),
            ]),
            ...$temporaryPasses->map(fn (TemporaryVisitor $pass): array => [
                'kind' => 'temporary',
                'id' => $pass->id,
                'label' => $pass->vehicle_plate,
                'description' => $pass->vehicle_type.' · '.$pass->owner_name.' · Temporary pass',
            ]),
        ];

        if (count($this->searchResults) === 1) {
            $this->selectSearchResult($this->searchResults[0]['kind'], $this->searchResults[0]['id']);
        } elseif (count($this->searchResults) > 1) {
            $this->setMessage('Select the exact vehicle or temporary pass.', 'success');
        } else {
            $this->setMessage('No registered vehicle or temporary pass matches this search.', 'error');
        }
    }

    public function selectSearchResult(string $kind, int $id): void
    {
        $this->resetSubject();

        if ($kind === 'vehicle') {
            $vehicle = Vehicle::with('driver')->find($id);

            if ($vehicle) {
                $this->selectVehicle($vehicle);
            }
        } else {
            $temporaryVisitor = TemporaryVisitor::find($id);

            if ($temporaryVisitor && $temporaryVisitor->isUsable()) {
                $this->selectTemporaryPass($temporaryVisitor);
            }
        }

        $this->setMessage(
            $this->subjectLabel ? 'Record selected for reporting.' : 'That record is no longer available.',
            $this->subjectLabel ? 'success' : 'error',
        );
    }

    public function submitReport(): void
    {
        $this->validate([
            'violationType' => ['required', 'string', 'max:100'],
            'details' => ['required', 'string', 'max:2000'],
            'proofImages' => ['nullable', 'array', 'max:5'],
            'proofImages.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if (! $this->vehicleId && ! $this->temporaryVisitorId) {
            $this->setMessage('Select a vehicle or temporary pass before submitting the report.', 'error');

            return;
        }

        $violationValues = [
            'vehicle_id' => $this->vehicleId,
            'temporary_visitor_id' => $this->temporaryVisitorId,
            'offending_user_id' => $this->offendingUserId,
            'reported_by_user_id' => auth()->id(),
            'incident_gate' => 'Main Gate',
            'violation_details' => '['.$this->violationType.'] '.$this->details,
            'status' => ViolationStatus::Reported,
            'recorded_at' => now(),
        ];
        $violationId = app(SqlCrudService::class)->createViolation([
            ...$violationValues,
            'status' => $violationValues['status']->value,
            'recorded_at' => now(),
        ]);
        $violation = $violationId
            ? ViolationLog::findOrFail($violationId)
            : ViolationLog::create($violationValues);

        foreach ($this->proofImages as $proofImage) {
            if (! $proofImage instanceof TemporaryUploadedFile) {
                continue;
            }

            $path = $proofImage->store('violation-evidence', 'public');

            $documentValues = [
                'documentable_type' => ViolationLog::class,
                'documentable_id' => $violation->id,
                'document_type' => 'violation_evidence',
                'file_path' => $path,
                'file_name' => $proofImage->getClientOriginalName(),
                'mime_type' => $proofImage->getMimeType(),
                'file_size' => $proofImage->getSize(),
                'uploaded_by_user_id' => auth()->id(),
            ];
            $documentId = app(SqlCrudService::class)->createDocument([
                ...$documentValues,
                'documentable_type' => (new ViolationLog)->getMorphClass(),
                'documentable_id' => $violation->id,
            ]);
            if (! $documentId) {
                Document::create($documentValues);
            }
        }

        $this->reset([
            'qrToken',
            'lookup',
            'violationType',
            'details',
            'proofImages',
            'vehicleId',
            'temporaryVisitorId',
            'offendingUserId',
            'subjectLabel',
            'searchResults',
        ]);

        $this->setMessage('Violation report submitted to the administrator for review.', 'success');
    }

    public function removeProofImage(int $index): void
    {
        unset($this->proofImages[$index]);
        $this->proofImages = array_values($this->proofImages);
    }

    public function render()
    {
        return view('livewire.security-violation-report');
    }

    private function selectVehicle(Vehicle $vehicle): void
    {
        $this->vehicleId = $vehicle->id;
        $this->offendingUserId = $vehicle->driver_user_id;
        $this->subjectLabel = $vehicle->plate_number.' — '.($vehicle->driver?->name ?? 'Registered vehicle');
    }

    private function selectTemporaryPass(TemporaryVisitor $temporaryVisitor): void
    {
        $this->temporaryVisitorId = $temporaryVisitor->id;
        $this->subjectLabel = $temporaryVisitor->vehicle_plate.' — '.$temporaryVisitor->owner_name;
    }

    private function resetSubject(): void
    {
        $this->vehicleId = null;
        $this->temporaryVisitorId = null;
        $this->offendingUserId = null;
        $this->subjectLabel = null;
        $this->searchResults = [];
        $this->message = null;
        $this->messageType = null;
    }

    private function setMessage(string $message, string $type): void
    {
        $this->message = $message;
        $this->messageType = $type;
    }
}

