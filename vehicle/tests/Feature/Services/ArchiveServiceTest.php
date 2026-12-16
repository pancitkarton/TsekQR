<?php

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Enums\VehicleStatus;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\ArchiveService;
use Illuminate\Validation\ValidationException;

it('archives and restores a vehicle without changing its status', function () {
    $admin = User::factory()->create([
        'role' => UserRole::Administrator,
        'account_status' => AccountStatus::Active,
    ]);
    $driver = User::factory()->create([
        'role' => UserRole::RegisteredUser,
        'account_status' => AccountStatus::Active,
    ]);
    $vehicle = Vehicle::factory()->create([
        'driver_user_id' => $driver->id,
        'status' => VehicleStatus::Inactive,
    ]);

    $service = app(ArchiveService::class);
    $service->archiveVehicle($vehicle, $admin, 'Duplicate registration record');

    expect($vehicle->fresh()->trashed())->toBeTrue();
    expect($vehicle->fresh()->status)->toBe(VehicleStatus::Inactive);
    expect($vehicle->fresh()->archive_reason)->toBe('Duplicate registration record');

    $service->restoreVehicle($vehicle->fresh(), $admin, 'Reviewed by administrator');

    expect($vehicle->fresh()->trashed())->toBeFalse();
    expect($vehicle->fresh()->status)->toBe(VehicleStatus::Inactive);
});

it('blocks restoring a vehicle whose driver remains archived', function () {
    $admin = User::factory()->create([
        'role' => UserRole::Administrator,
        'account_status' => AccountStatus::Active,
    ]);
    $driver = User::factory()->create([
        'role' => UserRole::RegisteredUser,
        'account_status' => AccountStatus::Active,
    ]);
    $vehicle = Vehicle::factory()->create(['driver_user_id' => $driver->id]);

    $driver->delete();
    $vehicle->delete();

    expect(fn () => app(ArchiveService::class)->restoreVehicle($vehicle, $admin, 'Checked'))
        ->toThrow(ValidationException::class);
});

it('does not allow an administrator to archive themselves or the last administrator', function () {
    $admin = User::factory()->create([
        'role' => UserRole::Administrator,
        'account_status' => AccountStatus::Active,
    ]);
    $service = app(ArchiveService::class);

    expect(fn () => $service->archiveUser($admin, $admin, 'Test'))
        ->toThrow(ValidationException::class);

    $otherAdmin = User::factory()->create([
        'role' => UserRole::Administrator,
        'account_status' => AccountStatus::Active,
    ]);
    $service->archiveUser($otherAdmin, $admin, 'No longer assigned');

    expect(fn () => $service->archiveUser($admin, $admin, 'Test'))
        ->toThrow(ValidationException::class);
});
