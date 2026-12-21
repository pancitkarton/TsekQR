<?php

use App\Enums\AccountStatus;
use App\Enums\Affiliation;
use App\Enums\RegistrationStatus;
use App\Enums\RenewalReason;
use App\Enums\RenewalStatus;
use App\Enums\UserRole;
use App\Enums\VehicleStatus;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleRenewalApplication;
use App\Services\AdminAttentionCounts;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use App\Models\Document;
use Livewire\Livewire;

it('submits a renewal application and stores the document privately', function () {
    Storage::fake('local');
    $owner = User::factory()->create([
        'role' => UserRole::RegisteredUser,
        'affiliation' => Affiliation::Student,
        'account_status' => AccountStatus::Inactive,
    ]);
    $vehicle = Vehicle::create([
        'plate_number' => 'RWL-1001',
        'vehicle_type' => 'Car',
        'make' => 'Toyota',
        'model' => 'Vios',
        'color' => 'White',
        'driver_user_id' => $owner->id,
        'registration_status' => RegistrationStatus::Approved,
        'status' => VehicleStatus::Inactive,
    ]);

    $this->actingAs($owner);

    Livewire::test('renewal-application')
        ->set('renewalReason', 'academic_cutoff')
        ->set('vehicleId', $vehicle->id)
        ->set('renewalDocument', UploadedFile::fake()->create('cor.pdf', 100, 'application/pdf'))
        ->call('submitApplication')
        ->assertSet('submissionMessageType', 'success');

    $renewal = VehicleRenewalApplication::with('document')->first();
    expect($renewal)->not->toBeNull()
        ->and($renewal->status)->toBe(RenewalStatus::Pending)
        ->and($renewal->renewal_reason)->toBe(RenewalReason::AcademicCutoff)
        ->and($renewal->vehicle_id)->toBe($vehicle->id)
        ->and($renewal->document)->not->toBeNull();
    Storage::disk('local')->assertExists($renewal->document->file_path);
});

it('prevents duplicate pending renewal applications', function () {
    Storage::fake('local');
    $owner = User::factory()->create([
        'role' => UserRole::RegisteredUser,
        'affiliation' => Affiliation::Student,
        'account_status' => AccountStatus::Inactive,
    ]);
    $vehicle = Vehicle::create([
        'plate_number' => 'RWL-1002',
        'vehicle_type' => 'Car',
        'make' => 'Honda',
        'model' => 'Civic',
        'color' => 'Black',
        'driver_user_id' => $owner->id,
        'registration_status' => RegistrationStatus::Approved,
        'status' => VehicleStatus::Inactive,
    ]);

    $this->actingAs($owner);

    $component = Livewire::test('renewal-application')
        ->set('renewalReason', 'or_expiration')
        ->set('vehicleId', $vehicle->id)
        ->set('renewalDocument', UploadedFile::fake()->create('or.pdf', 100, 'application/pdf'))
        ->call('submitApplication');

    $component
        ->set('renewalReason', 'or_expiration')
        ->set('vehicleId', $vehicle->id)
        ->set('renewalDocument', UploadedFile::fake()->create('or-updated.pdf', 100, 'application/pdf'))
        ->call('submitApplication')
        ->assertSee('A pending renewal application already exists');

    expect(VehicleRenewalApplication::query()->count())->toBe(1);
});

it('admin can approve academic renewal and reactivate valid vehicles', function () {
    $admin = User::factory()->create([
        'role' => UserRole::Administrator,
        'account_status' => AccountStatus::Active,
    ]);
    $owner = User::factory()->create([
        'role' => UserRole::RegisteredUser,
        'affiliation' => Affiliation::Student,
        'account_status' => AccountStatus::Inactive,
    ]);
    $validVehicle = Vehicle::create([
        'plate_number' => 'RWL-2001',
        'vehicle_type' => 'Car',
        'make' => 'Toyota',
        'model' => 'Vios',
        'color' => 'White',
        'driver_user_id' => $owner->id,
        'registration_status' => RegistrationStatus::Approved,
        'status' => VehicleStatus::Inactive,
        'or_expiry_date' => now()->addMonth()->toDateString(),
    ]);
    $expiredVehicle = Vehicle::create([
        'plate_number' => 'RWL-2002',
        'vehicle_type' => 'SUV',
        'make' => 'Honda',
        'model' => 'CR-V',
        'color' => 'Black',
        'driver_user_id' => $owner->id,
        'registration_status' => RegistrationStatus::Approved,
        'status' => VehicleStatus::Inactive,
        'or_expiry_date' => now()->subDay()->toDateString(),
    ]);
    $renewal = VehicleRenewalApplication::create([
        'user_id' => $owner->id,
        'vehicle_id' => $validVehicle->id,
        'renewal_reason' => RenewalReason::AcademicCutoff,
        'status' => RenewalStatus::Pending,
    ]);

    $this->actingAs($admin);

    Livewire::test('admin-dashboard')
        ->call('openRenewalApplicationReview', $renewal->id)
        ->set('renewalRemarks', 'COR verified')
        ->call('approveRenewal', $renewal->id);

    expect($renewal->fresh()->status)->toBe(RenewalStatus::Approved)
        ->and($owner->fresh()->account_status)->toBe(AccountStatus::Active)
        ->and($validVehicle->fresh()->status)->toBe(VehicleStatus::Active)
        ->and($expiredVehicle->fresh()->status)->toBe(VehicleStatus::Inactive);
});

it('OR renewal reactivates only the selected vehicle', function () {
    $admin = User::factory()->create([
        'role' => UserRole::Administrator,
        'account_status' => AccountStatus::Active,
    ]);
    $owner = User::factory()->create([
        'role' => UserRole::RegisteredUser,
        'affiliation' => Affiliation::Staff,
        'account_status' => AccountStatus::Active,
    ]);
    $renewed = Vehicle::create([
        'plate_number' => 'RWL-2501',
        'vehicle_type' => 'Car',
        'make' => 'Toyota',
        'model' => 'Vios',
        'color' => 'White',
        'driver_user_id' => $owner->id,
        'registration_status' => RegistrationStatus::Approved,
        'status' => VehicleStatus::Inactive,
        'or_expiry_date' => now()->subDay()->toDateString(),
    ]);
    $other = Vehicle::create([
        'plate_number' => 'RWL-2502',
        'vehicle_type' => 'SUV',
        'make' => 'Honda',
        'model' => 'CR-V',
        'color' => 'Black',
        'driver_user_id' => $owner->id,
        'registration_status' => RegistrationStatus::Approved,
        'status' => VehicleStatus::Inactive,
        'or_expiry_date' => now()->subMonth()->toDateString(),
    ]);
    $renewal = VehicleRenewalApplication::create([
        'user_id' => $owner->id,
        'vehicle_id' => $renewed->id,
        'renewal_reason' => RenewalReason::OrExpiration,
        'status' => RenewalStatus::Pending,
    ]);

    $this->actingAs($admin);
    Livewire::test('admin-dashboard')
        ->call('openRenewalApplicationReview', $renewal->id)
        ->set('renewalOrExpiry', now()->addYear()->toDateString())
        ->set('renewalRemarks', 'OR verified')
        ->call('approveRenewal', $renewal->id);

    expect($renewed->fresh()->status)->toBe(VehicleStatus::Active)
        ->and($renewed->fresh()->or_expiry_date->toDateString())->toBe(now()->addYear()->toDateString())
        ->and($other->fresh()->status)->toBe(VehicleStatus::Inactive)
        ->and($owner->fresh()->account_status)->toBe(AccountStatus::Active);
});

it('admin rejects renewal and notification counts clear', function () {
    $admin = User::factory()->create([
        'role' => UserRole::Administrator,
        'account_status' => AccountStatus::Active,
    ]);
    $owner = User::factory()->create([
        'role' => UserRole::RegisteredUser,
        'account_status' => AccountStatus::Inactive,
    ]);
    $vehicle = Vehicle::create([
        'plate_number' => 'RWL-3001',
        'vehicle_type' => 'Car',
        'make' => 'Honda',
        'model' => 'Civic',
        'color' => 'White',
        'driver_user_id' => $owner->id,
        'registration_status' => RegistrationStatus::Approved,
        'status' => VehicleStatus::Inactive,
    ]);
    $renewal = VehicleRenewalApplication::create([
        'user_id' => $owner->id,
        'vehicle_id' => $vehicle->id,
        'renewal_reason' => RenewalReason::OrExpiration,
        'status' => RenewalStatus::Pending,
    ]);

    expect(app(AdminAttentionCounts::class)->all()['pending_renewals'])->toBe(1);

    $this->actingAs($admin);
    Livewire::test('admin-dashboard')
        ->call('openRenewalApplicationReview', $renewal->id)
        ->set('renewalRemarks', 'Document is unreadable')
        ->call('declineRenewal', $renewal->id);

    expect($renewal->fresh()->status)->toBe(RenewalStatus::Rejected)
        ->and($vehicle->fresh()->status)->toBe(VehicleStatus::Inactive)
        ->and(app(AdminAttentionCounts::class)->all()['pending_renewals'])->toBe(0);
});

it('blocks other users from viewing a renewal document', function () {
    Storage::fake('local');
    Storage::disk('local')->put('renewal-documents/private.pdf', 'private');

    $owner = User::factory()->create([
        'role' => UserRole::RegisteredUser,
        'account_status' => AccountStatus::Inactive,
    ]);
    $other = User::factory()->create([
        'role' => UserRole::RegisteredUser,
        'account_status' => AccountStatus::Active,
    ]);
    $vehicle = Vehicle::create([
        'plate_number' => 'RWL-4001',
        'vehicle_type' => 'Car',
        'make' => 'Toyota',
        'model' => 'Vios',
        'color' => 'White',
        'driver_user_id' => $owner->id,
        'registration_status' => RegistrationStatus::Approved,
        'status' => VehicleStatus::Inactive,
    ]);
    $renewal = VehicleRenewalApplication::create([
        'user_id' => $owner->id,
        'vehicle_id' => $vehicle->id,
        'renewal_reason' => RenewalReason::AcademicCutoff,
        'status' => RenewalStatus::Pending,
    ]);
    $document = Document::create([
        'documentable_type' => $renewal->getMorphClass(),
        'documentable_id' => $renewal->id,
        'document_type' => 'renewal_cor',
        'file_path' => 'renewal-documents/private.pdf',
        'file_name' => 'private.pdf',
        'mime_type' => 'application/pdf',
        'file_size' => 7,
        'uploaded_by_user_id' => $owner->id,
    ]);

    $this->actingAs($other)
        ->get(route('renewal.documents.view', $document))
        ->assertForbidden();
});
