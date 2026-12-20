<?php

namespace Database\Factories;

use App\Enums\RegistrationStatus;
use App\Models\Vehicle;
use App\Models\VehicleRegistration;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<VehicleRegistration> */
class VehicleRegistrationFactory extends Factory
{
    protected $model = VehicleRegistration::class;

    public function definition(): array
    {
        return [
            'vehicle_id' => Vehicle::factory(),
            'term_label' => fake()->year() . '-' . (fake()->year() + 1),
            'or_number' => strtoupper(fake()->bothify('OR-########')),
            'or_expiry_date' => fake()->dateTimeBetween('+1 month', '+2 years')->format('Y-m-d'),
            'valid_until' => fake()->dateTimeBetween('+1 month', '+1 year')->format('Y-m-d'),
            'status' => RegistrationStatus::Pending,
            'submitted_at' => now(),
            'reviewed_by_user_id' => null,
            'reviewed_at' => null,
            'rejection_reason' => null,
        ];
    }
}
