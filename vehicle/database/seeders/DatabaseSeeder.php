<?php

namespace Database\Seeders;

use App\Enums\AccessEventType;
use App\Enums\AccountStatus;
use App\Enums\Affiliation;
use App\Enums\DriverStatus;
use App\Enums\RegistrationStatus;
use App\Enums\UserRole;
use App\Enums\VehicleStatus;
use App\Enums\VerificationOutcome;
use App\Models\AccessLog;
use App\Models\AcademicCutoff;
use App\Models\AdminAuditLog;
use App\Models\Document;
use App\Models\TemporaryVisitor;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleRegistration;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $password = 'password';

        $administrator = User::updateOrCreate(
            ['email' => 'admin@university.edu'],
            [
                'name' => 'University Administrator',
                'first_name' => 'University',
                'last_name' => 'Administrator',
                'password' => $password,
                'role' => UserRole::Administrator,
                'id_number' => 'ADMIN-2026-001',
                'account_status' => AccountStatus::Active,
                'driver_status' => DriverStatus::Inactive,
                'address' => 'University Administration Building',
 'photo_path' => null,
                'email_verified_at' => now(),
            ],
        );

        $securityOfficer = User::updateOrCreate(
            ['email' => 'guard@university.edu'],
            [
                'name' => 'Campus Security Officer',
                'first_name' => 'Campus Security',
                'last_name' => 'Officer',
                'password' => $password,
                'role' => UserRole::SecurityOfficer,
                'id_number' => 'SEC-2026-001',
                'account_status' => AccountStatus::Active,
                'driver_status' => DriverStatus::Inactive,
                'address' => 'Main Gate Security Office',
 'photo_path' => null,
                'email_verified_at' => now(),
            ],
        );

        $academicCutoff = AcademicCutoff::query()->latest('id')->first();
        $cutoffValues = [
            'semester_cutoff' => Carbon::now()->addMonths(6)->toDateString(),
            'school_year_cutoff' => Carbon::now()->addYear()->toDateString(),
            'set_by_user_id' => $administrator->id,
        ];
        if ($academicCutoff) {
            $academicCutoff->update($cutoffValues);
        } else {
            AcademicCutoff::query()->create($cutoffValues);
        }

        $studentOne = User::updateOrCreate(
            ['email' => 'student1@university.edu'],
            [
                'name' => 'John Smith',
                'first_name' => 'John',
                'last_name' => 'Smith',
                'password' => $password,
                'role' => UserRole::RegisteredUser,
                'affiliation' => Affiliation::Student,
                'id_number' => '2026-00001',
                'license_number' => 'N01-26-123456',
                    'photo_path' => 'profile-photos/dog.jpg',
                'account_status' => AccountStatus::Active,
                'driver_status' => DriverStatus::Active,
                'address' => 'Student Residence Hall A',
                'email_verified_at' => now(),
            ],
        );

        $studentTwo = User::updateOrCreate(
            ['email' => 'student2@university.edu'],
            [
                'name' => 'Hev Abi',
                'first_name' => 'Hev',
                'last_name' => 'Abi',
                'password' => $password,
                'role' => UserRole::RegisteredUser,
                'affiliation' => Affiliation::Student,
                'id_number' => '2026-00002',
                'license_number' => 'N02-26-654321',
                    'photo_path' => 'profile-photos/dog.jpg',
                'account_status' => AccountStatus::Active,
                'driver_status' => DriverStatus::Active,
                'address' => 'Student Residence Hall B',
                'email_verified_at' => now(),
            ],
        );

        $faculty = User::updateOrCreate(
            ['email' => 'faculty@university.edu'],
            [
                'name' => 'Demo Faculty Member',
                'first_name' => 'Demo',
                'last_name' => 'Faculty',
                'password' => $password,
                'role' => UserRole::RegisteredUser,
                'affiliation' => Affiliation::Faculty,
                'id_number' => 'FAC-2026-0001',
                'account_status' => AccountStatus::Active,
                'driver_status' => DriverStatus::Inactive,
                'address' => 'Faculty Building',
                'email_verified_at' => now(),
            ],
        );

        $staff = User::updateOrCreate(
            ['email' => 'staff@university.edu'],
            [
                'name' => 'Demo Staff Member',
                'first_name' => 'Demo',
                'last_name' => 'Staff',
                'password' => $password,
                'role' => UserRole::RegisteredUser,
                'affiliation' => Affiliation::Staff,
                'id_number' => 'STF-2026-0001',
                'account_status' => AccountStatus::Active,
                'driver_status' => DriverStatus::Inactive,
                'address' => 'Staff Services Office',
                'email_verified_at' => now(),
            ],
        );

        $vehicle = Vehicle::updateOrCreate(
            ['plate_number' => 'ABC-1234'],
            [
                'vehicle_type' => 'Sedan',
                'make' => 'Toyota',
                'model' => 'Vios',
                'color' => 'Silver',
                'qr_code_reference' => hash('sha256', 'vehicle-registration-seed-abc-1234'),
                'status' => VehicleStatus::Active,
                'registration_status' => RegistrationStatus::Approved,
                'driver_user_id' => $studentOne->id,
                'driver_authorization_status' => 'active',
                'driver_authorization_active' => true,
                'driver_authorized_from' => Carbon::now()->startOfDay()->toDateString(),
                'driver_authorized_until' => Carbon::now()->addMonths(6)->toDateString(),
                'or_number' => 'OR-2026-000123',
                'cr_number' => 'CR-2026-000123',
                'or_expiry_date' => Carbon::now()->addYear()->toDateString(),
                'semester_end_date' => Carbon::now()->addMonths(6)->toDateString(),
                'approved_at' => now(),
                'approved_by_user_id' => $administrator->id,
            ],
        );

        $studentTwoVehicle = Vehicle::updateOrCreate(
            ['plate_number' => 'DEF-2468'],
            [
                'vehicle_type' => 'Car',
                'make' => 'Mitsubishi',
                'model' => 'Mirage',
                'color' => 'Blue',
                'qr_code_reference' => hash('sha256', 'vehicle-registration-seed-def-2468'),
                'status' => VehicleStatus::Active,
                'registration_status' => RegistrationStatus::Approved,
                'driver_user_id' => $studentTwo->id,
                'driver_authorization_status' => 'active',
                'driver_authorization_active' => true,
                'driver_authorized_from' => Carbon::now()->startOfDay()->toDateString(),
                'driver_authorized_until' => Carbon::now()->addMonths(6)->toDateString(),
                'or_number' => 'OR-2026-000789',
                'cr_number' => 'CR-2026-000789',
                'or_expiry_date' => Carbon::now()->addYear()->toDateString(),
                'semester_end_date' => Carbon::now()->addMonths(6)->toDateString(),
                'approved_at' => now(),
                'approved_by_user_id' => $administrator->id,
            ],
        );

        $pendingVehicle = Vehicle::updateOrCreate(
            ['plate_number' => 'XYZ-5678'],
            [
                'vehicle_type' => 'Motorcycle',
                'make' => 'Honda',
                'model' => 'Click 125i',
                'color' => 'Matte Black',
                'qr_code_reference' => null,
                'status' => VehicleStatus::Inactive,
                'registration_status' => RegistrationStatus::Pending,
                'driver_user_id' => $studentTwo->id,
                'driver_authorization_status' => 'pending',
                'driver_authorization_active' => false,
                'driver_authorized_from' => null,
                'driver_authorized_until' => null,
                'or_number' => 'OR-2026-000456',
                'cr_number' => 'CR-2026-000456',
                'or_expiry_date' => Carbon::now()->addYear()->toDateString(),
                'semester_end_date' => Carbon::now()->addMonths(6)->toDateString(),
                'approved_at' => null,
                'approved_by_user_id' => null,
            ],
        );

        $expiredVehicle = Vehicle::updateOrCreate(
            ['plate_number' => 'EXP-9000'],
            [
                'vehicle_type' => 'Car',
                'make' => 'Nissan',
                'model' => 'Almera',
                'color' => 'Gray',
                'qr_code_reference' => hash('sha256', 'vehicle-registration-seed-exp-9000'),
                'status' => VehicleStatus::Inactive,
                'registration_status' => RegistrationStatus::Approved,
                'driver_user_id' => $studentTwo->id,
                'driver_authorization_status' => 'active',
                'driver_authorization_active' => true,
                'driver_authorized_from' => Carbon::now()->subYear()->toDateString(),
                'driver_authorized_until' => Carbon::now()->subDay()->toDateString(),
                'or_number' => 'OR-2025-009000',
                'cr_number' => 'CR-2025-009000',
                'or_expiry_date' => Carbon::now()->subDay()->toDateString(),
                'semester_end_date' => Carbon::now()->subDay()->toDateString(),
                'approved_at' => Carbon::now()->subYear(),
                'approved_by_user_id' => $administrator->id,
            ],
        );

        VehicleRegistration::updateOrCreate(
            ['vehicle_id' => $vehicle->id, 'term_label' => 'Demo current term'],
            [
                'or_number' => 'OR-2026-000123',
                'or_expiry_date' => Carbon::now()->addYear()->toDateString(),
                'valid_until' => Carbon::now()->addMonths(6)->toDateString(),
                'status' => RegistrationStatus::Approved,
                'submitted_at' => $vehicle->created_at ?? now(),
                'reviewed_by_user_id' => $administrator->id,
                'reviewed_at' => $vehicle->approved_at ?? now(),
            ],
        );
        VehicleRegistration::updateOrCreate(
            ['vehicle_id' => $studentTwoVehicle->id, 'term_label' => 'Demo current term'],
            [
                'or_number' => 'OR-2026-000789',
                'or_expiry_date' => Carbon::now()->addDays(25)->toDateString(),
                'valid_until' => Carbon::now()->addMonths(6)->toDateString(),
                'status' => RegistrationStatus::Approved,
                'submitted_at' => $studentTwoVehicle->created_at ?? now(),
                'reviewed_by_user_id' => $administrator->id,
                'reviewed_at' => $studentTwoVehicle->approved_at ?? now(),
            ],
        );
        VehicleRegistration::updateOrCreate(
            ['vehicle_id' => $expiredVehicle->id, 'term_label' => 'Demo expired term'],
            [
                'or_number' => 'OR-2025-009000',
                'or_expiry_date' => Carbon::now()->subDay()->toDateString(),
                'valid_until' => Carbon::now()->subDay()->toDateString(),
                'status' => RegistrationStatus::Approved,
                'submitted_at' => $expiredVehicle->created_at ?? now()->subYear(),
                'reviewed_by_user_id' => $administrator->id,
                'reviewed_at' => $expiredVehicle->approved_at ?? now()->subYear(),
            ],
        );

        $documents = [
            [$studentOne, 'valid_id', 'seed/documents/student-one-valid-id.jpg', 'student-one-valid-id.jpg', 'image/jpeg'],
            [$studentOne, 'student_id', 'seed/documents/student-one-student-id.jpg', 'student-one-student-id.jpg', 'image/jpeg'],
            [$studentOne, 'driver_photo', 'seed/documents/student-one-photo.jpg', 'student-one-photo.jpg', 'image/jpeg'],
            [$studentOne, 'driver_license', 'seed/documents/student-one-license.jpg', 'student-one-license.jpg', 'image/jpeg'],
            [$vehicle, 'or_cr', 'seed/documents/abc-1234-or-cr.pdf', 'abc-1234-or-cr.pdf', 'application/pdf'],
            [$studentTwoVehicle, 'or_cr', 'seed/documents/def-2468-or-cr.pdf', 'def-2468-or-cr.pdf', 'application/pdf'],
            [$pendingVehicle, 'or_cr', 'seed/documents/xyz-5678-or-cr.pdf', 'xyz-5678-or-cr.pdf', 'application/pdf'],
        ];

        foreach ($documents as [$documentable, $type, $path, $fileName, $mimeType]) {
            Document::updateOrCreate(
                [
                    'documentable_type' => $documentable::class,
                    'documentable_id' => $documentable->id,
                    'document_type' => $type,
                ],
                [
                    'file_path' => $path,
                    'file_name' => $fileName,
                    'mime_type' => $mimeType,
                    'file_size' => 0,
                    'uploaded_by_user_id' => $studentOne->id,
                    'verified_at' => now(),
                    'verified_by_user_id' => $administrator->id,
                ],
            );
        }

        $pendingVehicle->documents()->update([
            'uploaded_by_user_id' => $studentTwo->id,
            'verified_at' => null,
            'verified_by_user_id' => null,
        ]);

        $entryTime = Carbon::now()->subHours(2)->startOfMinute();
        AccessLog::updateOrCreate(
            [
                'vehicle_id' => $vehicle->id,
                'driver_user_id' => $studentOne->id,
                'scanned_by_user_id' => $securityOfficer->id,
                'event_type' => AccessEventType::Entry->value,
                'scanned_at' => $entryTime,
            ],
            [
                'gate' => 'Main Gate',
                'verification_outcome' => VerificationOutcome::Allowed->value,
                'denial_reason' => null,
            ],
        );

        AccessLog::updateOrCreate(
            [
                'vehicle_id' => $vehicle->id,
                'driver_user_id' => $studentOne->id,
                'scanned_by_user_id' => $securityOfficer->id,
                'event_type' => AccessEventType::Exit->value,
                'scanned_at' => $entryTime->copy()->addHour(),
            ],
            [
                'gate' => 'Main Gate',
                'verification_outcome' => VerificationOutcome::Allowed->value,
                'denial_reason' => null,
            ],
        );

        $visitor = TemporaryVisitor::updateOrCreate(
            ['qr_token' => hash('sha256', 'temporary-visitor-seed-001')],
            [
                'vehicle_plate' => 'VIS-2026',
                'vehicle_type' => 'SUV',
                'vehicle_make' => 'Honda',
                'vehicle_model' => 'CR-V',
                'vehicle_color' => 'White',
                'owner_name' => 'Demo Temporary Visitor',
                'owner_contact' => '09170000000',
                'reason_for_visit' => 'Campus appointment',
                'issued_by_user_id' => $securityOfficer->id,
                'valid_from' => Carbon::now()->subHour(),
                'expires_at' => Carbon::now()->addHours(8),
                'status' => 'active',
            ],
        );

        AccessLog::updateOrCreate(
            [
                'temporary_visitor_id' => $visitor->id,
                'scanned_by_user_id' => $securityOfficer->id,
                'event_type' => AccessEventType::Entry->value,
                'scanned_at' => $entryTime,
            ],
            [
                'vehicle_id' => null,
                'driver_user_id' => null,
                'gate' => 'Main Gate',
                'verification_outcome' => VerificationOutcome::Allowed->value,
                'denial_reason' => null,
            ],
        );

        AdminAuditLog::updateOrCreate(
            [
                'admin_user_id' => $administrator->id,
                'action' => 'SEEDED_DEMO_DATA',
                'target' => 'Demo vehicle and access records',
            ],
            [
                'transition' => 'Seeded current-system demonstration records',
            ],
        );

        $this->command?->info('Seeded administrator, security officer, students, vehicle documents, access logs, temporary visitor, and current/expiring/expired registration examples.');
        $this->command?->info("Vehicle QR reference: {$vehicle->qr_code_reference}");
        $this->command?->info("Temporary visitor QR token: {$visitor->qr_token}");
    }
}
