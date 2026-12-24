<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Enums\AccountStatus;
use App\Enums\DriverStatus;
use App\Enums\RegistrationStatus;
use App\Enums\UserRole;
use App\Enums\VehicleStatus;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\SqlCrudService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use RuntimeException;
use Throwable;

class RegisteredUserController extends Controller
{
public function store(Request $request): RedirectResponse
{
    $data = $request->validate([
        'first_name' => ['required', 'string', 'max:100'],
        'last_name' => ['required', 'string', 'max:100'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'affiliation' => ['required', Rule::in(['student', 'faculty', 'staff'])],
            'student_number' => [
                'nullable',
                'required_if:affiliation,student',
                'string',
                'max:50',
                'unique:users,id_number',
            ],
            'faculty_staff_id' => [
                'nullable',
                'required_if:affiliation,faculty,staff',
            'string',
            'max:50',
            'unique:users,id_number',
        ],
        'password' => ['required', 'string', 'min:8', 'confirmed'],

        'plate_number' => ['required', 'string', 'max:20', 'unique:vehicles,plate_number'],
        'vehicle_type' => [
            'required',
            Rule::in(['Motorcycle', 'Car', 'SUV', 'Van', 'Pickup', 'Other']),
        ],
            'vehicle_type_other' => ['nullable', 'required_if:vehicle_type,Other', 'string', 'max:50'],
        'vehicle_make' => ['required', 'string', 'max:50'],
        'vehicle_model' => ['required', 'string', 'max:50'],
        'vehicle_color' => ['required', 'string', 'max:50'],

            'or_expiry_date' => ['required', 'date', 'after:today'],
            'documents.or_cr' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        'documents.university_id' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        'documents.student_id' => [
            'nullable',
            'required_if:affiliation,student',
            'file',
            'mimes:pdf,jpg,jpeg,png',
            'max:5120',
        ],
        'documents.photo' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
    ]);

    $storedPaths = [];

    try {
        DB::transaction(function () use ($data, $request, &$storedPaths) {
            $userValues = [
                'name' => trim($data['first_name'].' '.$data['last_name']),
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => UserRole::RegisteredUser->value,
                'affiliation' => $data['affiliation'] instanceof \App\Enums\Affiliation
                    ? $data['affiliation']->value
                    : $data['affiliation'],
                'id_number' => trim($data['student_number'] ?? $data['faculty_staff_id'] ?? ''),
                'account_status' => AccountStatus::Pending->value,
                'driver_status' => DriverStatus::Inactive->value,
            ];
            $userId = app(SqlCrudService::class)->createUser($userValues);
            $user = $userId ? User::findOrFail($userId) : User::create($userValues);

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
                // usp_CreateVehicle predates owner-submitted OR/CR expiry dates.
                // Persist the validated date after the stored-procedure path returns.
                if ($vehicleId) {
                    $vehicle->forceFill(['or_expiry_date' => $data['or_expiry_date']])->save();
                }

            $uploads = [
                ['key' => 'or_cr', 'owner' => $vehicle, 'type' => 'or_cr'],
                ['key' => 'university_id', 'owner' => $user, 'type' => 'university_id'],
                ['key' => 'photo', 'owner' => $user, 'type' => 'driver_photo'],
            ];

            if ($data['affiliation'] === 'student') {
                $uploads[] = [
                    'key' => 'student_id',
                    'owner' => $user,
                    'type' => 'student_id',
                ];
            }

            foreach ($uploads as $upload) {
                $file = $request->file('documents.'.$upload['key']);
                $path = $file->store('registration-documents', 'local');

                if ($path === false) {
                    throw new RuntimeException('A document could not be saved.');
                }

                $storedPaths[] = $path;

                $documentValues = [
                    'document_type' => $upload['type'],
                    'file_path' => $path,
                    'file_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                    'uploaded_by_user_id' => $user->id,
                ];
                $documentId = app(SqlCrudService::class)->createDocument([
                    ...$documentValues,
                    'documentable_type' => $upload['owner']->getMorphClass(),
                    'documentable_id' => $upload['owner']->getKey(),
                ]);
                if (! $documentId) {
                    $upload['owner']->documents()->create($documentValues);
                }
            }
        });
    } catch (Throwable $exception) {
        Storage::disk('local')->delete($storedPaths);

        throw $exception;
    }

    return redirect()
        ->route('signup')
        ->with('status', 'Your application was submitted for admin review.');
}
}
