<?php

namespace App\Http\Controllers;

use App\Enums\RegistrationStatus;
use App\Enums\VehicleStatus;
use App\Models\Vehicle;
use App\Models\VehicleRegistration;
use App\Services\SqlCrudService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class VehicleOwnerVehicleController extends Controller
{
    public function renew(Request $request, Vehicle $vehicle): RedirectResponse
    {
        abort_unless((int) $vehicle->driver_user_id === (int) $request->user()->getKey(), 403);
        abort_unless($vehicle->isApproved(), 422, 'Only approved vehicles can be renewed.');

        $data = $request->validate([
            'or_number' => ['required', 'string', 'max:50'],
            'or_expiry_date' => ['required', 'date', 'after:today'],
            'document' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        if ($vehicle->registrations()->where('status', RegistrationStatus::Pending->value)->exists()) {
            return redirect()->route('vehicle-owner.dashboard')
                ->withErrors(['renewal' => 'A renewal for this vehicle is already awaiting review.']);
        }

        $storedPath = null;

        try {
            DB::transaction(function () use ($request, $vehicle, $data, &$storedPath): void {
                $lockedVehicle = Vehicle::query()->lockForUpdate()->findOrFail($vehicle->getKey());
                abort_unless((int) $lockedVehicle->driver_user_id === (int) $request->user()->getKey(), 403);
                abort_unless($lockedVehicle->isApproved(), 422, 'Only approved vehicles can be renewed.');

                if ($lockedVehicle->registrations()->where('status', RegistrationStatus::Pending->value)->exists()) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'renewal' => 'A renewal for this vehicle is already awaiting review.',
                    ]);
                }

                $registration = VehicleRegistration::query()->create([
                    'vehicle_id' => $lockedVehicle->getKey(),
                    'term_label' => 'Pending term review',
                    'or_number' => trim($data['or_number']),
                    'or_expiry_date' => $data['or_expiry_date'],
                    'valid_until' => null,
                    'status' => RegistrationStatus::Pending,
                    'submitted_at' => now(),
                ]);

                $file = $request->file('document');
                $storedPath = $file->store('registration-documents', 'local');

                if ($storedPath === false) {
                    throw new RuntimeException('The OR/CR document could not be saved.');
                }

                $documentValues = [
                    'document_type' => 'or_cr',
                    'file_path' => $storedPath,
                    'file_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                    'uploaded_by_user_id' => $request->user()->getKey(),
                ];
                $documentId = app(SqlCrudService::class)->createDocument([
                    ...$documentValues,
                    'documentable_type' => $registration->getMorphClass(),
                    'documentable_id' => $registration->getKey(),
                ]);

                if (! $documentId) {
                    $registration->documents()->create($documentValues);
                }
            });
        } catch (Throwable $exception) {
            if ($storedPath) {
                Storage::disk('local')->delete($storedPath);
            }

            throw $exception;
        }

        return redirect()->route('vehicle-owner.dashboard')
            ->with('message', 'Your vehicle renewal was submitted for administrator review.');
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'plate_number' => ['required', 'string', 'max:20', 'unique:vehicles,plate_number'],
            'vehicle_type' => ['required', 'in:Motorcycle,Car,SUV,Van,Pickup,Other'],
            'vehicle_type_other' => ['nullable', 'required_if:vehicle_type,Other', 'string', 'max:50'],
            'vehicle_make' => ['required', 'string', 'max:50'],
            'vehicle_model' => ['required', 'string', 'max:50'],
            'vehicle_color' => ['required', 'string', 'max:50'],
            'or_expiry_date' => ['required', 'date', 'after:today'],
            'documents.or_cr' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $storedPaths = [];

        try {
            DB::transaction(function () use ($data, $request, $user, &$storedPaths): void {
                $vehicleValues = [
                    'plate_number' => strtoupper($data['plate_number']),
                'vehicle_type' => $data['vehicle_type'] === 'Other'
                    ? $data['vehicle_type_other']
                    : $data['vehicle_type'],
                    'make' => $data['vehicle_make'],
                    'model' => $data['vehicle_model'],
                    'color' => $data['vehicle_color'],
                'or_expiry_date' => $data['or_expiry_date'],
                    'driver_user_id' => $user->id,
                    'registration_status' => RegistrationStatus::Pending->value,
                    'status' => VehicleStatus::Inactive->value,
                    'driver_authorization_status' => 'pending',
                    'driver_authorization_active' => false,
                ];
                $vehicleId = app(SqlCrudService::class)->createVehicle($vehicleValues);
                $vehicle = $vehicleId ? Vehicle::findOrFail($vehicleId) : Vehicle::create($vehicleValues);
                // usp_CreateVehicle does not accept the expiry date yet.
                if ($vehicleId) {
                    $vehicle->forceFill(['or_expiry_date' => $data['or_expiry_date']])->save();
                }

                $file = $request->file('documents.or_cr');
                $path = $file->store('registration-documents', 'local');

                if ($path === false) {
                    throw new RuntimeException('The OR/CR document could not be saved.');
                }

                $storedPaths[] = $path;
                $documentValues = [
                    'document_type' => 'or_cr',
                    'file_path' => $path,
                    'file_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                    'uploaded_by_user_id' => $user->id,
                ];
                $documentId = app(SqlCrudService::class)->createDocument([
                    ...$documentValues,
                    'documentable_type' => $vehicle->getMorphClass(),
                    'documentable_id' => $vehicle->getKey(),
                ]);
                if (! $documentId) {
                    $vehicle->documents()->create($documentValues);
                }
            });
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($storedPaths);
            throw $exception;
        }

        return redirect()
            ->route('vehicle-owner.dashboard')
            ->with('message', 'Your new vehicle registration was submitted for admin review.');
    }
}
