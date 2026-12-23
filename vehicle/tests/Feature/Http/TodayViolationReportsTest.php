<?php

use App\Enums\ViolationStatus;
use App\Enums\AccountStatus;
use App\Enums\DriverStatus;
use App\Enums\RegistrationStatus;
use App\Enums\VehicleStatus;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\ViolationLog;
use Livewire\Livewire;

it('shows only today violations reported by the logged-in security guard', function () {
    $guard = User::factory()->create();
    $otherGuard = User::factory()->create();

    ViolationLog::create([
        'reported_by_user_id' => $guard->id,
        'violation_details' => '[Unauthorized vehicle] Parked in a restricted area.',
        'status' => ViolationStatus::Reported,
        'recorded_at' => now(),
    ]);

    ViolationLog::create([
        'reported_by_user_id' => $guard->id,
        'violation_details' => '[Other] Reported yesterday.',
        'status' => ViolationStatus::Dismissed,
        'recorded_at' => now()->subDay(),
    ]);

    ViolationLog::create([
        'reported_by_user_id' => $otherGuard->id,
        'violation_details' => '[Traffic or safety violation] Another guard report.',
        'status' => ViolationStatus::Confirmed,
        'recorded_at' => now(),
    ]);

    $this->actingAs($guard);

    Livewire::test('today-violation-reports')
        ->assertSee('Unauthorized vehicle')
        ->assertSee('Reported')
        ->assertDontSee('Reported yesterday.')
        ->assertDontSee('Another guard report.');
});

it('shows a clear empty state when the guard has no reports today', function () {
    $guard = User::factory()->create();

    ViolationLog::create([
        'reported_by_user_id' => $guard->id,
        'violation_details' => '[Other] Reported yesterday.',
        'status' => ViolationStatus::Reported,
        'recorded_at' => now()->subDay(),
    ]);

    $this->actingAs($guard);

    Livewire::test('today-violation-reports')
        ->assertSee('No violations reported today.');
});

it('live searches partial plates and limits initial results', function () {
    $guard = User::factory()->create();

    foreach (range(1, 7) as $number) {
        Vehicle::create([
            'plate_number' => 'ABC-'.$number,
            'vehicle_type' => 'Car',
            'make' => 'Toyota',
            'model' => 'Vios',
            'color' => 'White',
        ]);
    }

    $this->actingAs($guard);

    Livewire::test('security-violation-report')
        ->set('lookup', 'ABC')
        ->assertCount('searchResults', 5)
        ->assertSet('hasMoreResults', true)
        ->call('seeMoreResults')
        ->assertCount('searchResults', 7)
        ->assertSet('hasMoreResults', false);
});

it('preserves the Find button and reports empty plate searches', function () {
    $guard = User::factory()->create();
    $vehicle = Vehicle::create([
        'plate_number' => 'XYZ-1234',
        'vehicle_type' => 'Car',
        'make' => 'Honda',
        'model' => 'Civic',
        'color' => 'Black',
    ]);

    $this->actingAs($guard);

    Livewire::test('security-violation-report')
        ->set('lookup', 'XYZ-1234')
        ->call('findSubject')
        ->assertSet('vehicleId', $vehicle->id)
        ->assertSet('subjectLabel', 'XYZ-1234 — Registered vehicle')
        ->set('lookup', 'NOT-A-REAL-PLATE')
        ->call('findSubject')
        ->assertCount('searchResults', 0)
        ->assertSee('No registered vehicle or temporary pass matches this search.');
});

it('plate search ignores spaces hyphens and casing and limits results', function () {
    foreach (range(1, 7) as $number) {
        Vehicle::create([
            'plate_number' => 'ABC-'.$number,
            'vehicle_type' => 'Car',
            'make' => 'Toyota',
            'model' => 'Vios',
            'color' => 'White',
        ]);
    }
    Vehicle::create([
        'plate_number' => 'XYZ-9999',
        'vehicle_type' => 'Car',
        'make' => 'Honda',
        'model' => 'Civic',
        'color' => 'Black',
    ]);

    Livewire::test('plate-search')
        ->set('plateLookup', ' a-b c ')
        ->assertCount('plateResults', 5)
        ->assertSet('plateHasMore', true)
        ->call('seeMorePlateResults')
        ->assertCount('plateResults', 7)
        ->set('plateLookup', 'NOT-MATCH')
        ->assertCount('plateResults', 0)
        ->assertSee('No vehicles match this plate number.');
});

it('QR token Find still loads the registered vehicle through GateScanner', function () {
    $guard = User::factory()->create();
    $driver = User::factory()->create();
    $vehicle = Vehicle::create([
        'plate_number' => 'QR-1234',
        'vehicle_type' => 'Car',
        'make' => 'Toyota',
        'model' => 'Vios',
        'color' => 'Silver',
        'qr_code_reference' => 'TEST-QR-TOKEN',
        'status' => \App\Enums\VehicleStatus::Active,
        'registration_status' => \App\Enums\RegistrationStatus::Approved,
        'driver_user_id' => $driver->id,
        'driver_authorization_status' => 'active',
        'driver_authorization_active' => true,
    ]);

    $this->actingAs($guard);

    Livewire::test('gate-scanner')
        ->set('qrToken', 'TEST-QR-TOKEN')
        ->call('scanVehicle')
        ->assertSet('vehicleID', $vehicle->id)
        ->assertSet('vehiclePlate', 'QR-1234');
});

it('decoded QR token is submitted through the existing GateScanner lookup', function () {
    $guard = User::factory()->create();
    $driver = User::factory()->create(['driver_status' => \App\Enums\DriverStatus::Active]);
    $vehicle = Vehicle::create([
        'plate_number' => 'SCAN-1234',
        'vehicle_type' => 'Car',
        'make' => 'Toyota',
        'model' => 'Vios',
        'color' => 'Silver',
        'qr_code_reference' => 'DECODED-QR-TOKEN',
        'status' => \App\Enums\VehicleStatus::Active,
        'registration_status' => \App\Enums\RegistrationStatus::Approved,
        'driver_user_id' => $driver->id,
        'driver_authorization_status' => 'active',
        'driver_authorization_active' => true,
    ]);

    $this->actingAs($guard);

    Livewire::test('gate-scanner')
        ->call('scanVehicle', 'DECODED-QR-TOKEN')
        ->assertSet('vehicleID', $vehicle->id)
        ->assertSet('vehiclePlate', 'SCAN-1234')
        ->assertSet('statusColor', 'green')
        ->assertSee('VERIFIED: Vehicle and driver are active.');
});

it('GateScanner denies inactive vehicle or suspended driver lookup', function () {
    $guard = User::factory()->create();
    $suspendedDriver = User::factory()->create(['driver_status' => \App\Enums\DriverStatus::Suspended]);
    $vehicle = Vehicle::create([
        'plate_number' => 'DENY-1234',
        'vehicle_type' => 'Car',
        'make' => 'Honda',
        'model' => 'Civic',
        'color' => 'Black',
        'qr_code_reference' => 'DENIED-QR-TOKEN',
        'status' => \App\Enums\VehicleStatus::Active,
        'registration_status' => \App\Enums\RegistrationStatus::Approved,
        'driver_user_id' => $suspendedDriver->id,
        'driver_authorization_status' => 'active',
        'driver_authorization_active' => true,
    ]);

    $this->actingAs($guard);

    Livewire::test('gate-scanner')
        ->call('scanVehicle', 'DENIED-QR-TOKEN')
        ->assertSet('vehicleID', $vehicle->id)
        ->assertSet('statusColor', 'red')
        ->assertSee('DENIED: Driver is not active.');
});

it('Record Entry succeeds for an active vehicle with future OR expiry', function () {
    $guard = User::factory()->create();
    $driver = User::factory()->create([
        'account_status' => AccountStatus::Active,
        'driver_status' => DriverStatus::Active,
    ]);
    $vehicle = Vehicle::create([
        'plate_number' => 'VALID-ENTRY',
        'vehicle_type' => 'Car',
        'make' => 'Toyota',
        'model' => 'Vios',
        'color' => 'Silver',
        'qr_code_reference' => 'VALID-ENTRY-QR',
        'status' => VehicleStatus::Active,
        'registration_status' => RegistrationStatus::Approved,
        'driver_user_id' => $driver->id,
        'driver_authorization_status' => 'active',
        'driver_authorization_active' => true,
        'or_expiry_date' => now()->setTimezone('Asia/Manila')->addYear()->toDateString(),
    ]);

    $this->actingAs($guard);

    Livewire::test('gate-scanner')
        ->call('scanVehicle', $vehicle->qr_code_reference)
        ->assertSet('statusColor', 'green')
        ->set('eventType', 'entry')
        ->call('processScan')
        ->assertSee('AUTHORIZED: Access logged successfully.');
});

it('Record Entry denies an active vehicle with expired OR and shows clear reason', function () {
    $guard = User::factory()->create();
    $driver = User::factory()->create([
        'account_status' => AccountStatus::Active,
        'driver_status' => DriverStatus::Active,
    ]);
    $vehicle = Vehicle::create([
        'plate_number' => 'EXPIRED-ENTRY',
        'vehicle_type' => 'Car',
        'make' => 'Honda',
        'model' => 'Civic',
        'color' => 'Black',
        'qr_code_reference' => 'EXPIRED-ENTRY-QR',
        'status' => VehicleStatus::Active,
        'registration_status' => RegistrationStatus::Approved,
        'driver_user_id' => $driver->id,
        'driver_authorization_status' => 'active',
        'driver_authorization_active' => true,
        'or_expiry_date' => now()->setTimezone('Asia/Manila')->subDay()->toDateString(),
    ]);

    $this->actingAs($guard);

    Livewire::test('gate-scanner')
        ->call('scanVehicle', $vehicle->qr_code_reference)
        ->assertSet('statusColor', 'red')
        ->assertSee('DENIED: Vehicle OR has expired.')
        ->set('eventType', 'entry')
        ->call('processScan')
        ->assertSee('DENIED: Vehicle OR has expired.');
});

it('Record Entry leaves null OR expiry allowed by existing business rules', function () {
    $guard = User::factory()->create();
    $driver = User::factory()->create([
        'account_status' => AccountStatus::Active,
        'driver_status' => DriverStatus::Active,
    ]);
    $vehicle = Vehicle::create([
        'plate_number' => 'NULL-ENTRY',
        'vehicle_type' => 'Car',
        'make' => 'Toyota',
        'model' => 'Corolla',
        'color' => 'White',
        'qr_code_reference' => 'NULL-ENTRY-QR',
        'status' => VehicleStatus::Active,
        'registration_status' => RegistrationStatus::Approved,
        'driver_user_id' => $driver->id,
        'driver_authorization_status' => 'active',
        'driver_authorization_active' => true,
        'or_expiry_date' => null,
    ]);

    $this->actingAs($guard);

    Livewire::test('gate-scanner')
        ->call('scanVehicle', $vehicle->qr_code_reference)
        ->assertSet('statusColor', 'green')
        ->set('eventType', 'entry')
        ->call('processScan')
        ->assertSee('AUTHORIZED: Access logged successfully.');
});
