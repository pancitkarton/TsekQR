<?php

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\User;

test('guests are sent to the login page from the root page', function () {
    $this->get('/')->assertRedirect(route('login'));
});

test('authenticated users are sent through role-based dashboard routing', function () {
    $admin = User::factory()->create([
        'role' => UserRole::Administrator,
        'account_status' => AccountStatus::Active,
    ]);

    $this->actingAs($admin)
        ->get('/dashboard')
        ->assertRedirect(route('admin.dashboard'));
});
