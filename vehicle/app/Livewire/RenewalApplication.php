<?php

namespace App\Livewire;

use App\Models\AcademicCutoff;
use App\Enums\RenewalReason;
use App\Enums\RenewalStatus;
use App\Models\Document;
use App\Models\Vehicle;
use App\Models\VehicleRenewalApplication;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class RenewalApplication extends Component
{
    use WithFileUploads;

    public string $renewalReason = '';
    public ?int $vehicleId = null;
    public ?TemporaryUploadedFile $renewalDocument = null;
    public ?string $submissionMessage = null;
    public string $submissionMessageType = 'error';

    public function mount(): void
    {
        $vehicle = auth()->user()->drivenVehicles()->latest('created_at')->first();
        $this->vehicleId = $vehicle?->id;
    }

    public function submitApplication(): void
    {
        $this->validate([
            'renewalReason' => ['required', 'in:academic_cutoff,or_expiration'],
            'vehicleId' => ['required', 'integer'],
            'renewalDocument' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ], [
            'renewalReason.required' => 'Select a renewal reason.',
            'vehicleId.required' => 'Select the vehicle requiring renewal.',
            'renewalDocument.required' => 'Upload the required renewal document.',
            'renewalDocument.mimes' => 'Upload a PDF, JPG, JPEG, or PNG file.',
            'renewalDocument.max' => 'The selected document must not exceed 5 MB.',
        ]);

        $user = auth()->user();
        $vehicle = Vehicle::query()
            ->whereKey($this->vehicleId)
            ->where('driver_user_id', $user->id)
            ->first();

        if (! $vehicle) {
            $this->submissionMessage = 'That vehicle is not associated with your account.';
            $this->submissionMessageType = 'error';
            return;
        }

        $duplicate = VehicleRenewalApplication::query()
            ->where('user_id', $user->id)
            ->where('vehicle_id', $vehicle->id)
            ->where('renewal_reason', $this->renewalReason)
            ->where('status', RenewalStatus::Pending)
            ->exists();

        if ($duplicate) {
            $this->submissionMessage = 'A pending renewal application already exists for this vehicle and reason.';
            $this->submissionMessageType = 'error';
            return;
        }

        try {
            DB::transaction(function () use ($user, $vehicle): void {
                $path = $this->renewalDocument->store('renewal-documents', 'local');
                if (! $path) {
                    throw new \RuntimeException('The renewal document could not be stored.');
                }

                $application = VehicleRenewalApplication::create([
                    'user_id' => $user->id,
                    'vehicle_id' => $vehicle->id,
                    'renewal_reason' => RenewalReason::from($this->renewalReason),
                    'status' => RenewalStatus::Pending,
                ]);

                Document::create([
                    'documentable_type' => $application->getMorphClass(),
                    'documentable_id' => $application->id,
                    'document_type' => $this->renewalReason === 'academic_cutoff'
                        ? ($user->affiliation?->value === 'student' ? 'renewal_cor' : 'renewal_employee_id')
                        : 'renewal_or',
                    'file_path' => $path,
                    'file_name' => $this->renewalDocument->getClientOriginalName(),
                    'mime_type' => $this->renewalDocument->getMimeType(),
                    'file_size' => $this->renewalDocument->getSize(),
                    'uploaded_by_user_id' => $user->id,
                ]);
            });
        } catch (\Throwable $exception) {
            report($exception);
            $this->submissionMessage = 'The renewal application could not be submitted. Please try again.';
            $this->submissionMessageType = 'error';
            return;
        }

        $this->reset(['renewalReason', 'renewalDocument']);
        $this->submissionMessage = 'Renewal application submitted successfully and is pending administrator review.';
        $this->submissionMessageType = 'success';
    }

    public function removeDocument(): void
    {
        $this->reset('renewalDocument');
        $this->submissionMessage = null;
    }

    public function render()
    {
        $user = auth()->user();
        $vehicles = $user->drivenVehicles()->latest('created_at')->get();
        $selectedVehicle = $this->vehicleId
            ? $vehicles->firstWhere('id', $this->vehicleId)
            : null;
        $cutoff = AcademicCutoff::query()->latest('id')->first();
        $applications = VehicleRenewalApplication::query()
            ->where('user_id', $user->id)
            ->with(['vehicle', 'document', 'reviewer'])
            ->latest()
            ->get();

        $requiredDocument = match ($this->renewalReason) {
            'academic_cutoff' => match ($user->affiliation?->value) {
                'student' => 'Valid Certificate of Registration (COR)',
                'faculty', 'staff' => 'Valid Employee ID',
                default => 'Valid academic or employee identification document',
            },
            'or_expiration' => 'Updated Official Receipt (OR)',
            default => null,
        };

        return view('livewire.renewal-application', [
            'user' => $user,
            'vehicles' => $vehicles,
            'selectedVehicle' => $selectedVehicle,
            'cutoff' => $cutoff,
            'requiredDocument' => $requiredDocument,
            'applications' => $applications,
        ]);
    }
}
