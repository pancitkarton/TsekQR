<?php

use App\Enums\AccessEventType;
use App\Enums\DriverStatus;
use App\Enums\RegistrationStatus;
use App\Enums\VehicleStatus;
use App\Enums\VerificationOutcome;
use App\Models\AccessLog;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleRegistration;
use App\Services\GateVerificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeGateVehicle(
    VehicleStatus $status = VehicleStatus::Active,
    ?User $driver = null,
    bool $authorizationActive = true,
): Vehicle {
    $driver ??= User::factory()->create(['driver_status' => DriverStatus::Active]);

    return Vehicle::create([
        'plate_number' => fake()->unique()->bothify('???-####'),
        'vehicle_type' => 'Sedan',
        'make' => 'Toyota',
        'model' => 'Vios',
        'color' => 'Silver',
        'qr_code_reference' => fake()->unique()->sha256(),
        'status' => $status,
        'registration_status' => RegistrationStatus::Approved,
        'driver_user_id' => $driver->id,
        'driver_authorization_status' => $authorizationActive ? 'active' : 'pending',
        'driver_authorization_active' => $authorizationActive,
    ]);
}

it('allows the active registered driver and logs the entry', function () {
    $driver = User::factory()->create(['driver_status' => DriverStatus::Active]);
    $vehicle = makeGateVehicle(driver: $driver);
    $guard = User::factory()->create();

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

it('denies a suspended registered driver without changing vehicle status', function () {
    $driver = User::factory()->create(['driver_status' => DriverStatus::Suspended]);
    $vehicle = makeGateVehicle(driver: $driver);
    $guard = User::factory()->create();

    $log = app(GateVerificationService::class)->verify(
        $vehicle->qr_code_reference,
        $driver,
        $guard,
        'Main Gate',
        AccessEventType::Entry,
    );

    expect($log->verification_outcome)->toBe(VerificationOutcome::Denied)
        ->and($log->denial_reason)->toBe('Driver is not active.');
    expect($vehicle->refresh()->status)->toBe(VehicleStatus::Active);
});

it('denies a driver who is not registered to the vehicle', function () {
    $vehicleDriver = User::factory()->create(['driver_status' => DriverStatus::Active]);
    $vehicle = makeGateVehicle(driver: $vehicleDriver);
    $otherDriver = User::factory()->create(['driver_status' => DriverStatus::Active]);
    $guard = User::factory()->create();

    $log = app(GateVerificationService::class)->verify(
        $vehicle->qr_code_reference,
        $otherDriver,
        $guard,
        'Main Gate',
        AccessEventType::Exit,
    );

    expect($log->verification_outcome)->toBe(VerificationOutcome::Denied)
        ->and($log->denial_reason)->toBe('Driver is not authorized for this vehicle.');
});

it('denies a registered driver when their vehicle authorization is pending', function () {
    $driver = User::factory()->create(['driver_status' => DriverStatus::Active]);
    $vehicle = makeGateVehicle(driver: $driver, authorizationActive: false);
    $guard = User::factory()->create();

    $log = app(GateVerificationService::class)->verify(
        $vehicle->qr_code_reference,
        $driver,
        $guard,
        'Main Gate',
        AccessEventType::Entry,
    );

    expect($log->verification_outcome)->toBe(VerificationOutcome::Denied)
        ->and($log->denial_reason)->toBe('Driver is not authorized for this vehicle.');
});

it('denies access when the vehicle is inactive', function () {
    $driver = User::factory()->create(['driver_status' => DriverStatus::Active]);
    $vehicle = makeGateVehicle(VehicleStatus::Inactive, $driver);
    $guard = User::factory()->create();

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

it('denies a vehicle whose approved registration OR/CR has expired', function () {
    $driver = User::factory()->create(['driver_status' => DriverStatus::Active]);
    $vehicle = makeGateVehicle(driver: $driver);
    VehicleRegistration::factory()->create([
        'vehicle_id' => $vehicle->id,
        'status' => RegistrationStatus::Approved,
        'or_expiry_date' => now()->subDay()->toDateString(),
        'valid_until' => now()->addMonth()->toDateString(),
        'reviewed_at' => now()->subMonths(2),
    ]);

    $log = app(GateVerificationService::class)->verify(
        $vehicle->qr_code_reference,
        $driver,
        User::factory()->create(),
        'Main Gate',
        AccessEventType::Entry,
    );

    expect($log->verification_outcome)->toBe(VerificationOutcome::Denied)
        ->and($log->denial_reason)->toBe('OR/CR has expired.');
});

it('denies a vehicle whose approved campus term has expired', function () {
    $driver = User::factory()->create(['driver_status' => DriverStatus::Active]);
    $vehicle = makeGateVehicle(driver: $driver);
    VehicleRegistration::factory()->create([
        'vehicle_id' => $vehicle->id,
        'status' => RegistrationStatus::Approved,
        'or_expiry_date' => now()->addMonths(3)->toDateString(),
        'valid_until' => now()->subDay()->toDateString(),
        'reviewed_at' => now()->subMonths(2),
    ]);

    $log = app(GateVerificationService::class)->verify(
        $vehicle->qr_code_reference,
        $driver,
        User::factory()->create(),
        'Main Gate',
        AccessEventType::Entry,
    );

    expect($log->verification_outcome)->toBe(VerificationOutcome::Denied)
        ->and($log->denial_reason)->toBe('Campus registration has expired.');
});

it('uses the vehicle registration validity instead of a later global cutoff', function () {
    $driver = User::factory()->create(['driver_status' => DriverStatus::Active]);
    $vehicle = makeGateVehicle(driver: $driver);
    VehicleRegistration::factory()->create([
        'vehicle_id' => $vehicle->id,
        'status' => RegistrationStatus::Approved,
        'or_expiry_date' => now()->addMonths(3)->toDateString(),
        'valid_until' => now()->subDay()->toDateString(),
        'reviewed_at' => now()->subMonths(2),
    ]);

    \App\Models\AcademicCutoff::query()->create([
        'semester_cutoff' => now()->addYear()->toDateString(),
        'school_year_cutoff' => now()->addYear()->toDateString(),
        'set_by_user_id' => User::factory()->create()->id,
    ]);

    $log = app(GateVerificationService::class)->verify(
        $vehicle->qr_code_reference,
        $driver,
        User::factory()->create(),
        'Main Gate',
        AccessEventType::Entry,
    );

    expect($log->verification_outcome)->toBe(VerificationOutcome::Denied)
        ->and($log->denial_reason)->toBe('Campus registration has expired.');
});
