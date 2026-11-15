<?php

use App\Enums\AccessEventType;
use App\Enums\DriverFSMStatus;
use App\Enums\RegistrationStatus;
use App\Enums\VehicleFSMStatus;
use App\Enums\VerificationOutcome;
use App\Models\AccessLog;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\GateVerificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeGateVehicle(VehicleFSMStatus $status = VehicleFSMStatus::Active): Vehicle
{
    return Vehicle::create([
        'plate_number' => fake()->unique()->bothify('???-####'),
        'vehicle_type' => 'Sedan',
        'make' => 'Toyota',
        'model' => 'Vios',
        'color' => 'Silver',
        'qr_code_reference' => fake()->unique()->sha256(),
        'fsm_status' => $status,
        'registration_status' => RegistrationStatus::Approved,
    ]);
}

function authorizeDriver(Vehicle $vehicle, User $driver): void
{
    $vehicle->vehicleDrivers()->create([
        'user_id' => $driver->id,
        'driver_role' => 'Authorized Driver',
        'association_status' => 'active',
        'is_active' => true,
    ]);
}

it('allows an active authorized driver and logs the entry', function () {
    $vehicle = makeGateVehicle();
    $driver = User::factory()->create([
        'driver_fsm_status' => DriverFSMStatus::Active,
    ]);
    $guard = User::factory()->create();
    authorizeDriver($vehicle, $driver);

    $log = app(GateVerificationService::class)->verify(
        $vehicle->qr_code_reference,
        $driver,
        $guard,
        'Main Gate',
        AccessEventType::Entry,
    );

    expect($log->verification_outcome)->toBe(VerificationOutcome::Allowed);
    $this->assertDatabaseHas('access_logs', [
        'vehicle_id' => $vehicle->id,
        'driver_user_id' => $driver->id,
        'verification_outcome' => VerificationOutcome::Allowed->value,
        'event_type' => AccessEventType::Entry->value,
    ]);
});

it('denies a suspended driver without changing vehicle status', function () {
    $vehicle = makeGateVehicle();
    $driver = User::factory()->create([
        'driver_fsm_status' => DriverFSMStatus::Suspended,
    ]);
    $guard = User::factory()->create();
    authorizeDriver($vehicle, $driver);

    $log = app(GateVerificationService::class)->verify(
        $vehicle->qr_code_reference,
        $driver,
        $guard,
        'Main Gate',
        AccessEventType::Entry,
    );

    expect($log->verification_outcome)->toBe(VerificationOutcome::Denied)
        ->and($log->denial_reason)->toBe('Driver is not active.');
    expect($vehicle->refresh()->fsm_status)->toBe(VehicleFSMStatus::Active);
});

it('denies an unauthorized driver', function () {
    $vehicle = makeGateVehicle();
    $driver = User::factory()->create();
    $guard = User::factory()->create();

    $log = app(GateVerificationService::class)->verify(
        $vehicle->qr_code_reference,
        $driver,
        $guard,
        'Main Gate',
        AccessEventType::Exit,
    );

    expect($log->verification_outcome)->toBe(VerificationOutcome::Denied)
        ->and($log->denial_reason)->toBe('Driver is not authorized for this vehicle.');
});

it('denies every driver when the vehicle is inactive', function () {
    $vehicle = makeGateVehicle(VehicleFSMStatus::Inactive);
    $driver = User::factory()->create();
    $guard = User::factory()->create();
    authorizeDriver($vehicle, $driver);

    $log = app(GateVerificationService::class)->verify(
        $vehicle->qr_code_reference,
        $driver,
        $guard,
        'Main Gate',
        AccessEventType::Entry,
    );

    expect($log->verification_outcome)->toBe(VerificationOutcome::Denied)
        ->and($log->denial_reason)->toBe('Vehicle is inactive.');
    expect(AccessLog::query()->count())->toBe(1);
});
