<?php

namespace Database\Factories;

use App\Enums\RegistrationStatus;
use App\Enums\VehicleStatus;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Vehicle> */
class VehicleFactory extends Factory
{
    protected $model = Vehicle::class;

    public function definition(): array
    {
        return [
            'plate_number' => strtoupper(fake()->unique()->bothify('???-####')),
            'vehicle_type' => fake()->randomElement(['Motorcycle', 'Car', 'SUV', 'Van', 'Pickup']),
            'make' => fake()->randomElement(['Toyota', 'Honda', 'Mitsubishi', 'Ford']),
            'model' => fake()->word(),
            'color' => fake()->safeColorName(),
            'qr_code_reference' => null,
            'status' => VehicleStatus::Inactive,
            'registration_status' => RegistrationStatus::Pending,
            'driver_user_id' => User::factory(),
            'driver_authorization_status' => 'pending',
            'driver_authorization_active' => false,
        ];
    }
}
