<?php

use App\Enums\AccountStatus;
use App\Enums\Affiliation;
use App\Enums\DriverStatus;
use App\Enums\RegistrationStatus;
use App\Enums\UserRole;
use App\Enums\VehicleStatus;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\AcademicCutoff;
use Livewire\Livewire;
use App\Services\AdminAttentionCounts;
use App\Notifications\AccountActivationNotification;
use Illuminate\Support\Facades\Notification;

it('requires the OR CR expiration date before approving', function () {
    $admin = User::factory()->create([
        'role' => UserRole::Administrator,
        'account_status' => AccountStatus::Active,
    ]);
    $owner = User::factory()->create([
        'role' => UserRole::RegisteredUser,
        'affiliation' => Affiliation::Student,
        'account_status' => AccountStatus::Pending,
        'driver_status' => DriverStatus::Inactive,
    ]);
    $vehicle = Vehicle::create([
        'plate_number' => 'APR-0001',
        'vehicle_type' => 'Car',
        'make' => 'Toyota',
        'model' => 'Vios',
        'color' => 'White',
        'driver_user_id' => $owner->id,
        'registration_status' => RegistrationStatus::Pending,
        'status' => VehicleStatus::Inactive,
    ]);

    $this->actingAs($admin);

    Livewire::test('admin-dashboard')
        ->call('openVerificationModal', $vehicle->id)
        ->set('reviewingOrExpiry', '')
        ->call('approveRegistration', $vehicle->id)
        ->assertHasErrors(['reviewingOrExpiry']);

    expect($vehicle->fresh()->registration_status)->toBe(RegistrationStatus::Pending)
        ->and($owner->fresh()->account_status)->toBe(AccountStatus::Pending);
});

it('approves the pending account and vehicle and generates a QR reference', function () {
    Notification::fake();
    $admin = User::factory()->create([
        'role' => UserRole::Administrator,
        'account_status' => AccountStatus::Active,
    ]);
    $owner = User::factory()->create([
        'role' => UserRole::RegisteredUser,
        'affiliation' => Affiliation::Student,
        'account_status' => AccountStatus::Pending,
        'driver_status' => DriverStatus::Inactive,
    ]);
    $vehicle = Vehicle::create([
        'plate_number' => 'APR-0002',
        'vehicle_type' => 'Car',
        'make' => 'Honda',
        'model' => 'Civic',
        'color' => 'Black',
        'driver_user_id' => $owner->id,
        'registration_status' => RegistrationStatus::Pending,
        'status' => VehicleStatus::Inactive,
    ]);
    AcademicCutoff::create([
        'semester_cutoff' => now()->addYear()->toDateString(),
        'school_year_cutoff' => now()->addYear()->toDateString(),
        'set_by_user_id' => $admin->id,
    ]);

    $this->actingAs($admin);

    Livewire::test('admin-dashboard')
        ->call('openVerificationModal', $vehicle->id)
        ->set('reviewingOrExpiry', now()->addYear()->toDateString())
        ->call('approveRegistration', $vehicle->id)
        ->assertHasNoErrors();

    $vehicle->refresh();
    $owner->refresh();

    expect($vehicle->registration_status)->toBe(RegistrationStatus::Approved)
        ->and($vehicle->status)->toBe(VehicleStatus::Active)
        ->and($vehicle->qr_code_reference)->not->toBeNull()
        ->and($owner->account_status)->toBe(AccountStatus::Active)
        ->and($owner->driver_status)->toBe(DriverStatus::Active);

    Notification::assertSentTo(
        $owner,
        AccountActivationNotification::class,
        fn (AccountActivationNotification $notification): bool =>
            $notification->vehicleId === $vehicle->id,
    );
});

it('approval notification contains the generated vehicle QR attachment', function () {
    $owner = User::factory()->create([
        'role' => UserRole::RegisteredUser,
        'account_status' => AccountStatus::Active,
    ]);
    $vehicle = Vehicle::create([
        'plate_number' => 'MAIL-0001',
        'vehicle_type' => 'Car',
        'make' => 'Toyota',
        'model' => 'Vios',
        'color' => 'White',
        'driver_user_id' => $owner->id,
        'registration_status' => RegistrationStatus::Approved,
        'status' => VehicleStatus::Active,
        'qr_code_reference' => 'test-qr-token-not-used-in-logs',
    ]);

    $mail = (new AccountActivationNotification($vehicle->id))->toMail($owner);

    expect($mail->subject)->toBe('TsekQR account and vehicle approved')
        ->and($mail->rawAttachments)->toHaveCount(1)
        ->and($mail->rawAttachments[0]['options']['mime'])->toBeIn(['image/png', 'image/svg+xml']);
});

it('notification counts return zero after the pending account and vehicle are approved', function () {
    $admin = User::factory()->create([
        'role' => UserRole::Administrator,
        'account_status' => AccountStatus::Active,
    ]);
    $owner = User::factory()->create([
        'role' => UserRole::RegisteredUser,
        'affiliation' => Affiliation::Student,
        'account_status' => AccountStatus::Pending,
        'driver_status' => DriverStatus::Inactive,
    ]);
    $vehicle = Vehicle::create([
        'plate_number' => 'CNT-0001',
        'vehicle_type' => 'Car',
        'make' => 'Toyota',
        'model' => 'Vios',
        'color' => 'White',
        'driver_user_id' => $owner->id,
        'registration_status' => RegistrationStatus::Pending,
        'status' => VehicleStatus::Inactive,
    ]);
    AcademicCutoff::create([
        'semester_cutoff' => now()->addYear()->toDateString(),
        'school_year_cutoff' => now()->addYear()->toDateString(),
        'set_by_user_id' => $admin->id,
    ]);

    expect(app(AdminAttentionCounts::class)->all())->toMatchArray([
        'pending_accounts' => 1,
        'pending_vehicles' => 1,
    ]);

    $this->actingAs($admin);

    Livewire::test('admin-dashboard')
        ->call('openVerificationModal', $vehicle->id)
        ->set('reviewingOrExpiry', now()->addYear()->toDateString())
        ->call('approveRegistration', $vehicle->id);

    expect(app(AdminAttentionCounts::class)->all())->toMatchArray([
        'pending_accounts' => 0,
        'pending_vehicles' => 0,
    ]);

    Livewire::test('admin-notification-badge', ['tab' => 'account-approvals'])
        ->assertDontSee('>1<');
    Livewire::test('admin-notification-summary')
        ->assertDontSee('Account approvals')
        ->assertDontSee('Vehicle approvals');
});
