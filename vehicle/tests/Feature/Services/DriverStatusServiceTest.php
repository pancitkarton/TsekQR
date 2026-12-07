<?php

use App\Enums\DriverStatus;
use App\Models\User;
use App\Services\DriverStatusService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('suspends an active driver and records the status change', function () {
    $driver = User::factory()->create(['driver_status' => DriverStatus::Active]);
    $admin = User::factory()->create();

    $updatedDriver = app(DriverStatusService::class)->suspend(
        $driver,
        $admin,
        'Confirmed violation',
    );

    expect($updatedDriver->driver_status)->toBe(DriverStatus::Suspended);
    $this->assertDatabaseHas('driver_status_histories', [
        'user_id' => $driver->id,
        'previous_status' => DriverStatus::Active->value,
        'new_status' => DriverStatus::Suspended->value,
        'reason' => 'Confirmed violation',
        'changed_by_user_id' => $admin->id,
    ]);
});

it('activates an inactive driver and records the status change', function () {
    $driver = User::factory()->create(['driver_status' => DriverStatus::Inactive]);

    $updatedDriver = app(DriverStatusService::class)->activate(
        $driver,
        reason: 'Profile approved',
    );

    expect($updatedDriver->driver_status)->toBe(DriverStatus::Active);
    $this->assertDatabaseHas('driver_status_histories', [
        'user_id' => $driver->id,
        'previous_status' => DriverStatus::Inactive->value,
        'new_status' => DriverStatus::Active->value,
    ]);
});

it('rejects changing a driver to their current status', function () {
    $driver = User::factory()->create(['driver_status' => DriverStatus::Active]);

    expect(fn () => app(DriverStatusService::class)->activate($driver))
        ->toThrow(InvalidArgumentException::class);

    expect($driver->driverStatusHistories()->count())->toBe(0);
});
