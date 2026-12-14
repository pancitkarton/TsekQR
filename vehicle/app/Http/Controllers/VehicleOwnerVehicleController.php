<?php

namespace App\Http\Controllers;

use App\Enums\RegistrationStatus;
use App\Enums\VehicleStatus;
use App\Models\Vehicle;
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
        $isStudent = $user->affiliation?->value === 'student' || $user->affiliation === 'student';

        $data = $request->validate([
            'plate_number' => ['required', 'string', 'max:20', 'unique:vehicles,plate_number'],
            'vehicle_type' => ['required', 'in:Motorcycle,Car,SUV,Van,Pickup,Other'],
            'vehicle_make' => ['required', 'string', 'max:50'],
            'vehicle_model' => ['required', 'string', 'max:50'],
            'vehicle_color' => ['required', 'string', 'max:50'],
            'documents.or_cr' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'documents.university_id' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'documents.student_id' => [$isStudent ? 'required' : 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'documents.photo' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ]);

        $storedPaths = [];

        try {
            DB::transaction(function () use ($data, $request, $user, $isStudent, &$storedPaths): void {
                $vehicle = Vehicle::create([
                    'plate_number' => strtoupper($data['plate_number']),
                    'vehicle_type' => $data['vehicle_type'],
                    'make' => $data['vehicle_make'],
                    'model' => $data['vehicle_model'],
                    'color' => $data['vehicle_color'],
                    'driver_user_id' => $user->id,
                    'registration_status' => RegistrationStatus::Pending,
                    'status' => VehicleStatus::Inactive,
                    'driver_authorization_status' => 'pending',
                    'driver_authorization_active' => false,
                ]);

                $uploads = [
                    ['key' => 'or_cr', 'owner' => $vehicle, 'type' => 'or_cr'],
                    ['key' => 'university_id', 'owner' => $user, 'type' => 'university_id'],
                    ['key' => 'photo', 'owner' => $user, 'type' => 'driver_photo'],
                ];

                if ($isStudent) {
                    $uploads[] = ['key' => 'student_id', 'owner' => $user, 'type' => 'student_id'];
                }

                foreach ($uploads as $upload) {
                    $file = $request->file('documents.'.$upload['key']);
                    $path = $file->store('registration-documents', 'local');

                    if ($path === false) {
                        throw new RuntimeException('A document could not be saved.');
                    }

                    $storedPaths[] = $path;
                    $upload['owner']->documents()->create([
                        'document_type' => $upload['type'],
                        'file_path' => $path,
                        'file_name' => $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType(),
                        'file_size' => $file->getSize(),
                        'uploaded_by_user_id' => $user->id,
                    ]);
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
