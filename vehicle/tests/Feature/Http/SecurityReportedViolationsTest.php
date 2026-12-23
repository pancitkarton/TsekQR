<?php

use App\Enums\UserRole;
use App\Enums\ViolationStatus;
use App\Livewire\SecurityViolationReport;
use App\Livewire\TodayViolationReports;
use App\Models\TemporaryVisitor;
use App\Models\User;
use App\Models\ViolationLog;
use Livewire\Livewire;

it('shows only today violations reported by the logged-in security guard', function () {
    $guard = User::factory()->create(['role' => UserRole::SecurityOfficer]);
    $otherGuard = User::factory()->create(['role' => UserRole::SecurityOfficer]);

    $visitor = TemporaryVisitor::create([
        'visitor_name' => 'Test Visitor',
        'vehicle_plate' => 'ABC-123',
        'vehicle_type' => 'Car',
        'owner_name' => 'Vehicle Owner',
        'issued_by_user_id' => $guard->id,
        'valid_from' => now()->subHour(),
        'expires_at' => now()->addHour(),
    ]);

    ViolationLog::create([
        'temporary_visitor_id' => $visitor->id,
        'reported_by_user_id' => $guard->id,
        'incident_gate' => 'Main Gate',
        'violation_details' => '[Unauthorized vehicle] Test violation',
        'status' => ViolationStatus::Reported,
        'recorded_at' => now(),
    ]);

    ViolationLog::create([
        'temporary_visitor_id' => $visitor->id,
        'reported_by_user_id' => $otherGuard->id,
        'incident_gate' => 'Main Gate',
        'violation_details' => '[Other guard] Yesterday-style report',
        'status' => ViolationStatus::Confirmed,
        'recorded_at' => now(),
    ]);

    ViolationLog::create([
        'temporary_visitor_id' => $visitor->id,
        'reported_by_user_id' => $guard->id,
        'incident_gate' => 'Main Gate',
        'violation_details' => '[Traffic or safety violation] Previous day report',
        'status' => ViolationStatus::Reported,
        'recorded_at' => now()->subDay(),
    ]);

    $this->actingAs($guard);

    Livewire::test(TodayViolationReports::class)
        ->assertSee('ABC-123')
        ->assertSee('Unauthorized vehicle')
        ->assertSee('Reported')
        ->assertDontSee('Previous day report')
        ->assertDontSee('Other guard');
});

it('adds a submitted violation to the current guard report section', function () {
    $guard = User::factory()->create(['role' => UserRole::SecurityOfficer]);

    $visitor = TemporaryVisitor::create([
        'visitor_name' => 'Test Visitor',
        'vehicle_plate' => 'XYZ-789',
        'vehicle_type' => 'Motorcycle',
        'owner_name' => 'Vehicle Owner',
        'issued_by_user_id' => $guard->id,
        'valid_from' => now()->subHour(),
        'expires_at' => now()->addHour(),
    ]);

    $this->actingAs($guard);

    Livewire::test(SecurityViolationReport::class)
        ->set('temporaryVisitorId', $visitor->id)
        ->set('subjectLabel', 'XYZ-789 — Vehicle Owner')
        ->set('violationType', 'Traffic or safety violation')
        ->set('details', 'Unsafe lane movement')
        ->call('submitReport')
        ->assertSet('message', 'Violation report submitted to the administrator for review.');

    Livewire::test(TodayViolationReports::class)
        ->assertSee('XYZ-789')
        ->assertSee('Traffic or safety violation')
        ->assertSee('Reported');
});
