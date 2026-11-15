<?php

use App\Enums\VehicleFSMStatus;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\VehicleFSMService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeVehicleForFsmTest(VehicleFSMStatus $status = VehicleFSMStatus::Inactive): Vehicle
{
    return Vehicle::create([
        'plate_number' => fake()->unique()->bothify('???-####'),
        'vehicle_type' => 'Sedan',
        'make' => 'Toyota',
        'model' => 'Vios',
        'color' => 'Silver',
        'fsm_status' => $status,
    ]);
}

it('activates an inactive vehicle and records the transition', function () {
    $vehicle = makeVehicleForFsmTest();
    $admin = User::factory()->create();

    $updatedVehicle = app(VehicleFSMService::class)->activate(
        $vehicle,
        $admin,
        'Registration approved',
    );

    expect($updatedVehicle->fsm_status)->toBe(VehicleFSMStatus::Active);
    $this->assertDatabaseHas('vehicle_status_histories', [
        'vehicle_id' => $vehicle->id,
        'previous_status' => VehicleFSMStatus::Inactive->value,
        'new_status' => VehicleFSMStatus::Active->value,
        'reason' => 'Registration approved',
        'changed_by_user_id' => $admin->id,
    ]);
});

it('deactivates an active vehicle and records the transition', function () {
    $vehicle = makeVehicleForFsmTest(VehicleFSMStatus::Active);

    $updatedVehicle = app(VehicleFSMService::class)->deactivate(
        $vehicle,
        reason: 'Administrative deactivation',
    );

    expect($updatedVehicle->fsm_status)->toBe(VehicleFSMStatus::Inactive);
    $this->assertDatabaseHas('vehicle_status_histories', [
        'vehicle_id' => $vehicle->id,
        'previous_status' => VehicleFSMStatus::Active->value,
        'new_status' => VehicleFSMStatus::Inactive->value,
        'reason' => 'Administrative deactivation',
    ]);
});

it('rejects a transition to the vehicle current status', function () {
    $vehicle = makeVehicleForFsmTest();

    expect(fn () => app(VehicleFSMService::class)->deactivate($vehicle))
        ->toThrow(InvalidArgumentException::class);

    expect($vehicle->statusHistories()->count())->toBe(0);
});
