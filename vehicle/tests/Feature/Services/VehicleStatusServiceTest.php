<?php

use App\Enums\VehicleStatus;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\VehicleStatusService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeVehicleForStatusTest(VehicleStatus $status = VehicleStatus::Inactive): Vehicle
{
    return Vehicle::create([
        'plate_number' => fake()->unique()->bothify('???-####'),
        'vehicle_type' => 'Sedan',
        'make' => 'Toyota',
        'model' => 'Vios',
        'color' => 'Silver',
        'status' => $status,
    ]);
}

it('activates an inactive vehicle and records the status change', function () {
    $vehicle = makeVehicleForStatusTest();
    $admin = User::factory()->create();

    $updatedVehicle = app(VehicleStatusService::class)->activate(
        $vehicle,
        $admin,
        'Registration approved',
    );

    expect($updatedVehicle->status)->toBe(VehicleStatus::Active);
    $this->assertDatabaseHas('vehicle_status_histories', [
        'vehicle_id' => $vehicle->id,
        'previous_status' => VehicleStatus::Inactive->value,
        'new_status' => VehicleStatus::Active->value,
        'reason' => 'Registration approved',
        'changed_by_user_id' => $admin->id,
    ]);
});

it('deactivates an active vehicle and records the status change', function () {
    $vehicle = makeVehicleForStatusTest(VehicleStatus::Active);

    $updatedVehicle = app(VehicleStatusService::class)->deactivate(
        $vehicle,
        reason: 'Administrative deactivation',
    );

    expect($updatedVehicle->status)->toBe(VehicleStatus::Inactive);
    $this->assertDatabaseHas('vehicle_status_histories', [
        'vehicle_id' => $vehicle->id,
        'previous_status' => VehicleStatus::Active->value,
        'new_status' => VehicleStatus::Inactive->value,
        'reason' => 'Administrative deactivation',
    ]);
});

it('rejects changing a vehicle to its current status', function () {
    $vehicle = makeVehicleForStatusTest();

    expect(fn () => app(VehicleStatusService::class)->deactivate($vehicle))
        ->toThrow(InvalidArgumentException::class);

    expect($vehicle->statusHistories()->count())->toBe(0);
});
