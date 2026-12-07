<?php

namespace Database\Seeders;

use App\Enums\AccountStatus;
use App\Enums\Affiliation;
use App\Enums\DriverStatus;
use App\Enums\RegistrationStatus;
use App\Enums\UserRole;
use App\Enums\VehicleStatus;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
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
                'account_status' => AccountStatus::Active,
                'driver_status' => DriverStatus::Inactive,
                'address' => 'University Administration Building',
                'email_verified_at' => now(),
            ],
        );

        User::updateOrCreate(
            ['email' => 'guard@university.edu'],
            [
                'name' => 'Campus Security Officer',
                'first_name' => 'Campus Security',
                'last_name' => 'Officer',
                'password' => $password,
                'role' => UserRole::SecurityOfficer,
                'account_status' => AccountStatus::Active,
                'driver_status' => DriverStatus::Inactive,
                'address' => 'Main Gate Security Office',
                'email_verified_at' => now(),
            ],
        );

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
                'photo_path' => 'seed/driver-photos/john-smith.jpg',
                'account_status' => AccountStatus::Active,
                'driver_status' => DriverStatus::Active,
                'address' => 'Student Residence Hall A',
                'email_verified_at' => now(),
            ],
        );

        User::updateOrCreate(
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
                'photo_path' => 'seed/driver-photos/hev-abi.jpg',
                'account_status' => AccountStatus::Active,
                'driver_status' => DriverStatus::Active,
                'address' => 'Student Residence Hall B',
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
                // Opaque, vehicle-level identifier; it contains no plate or user data.
                'qr_code_reference' => hash('sha256', 'vehicle-registration-seed-abc-1234'),
                'status' => VehicleStatus::Active,
                'registration_status' => RegistrationStatus::Approved,
                'driver_user_id' => $studentOne->id,
                'driver_authorization_status' => 'active',
                'driver_authorization_active' => true,
                'or_number' => 'OR-2026-000123',
                'cr_number' => 'CR-2026-000123',
                'or_expiry_date' => Carbon::now()->addYear()->toDateString(),
                'semester_end_date' => Carbon::now()->addMonths(6)->toDateString(),
                'approved_at' => now(),
                'approved_by_user_id' => $administrator->id,
            ],
        );

        // Set the authorization period for the vehicle's driver.
        $vehicle->update([
            'driver_authorized_from' => Carbon::now()->startOfDay()->toDateString(),
            'driver_authorized_until' => Carbon::now()->addMonths(6)->toDateString(),
        ]);

        $this->command?->info('Seeded 1 administrator, 1 security officer, 2 student accounts, and 1 approved vehicle with its driver.');
        $this->command?->info("Vehicle QR reference: {$vehicle->qr_code_reference}");
    }
}
