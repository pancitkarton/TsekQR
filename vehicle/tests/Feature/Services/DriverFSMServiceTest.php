<?php

use App\Enums\DriverFSMStatus;
use App\Models\User;
use App\Services\DriverFSMService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('suspends an active driver and records the transition', function () {
    $driver = User::factory()->create([
        'driver_fsm_status' => DriverFSMStatus::Active,
    ]);
    $admin = User::factory()->create();

    $updatedDriver = app(DriverFSMService::class)->suspend(
        $driver,
        $admin,
        'Confirmed violation',
    );

    expect($updatedDriver->driver_fsm_status)->toBe(DriverFSMStatus::Suspended);
    $this->assertDatabaseHas('driver_status_histories', [
        'user_id' => $driver->id,
        'previous_status' => DriverFSMStatus::Active->value,
        'new_status' => DriverFSMStatus::Suspended->value,
        'reason' => 'Confirmed violation',
        'changed_by_user_id' => $admin->id,
    ]);
});

it('activates an inactive driver without changing vehicle records', function () {
    $driver = User::factory()->create([
        'driver_fsm_status' => DriverFSMStatus::Inactive,
    ]);

    $updatedDriver = app(DriverFSMService::class)->activate(
        $driver,
        reason: 'Profile approved',
    );

    expect($updatedDriver->driver_fsm_status)->toBe(DriverFSMStatus::Active);
    $this->assertDatabaseHas('driver_status_histories', [
        'user_id' => $driver->id,
        'previous_status' => DriverFSMStatus::Inactive->value,
        'new_status' => DriverFSMStatus::Active->value,
    ]);
});

it('rejects a transition to the current driver status', function () {
    $driver = User::factory()->create([
        'driver_fsm_status' => DriverFSMStatus::Active,
    ]);

    expect(fn () => app(DriverFSMService::class)->activate($driver))
        ->toThrow(InvalidArgumentException::class);

    expect($driver->driverStatusHistories()->count())->toBe(0);
});
