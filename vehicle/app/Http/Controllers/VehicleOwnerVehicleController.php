<?php

namespace App\Http\Controllers;

use App\Enums\RegistrationStatus;
use App\Enums\VehicleStatus;
use App\Models\Vehicle;
use App\Services\SqlCrudService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class VehicleOwnerVehicleController extends Controller
{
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
                    'driver_user_id' => $user->id,
                    'registration_status' => RegistrationStatus::Pending->value,
                    'status' => VehicleStatus::Inactive->value,
                    'driver_authorization_status' => 'pending',
                    'driver_authorization_active' => false,
                ];
                $vehicleId = app(SqlCrudService::class)->createVehicle($vehicleValues);
                $vehicle = $vehicleId ? Vehicle::findOrFail($vehicleId) : Vehicle::create($vehicleValues);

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
