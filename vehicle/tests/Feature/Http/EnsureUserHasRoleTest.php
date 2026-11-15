<?php

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\Route;

beforeEach(function () {
    Route::middleware(['auth', 'role:admin'])
        ->get('/test-admin-area', fn () => 'admin area');
});

it('requires authentication before checking a role', function () {
    $this->getJson('/test-admin-area')->assertUnauthorized();
});

it('allows an active user with the required role', function () {
    $admin = User::factory()->create([
        'role' => UserRole::Administrator,
        'account_status' => AccountStatus::Active,
    ]);

    $this->actingAs($admin)
        ->get('/test-admin-area')
        ->assertOk()
        ->assertSee('admin area');
});

it('rejects an active user with a different role', function () {
    $student = User::factory()->create([
        'role' => UserRole::RegisteredUser,
        'account_status' => AccountStatus::Active,
    ]);

    $this->actingAs($student)
        ->get('/test-admin-area')
        ->assertForbidden();
});

it('rejects a disabled account even with the required role', function () {
    $admin = User::factory()->create([
        'role' => UserRole::Administrator,
        'account_status' => AccountStatus::Disabled,
    ]);

    $this->actingAs($admin)
        ->get('/test-admin-area')
        ->assertForbidden();
});
