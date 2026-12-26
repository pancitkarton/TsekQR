<?php

use App\Enums\AccessEventType;
use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Enums\VerificationOutcome;
use App\Models\AccessLog;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\VehicleEntryForecastService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

it('forecasts the next month with simple exponential smoothing', function () {
    $forecast = app(VehicleEntryForecastService::class)->forecast([420, 460, 450, 430, 210], 0.3);

    expect($forecast['next_prediction'])->toBe(368)
        ->and($forecast['level'])->toBe('normal')
        ->and($forecast['has_data'])->toBeTrue();
});

it('uses the provided real counts when fewer than three months are available', function () {
    $forecast = app(VehicleEntryForecastService::class)->forecast([120, 140]);

    expect($forecast['has_data'])->toBeTrue()
        ->and(array_column($forecast['series'], 'actual'))->toBe([120, 140])
        ->and($forecast['next_prediction'])->toBe(126);
});

it('counts only allowed entries from completed months', function () {
    Carbon::setTestNow(Carbon::parse('2026-12-24 10:00:00'));

    try {
        $owner = User::factory()->create();
        $officer = User::factory()->create();
        $vehicle = Vehicle::factory()->create(['driver_user_id' => $owner->id]);

        foreach ([
            ['2026-11-12 08:00:00', AccessEventType::Entry, VerificationOutcome::Allowed],
            ['2026-11-13 08:00:00', AccessEventType::Entry, VerificationOutcome::Denied],
            ['2026-11-14 08:00:00', AccessEventType::Exit, VerificationOutcome::Allowed],
            ['2026-12-10 08:00:00', AccessEventType::Entry, VerificationOutcome::Allowed],
        ] as [$scannedAt, $eventType, $outcome]) {
            AccessLog::create([
                'vehicle_id' => $vehicle->id,
                'driver_user_id' => $owner->id,
                'scanned_by_user_id' => $officer->id,
                'gate' => 'Main Gate',
                'event_type' => $eventType,
                'verification_outcome' => $outcome,
                'scanned_at' => $scannedAt,
            ]);
        }

        $counts = app(VehicleEntryForecastService::class)->monthlyEntryCounts();

        expect(count($counts))->toBe(6)
            ->and(collect($counts)->firstWhere('month', 'Nov 2026')['actual'])->toBe(1)
            ->and(collect($counts)->pluck('month'))->not->toContain('Dec 2026');
    } finally {
        Carbon::setTestNow();
    }
});

it('returns zero real counts and unavailable accuracy when no allowed entries exist', function () {
    $counts = app(VehicleEntryForecastService::class)->monthlyEntryCounts();
    $forecast = app(VehicleEntryForecastService::class)->forecast($counts);

    expect($forecast['has_data'])->toBeFalse()
        ->and($forecast['next_prediction'])->toBe(0)
        ->and($forecast['mae'])->toBeNull()
        ->and($forecast['mape'])->toBeNull();
});

it('renders the forecast tab and overview for administrators', function () {
    $admin = User::factory()->create([
        'role' => UserRole::Administrator,
        'account_status' => AccountStatus::Active,
    ]);

    $this->actingAs($admin);

    Livewire::test('admin-dashboard')
        ->set('activeTab', 'forecast')
        ->assertSee('Campus Vehicle Entry Forecast')
        ->assertSee('No entry data yet')
        ->call('toggleForecastSample')
        ->assertSee('Presentation sample data')
        ->assertSee('Aug sample')
        ->assertDontSee('No allowed entries were logged')
        ->call('toggleForecastSample')
        ->assertSee('No entry data yet')
        ->assertSee('Download CSV')
        ->set('activeTab', 'overview')
        ->assertSee('Next month vehicle entry forecast')
        ->assertSee('View full forecast');
});
