<?php

use App\Enums\AccountStatus;
use App\Enums\Affiliation;
use App\Enums\RegistrationStatus;
use App\Enums\UserRole;
use App\Enums\VehicleStatus;
use App\Models\AcademicCutoff;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\EligibilityStatusService;
use App\Enums\RenewalReason;
use App\Enums\RenewalStatus;
use App\Models\VehicleRenewalApplication;

it('deactivates a student account and associated vehicles at todays cutoff', function () {
    $owner = User::factory()->create([
        'role' => UserRole::RegisteredUser,
        'affiliation' => Affiliation::Student,
        'account_status' => AccountStatus::Active,
    ]);
    $vehicle = Vehicle::create([
        'plate_number' => 'CUT-1001',
        'vehicle_type' => 'Car',
        'make' => 'Toyota',
        'model' => 'Vios',
        'color' => 'White',
        'driver_user_id' => $owner->id,
        'registration_status' => RegistrationStatus::Approved,
        'status' => VehicleStatus::Active,
    ]);
    AcademicCutoff::create([
        'semester_cutoff' => now()->toDateString(),
        'school_year_cutoff' => now()->addYear()->toDateString(),
        'set_by_user_id' => $owner->id,
    ]);

    app(EligibilityStatusService::class)->sync();

    expect($owner->fresh()->account_status)->toBe(AccountStatus::Inactive)
        ->and($vehicle->fresh()->status)->toBe(VehicleStatus::Inactive);
});

it('keeps a student active before a future cutoff', function () {
    $owner = User::factory()->create([
        'role' => UserRole::RegisteredUser,
        'affiliation' => Affiliation::Student,
        'account_status' => AccountStatus::Active,
    ]);
    $vehicle = Vehicle::create([
        'plate_number' => 'CUT-1002',
        'vehicle_type' => 'Car',
        'make' => 'Honda',
        'model' => 'Civic',
        'color' => 'Black',
        'driver_user_id' => $owner->id,
        'registration_status' => RegistrationStatus::Approved,
        'status' => VehicleStatus::Active,
    ]);
    AcademicCutoff::create([
        'semester_cutoff' => now()->setTimezone('Asia/Manila')->addDay()->toDateString(),
        'school_year_cutoff' => now()->addYear()->toDateString(),
        'set_by_user_id' => $owner->id,
    ]);

    app(EligibilityStatusService::class)->sync();

    expect($owner->fresh()->account_status)->toBe(AccountStatus::Active)
        ->and($vehicle->fresh()->status)->toBe(VehicleStatus::Active);
});

it('deactivates only the vehicle with an expired OR', function () {
    $owner = User::factory()->create([
        'role' => UserRole::RegisteredUser,
        'affiliation' => Affiliation::Staff,
        'account_status' => AccountStatus::Active,
    ]);
    $expired = Vehicle::create([
        'plate_number' => 'OR-1001',
        'vehicle_type' => 'Car',
        'make' => 'Toyota',
        'model' => 'Vios',
        'color' => 'White',
        'driver_user_id' => $owner->id,
        'registration_status' => RegistrationStatus::Approved,
        'status' => VehicleStatus::Active,
        'or_expiry_date' => now()->toDateString(),
    ]);
    $valid = Vehicle::create([
        'plate_number' => 'OR-1002',
        'vehicle_type' => 'SUV',
        'make' => 'Honda',
        'model' => 'CR-V',
        'color' => 'Black',
        'driver_user_id' => $owner->id,
        'registration_status' => RegistrationStatus::Approved,
        'status' => VehicleStatus::Active,
        'or_expiry_date' => now()->addMonth()->toDateString(),
    ]);

    app(EligibilityStatusService::class)->sync();

    expect($expired->fresh()->status)->toBe(VehicleStatus::Inactive)
        ->and($valid->fresh()->status)->toBe(VehicleStatus::Active)
        ->and($owner->fresh()->account_status)->toBe(AccountStatus::Active);
});

it('hides the academic renewal banner after an approved academic renewal', function () {
    $owner = User::factory()->create([
        'role' => UserRole::RegisteredUser,
        'affiliation' => Affiliation::Student,
        'account_status' => AccountStatus::Active,
    ]);
    $vehicle = Vehicle::create([
        'plate_number' => 'CUT-2001',
        'vehicle_type' => 'Car',
        'make' => 'Toyota',
        'model' => 'Vios',
        'color' => 'White',
        'driver_user_id' => $owner->id,
        'registration_status' => RegistrationStatus::Approved,
        'status' => VehicleStatus::Active,
    ]);
    AcademicCutoff::create([
        'semester_cutoff' => now()->subDay()->toDateString(),
        'school_year_cutoff' => now()->addYear()->toDateString(),
        'set_by_user_id' => $owner->id,
    ]);
    VehicleRenewalApplication::create([
        'user_id' => $owner->id,
        'vehicle_id' => $vehicle->id,
        'renewal_reason' => RenewalReason::AcademicCutoff,
        'status' => RenewalStatus::Approved,
    ]);

    expect(app(EligibilityStatusService::class)->academicReason($owner))->toBeNull();
});

it('keeps academic banner while renewal is pending', function () {
    $owner = User::factory()->create([
        'role' => UserRole::RegisteredUser,
        'affiliation' => Affiliation::Student,
        'account_status' => AccountStatus::Inactive,
    ]);
    $vehicle = Vehicle::create([
        'plate_number' => 'CUT-2002',
        'vehicle_type' => 'Car',
        'make' => 'Honda',
        'model' => 'Civic',
        'color' => 'Black',
        'driver_user_id' => $owner->id,
        'registration_status' => RegistrationStatus::Approved,
        'status' => VehicleStatus::Inactive,
    ]);
    AcademicCutoff::create([
        'semester_cutoff' => now()->subDay()->toDateString(),
        'school_year_cutoff' => now()->addYear()->toDateString(),
        'set_by_user_id' => $owner->id,
    ]);
    VehicleRenewalApplication::create([
        'user_id' => $owner->id,
        'vehicle_id' => $vehicle->id,
        'renewal_reason' => RenewalReason::AcademicCutoff,
        'status' => RenewalStatus::Pending,
    ]);

    expect(app(EligibilityStatusService::class)->academicReason($owner))->not->toBeNull();
});
