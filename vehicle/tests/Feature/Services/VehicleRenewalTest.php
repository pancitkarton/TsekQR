<?php

use App\Enums\AccountStatus;
use App\Enums\DriverStatus;
use App\Enums\RegistrationStatus;
use App\Enums\UserRole;
use App\Enums\VehicleStatus;
use App\Livewire\AdminDashboard;
use App\Models\AcademicCutoff;
use App\Models\AdminAuditLog;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleRegistration;
use App\Notifications\VehicleRegistrationExpiryReminder;
use App\Services\VehicleStatusService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(RefreshDatabase::class);

function renewalFixture(VehicleStatus $vehicleStatus = VehicleStatus::Active): array
{
    $driver = User::factory()->create([
        'role' => UserRole::RegisteredUser,
        'account_status' => AccountStatus::Active,
        'driver_status' => DriverStatus::Active,
        'affiliation' => 'student',
    ]);
    $vehicle = Vehicle::factory()->create([
        'driver_user_id' => $driver->id,
        'status' => $vehicleStatus,
        'registration_status' => RegistrationStatus::Approved,
        'qr_code_reference' => 'existing-qr-reference-' . fake()->unique()->numerify('####'),
        'driver_authorization_status' => 'active',
        'driver_authorization_active' => true,
    ]);

    return [$driver, $vehicle];
}

it('shows each vehicle expiration date on the owner dashboard overview', function () {
    [$driver, $vehicle] = renewalFixture();
    $registration = VehicleRegistration::factory()->create([
        'vehicle_id' => $vehicle->id,
        'status' => RegistrationStatus::Approved,
        'or_expiry_date' => now()->addYear()->toDateString(),
        'valid_until' => now()->addMonths(4)->toDateString(),
    ]);

    $this->actingAs($driver)
        ->get(route('vehicle-owner.dashboard'))
        ->assertOk()
        ->assertSeeText('Registration expires')
        ->assertSeeText($registration->valid_until->format('M d, Y'));
});

it('approves a renewal, records history, reactivates the vehicle, and preserves its QR reference', function () {
    $admin = User::factory()->create([
        'role' => UserRole::Administrator,
        'account_status' => AccountStatus::Active,
    ]);
    [, $vehicle] = renewalFixture(VehicleStatus::Inactive);
    $registration = VehicleRegistration::factory()->create([
        'vehicle_id' => $vehicle->id,
        'or_number' => 'OR-RENEWED-2048',
        'or_expiry_date' => now()->addYear()->toDateString(),
    ]);
    $document = $registration->documents()->create([
        'document_type' => 'or_cr',
        'file_path' => 'renewals/new-or-cr.pdf',
        'file_name' => 'new-or-cr.pdf',
        'mime_type' => 'application/pdf',
        'file_size' => 100,
        'uploaded_by_user_id' => $vehicle->driver_user_id,
    ]);
    AcademicCutoff::query()->create([
        'semester_cutoff' => now()->addMonths(5)->toDateString(),
        'school_year_cutoff' => now()->addMonths(10)->toDateString(),
        'set_by_user_id' => $admin->id,
    ]);
    $originalQr = $vehicle->qr_code_reference;

    Livewire::actingAs($admin)
        ->test(AdminDashboard::class)
        ->set('reviewingRenewalId', $registration->id)
        ->set('reviewingOrExpiry', now()->addYear()->toDateString())
        ->call('approveRegistration', $vehicle->id)
        ->assertHasNoErrors();

    expect($registration->fresh()->status)->toBe(RegistrationStatus::Approved)
        ->and($registration->fresh()->valid_until->toDateString())->toBe(now()->addMonths(5)->toDateString())
        ->and($vehicle->fresh()->status)->toBe(VehicleStatus::Active)
        ->and($vehicle->fresh()->or_number)->toBe('OR-RENEWED-2048')
        ->and($vehicle->fresh()->qr_code_reference)->toBe($originalQr)
        ->and($document->fresh()->verified_at)->not->toBeNull();
    $this->assertDatabaseHas('vehicle_status_histories', [
        'vehicle_id' => $vehicle->id,
        'new_status' => VehicleStatus::Active->value,
    ]);
    $this->assertDatabaseHas('admin_audit_logs', [
        'admin_user_id' => $admin->id,
        'action' => 'VEHICLE_RENEWAL_APPROVED',
    ]);
});

it('allows an admin to update campus validity from the vehicle editor with an audit reason', function () {
    $admin = User::factory()->create([
        'role' => UserRole::Administrator,
        'account_status' => AccountStatus::Active,
    ]);
    [, $vehicle] = renewalFixture();
    $currentValidity = now()->addMonths(3)->toDateString();
    $newValidity = now()->addYear()->toDateString();
    $vehicle->update(['semester_end_date' => $currentValidity]);
    $registration = VehicleRegistration::factory()->create([
        'vehicle_id' => $vehicle->id,
        'status' => RegistrationStatus::Approved,
        'valid_until' => $currentValidity,
    ]);

    Livewire::actingAs($admin)
        ->test(AdminDashboard::class)
        ->call('openVehicleEditor', $vehicle->id)
        ->set('editingVehicleValidityDate', $newValidity)
        ->set('editingVehicleValidityReason', 'Campus registration period was extended.')
        ->call('saveVehicleEdit')
        ->assertHasNoErrors();

    expect($vehicle->fresh()->semester_end_date->toDateString())->toBe($newValidity)
        ->and($registration->fresh()->valid_until->toDateString())->toBe($newValidity);
    $this->assertDatabaseHas('admin_audit_logs', [
        'admin_user_id' => $admin->id,
        'action' => 'VEHICLE_REGISTRATION_VALIDITY_EXTENDED',
        'transition' => 'Extended through ' . $newValidity . ': Campus registration period was extended.',
    ]);
});

it('submits a renewal with its OR number and private document', function () {
    Storage::fake('local');
    [$driver, $vehicle] = renewalFixture();

    $this->actingAs($driver)
        ->post(route('vehicle-owner.vehicles.renew', $vehicle), [
            'or_number' => 'OR-NEW-100',
            'or_expiry_date' => now()->addYear()->toDateString(),
            'document' => UploadedFile::fake()->create('or-cr.pdf', 100, 'application/pdf'),
        ])
        ->assertRedirect(route('vehicle-owner.dashboard'))
        ->assertSessionHas('message');

    $registration = VehicleRegistration::query()
        ->where('vehicle_id', $vehicle->id)
        ->where('status', RegistrationStatus::Pending)
        ->firstOrFail();

    expect($registration->or_number)->toBe('OR-NEW-100')
        ->and($registration->documents)->toHaveCount(1);
    Storage::disk('local')->assertExists($registration->documents->first()->file_path);
});

it('prevents a different owner from renewing a vehicle', function () {
    Storage::fake('local');
    [, $vehicle] = renewalFixture();
    $otherOwner = User::factory()->create([
        'role' => UserRole::RegisteredUser,
        'account_status' => AccountStatus::Active,
    ]);

    $this->actingAs($otherOwner)
        ->post(route('vehicle-owner.vehicles.renew', $vehicle), [
            'or_number' => 'OR-UNAUTHORIZED',
            'or_expiry_date' => now()->addYear()->toDateString(),
            'document' => UploadedFile::fake()->create('or-cr.pdf', 100, 'application/pdf'),
        ])
        ->assertForbidden();

    expect(VehicleRegistration::query()->where('vehicle_id', $vehicle->id)->count())->toBe(0);
});

it('records renewal rejection feedback without changing the existing vehicle', function () {
    $admin = User::factory()->create([
        'role' => UserRole::Administrator,
        'account_status' => AccountStatus::Active,
    ]);
    [, $vehicle] = renewalFixture();
    $originalOrNumber = $vehicle->or_number;
    $registration = VehicleRegistration::factory()->create([
        'vehicle_id' => $vehicle->id,
        'status' => RegistrationStatus::Pending,
    ]);

    Livewire::actingAs($admin)
        ->test(AdminDashboard::class)
        ->set('reviewingRenewalId', $registration->id)
        ->set('rejectionReason', 'Please upload a clearer OR/CR scan.')
        ->call('declineRegistration', $vehicle->id)
        ->assertHasNoErrors();

    expect($registration->fresh()->status)->toBe(RegistrationStatus::Rejected)
        ->and($registration->fresh()->rejection_reason)->toBe('Please upload a clearer OR/CR scan.')
        ->and($vehicle->fresh()->or_number)->toBe($originalOrNumber)
        ->and($vehicle->fresh()->status)->toBe(VehicleStatus::Active);
});

it('rejects a duplicate pending renewal submission', function () {
    Storage::fake('local');
    $driver = User::factory()->create([
        'role' => UserRole::RegisteredUser,
        'account_status' => AccountStatus::Active,
    ]);
    $vehicle = Vehicle::factory()->create([
        'driver_user_id' => $driver->id,
        'registration_status' => RegistrationStatus::Approved,
    ]);
    VehicleRegistration::factory()->create([
        'vehicle_id' => $vehicle->id,
        'status' => RegistrationStatus::Pending,
    ]);

    $this->actingAs($driver)
        ->post(route('vehicle-owner.vehicles.renew', $vehicle), [
            'or_number' => 'OR-NEW-100',
            'or_expiry_date' => now()->addYear()->toDateString(),
            'document' => UploadedFile::fake()->create('or-cr.pdf', 100, 'application/pdf'),
        ])
        ->assertSessionHasErrors('renewal');

    expect(VehicleRegistration::query()->where('vehicle_id', $vehicle->id)->where('status', RegistrationStatus::Pending)->count())->toBe(1);
});

it('processes expiry reminders idempotently and deactivates an expired active vehicle', function () {
    Notification::fake();
    $driver = User::factory()->create([
        'role' => UserRole::RegisteredUser,
        'account_status' => AccountStatus::Active,
        'driver_status' => DriverStatus::Active,
    ]);
    $reminderVehicle = Vehicle::factory()->create([
        'driver_user_id' => $driver->id,
        'registration_status' => RegistrationStatus::Approved,
        'status' => VehicleStatus::Active,
        'or_expiry_date' => now()->addDays(30)->toDateString(),
        'semester_end_date' => now()->addMonths(4)->toDateString(),
    ]);
    $reminderRegistration = VehicleRegistration::factory()->create([
        'vehicle_id' => $reminderVehicle->id,
        'status' => RegistrationStatus::Approved,
        'or_expiry_date' => now()->addDays(30)->toDateString(),
        'valid_until' => now()->addMonths(4)->toDateString(),
    ]);
    $expiredVehicle = Vehicle::factory()->create([
        'driver_user_id' => $driver->id,
        'registration_status' => RegistrationStatus::Approved,
        'status' => VehicleStatus::Active,
        'or_expiry_date' => now()->subDay()->toDateString(),
        'semester_end_date' => now()->addMonths(2)->toDateString(),
    ]);
    VehicleRegistration::factory()->create([
        'vehicle_id' => $expiredVehicle->id,
        'status' => RegistrationStatus::Approved,
        'or_expiry_date' => now()->subDay()->toDateString(),
        'valid_until' => now()->addMonths(2)->toDateString(),
    ]);

    $this->artisan('vehicles:process-registration-expiries')->assertSuccessful();
    $this->artisan('vehicles:process-registration-expiries')->assertSuccessful();

    Notification::assertSentToTimes($driver, VehicleRegistrationExpiryReminder::class, 1);
    expect($expiredVehicle->fresh()->status)->toBe(VehicleStatus::Inactive)
        ->and(DB::table('vehicle_registration_reminders')->where('vehicle_registration_id', $reminderRegistration->id)->where('days_before_expiry', 30)->count())->toBe(1);
    $this->assertDatabaseHas('vehicle_status_histories', [
        'vehicle_id' => $expiredVehicle->id,
        'new_status' => VehicleStatus::Inactive->value,
    ]);
});
