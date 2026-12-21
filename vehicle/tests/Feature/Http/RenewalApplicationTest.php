<?php

use App\Enums\Affiliation;
use App\Enums\AccountStatus;
use App\Enums\RegistrationStatus;
use App\Enums\UserRole;
use App\Enums\VehicleStatus;
use App\Models\User;
use App\Models\Vehicle;
use Livewire\Livewire;

it('shows student COR requirement for an academic cutoff renewal', function () {
    $owner = User::factory()->create([
        'role' => UserRole::RegisteredUser,
        'account_status' => AccountStatus::Active,
        'affiliation' => Affiliation::Student,
    ]);
    $vehicle = Vehicle::create([
        'plate_number' => 'REN-1001',
        'vehicle_type' => 'Car',
        'make' => 'Toyota',
        'model' => 'Vios',
        'color' => 'White',
        'driver_user_id' => $owner->id,
        'registration_status' => RegistrationStatus::Approved,
        'status' => VehicleStatus::Active,
    ]);

    $this->actingAs($owner);

    Livewire::test('renewal-application')
        ->set('renewalReason', 'academic_cutoff')
        ->set('vehicleId', $vehicle->id)
        ->assertSee('Valid Certificate of Registration (COR)')
        ->assertSee('REN-1001')
        ->assertSee('Application Status');
});

it('shows Employee ID for faculty academic renewal and OR for OR expiration', function () {
    $owner = User::factory()->create([
        'role' => UserRole::RegisteredUser,
        'account_status' => AccountStatus::Active,
        'affiliation' => Affiliation::Faculty,
    ]);
    $vehicle = Vehicle::create([
        'plate_number' => 'REN-1002',
        'vehicle_type' => 'SUV',
        'make' => 'Honda',
        'model' => 'CR-V',
        'color' => 'Black',
        'driver_user_id' => $owner->id,
        'registration_status' => RegistrationStatus::Approved,
        'status' => VehicleStatus::Active,
    ]);

    $this->actingAs($owner);

    $component = Livewire::test('renewal-application')
        ->set('renewalReason', 'academic_cutoff')
        ->set('vehicleId', $vehicle->id)
        ->assertSee('Valid Employee ID');

    $component
        ->set('renewalReason', 'or_expiration')
        ->assertSee('Updated Official Receipt (OR)');
});

it('requires reason vehicle and document before showing backend status', function () {
    $owner = User::factory()->create([
        'role' => UserRole::RegisteredUser,
        'account_status' => AccountStatus::Active,
    ]);

    $this->actingAs($owner);

    Livewire::test('renewal-application')
        ->call('submitApplication')
        ->assertHasErrors(['renewalReason', 'vehicleId', 'renewalDocument']);
});
