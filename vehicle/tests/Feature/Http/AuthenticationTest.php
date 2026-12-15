<?php

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('shows the login page to guests', function () {
    $this->get('/login')->assertOk()->assertSee('Sign in');
});

it('authenticates an active administrator and sends them through dashboard routing', function () {
    $user = User::factory()->create([
        'email' => 'admin@test.edu',
        'password' => Hash::make('secret-password'),
        'role' => UserRole::Administrator,
        'account_status' => AccountStatus::Active,
    ]);

    $this->post('/login', [
        'email' => 'admin@test.edu',
        'password' => 'secret-password',
    ])->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
    $this->get('/dashboard')->assertRedirect(route('admin.dashboard'));
});

it('rejects invalid credentials', function () {
    User::factory()->create([
        'email' => 'admin@test.edu',
        'password' => Hash::make('secret-password'),
    ]);

    $this->from('/login')
        ->post('/login', ['email' => 'admin@test.edu', 'password' => 'wrong-password'])
        ->assertRedirect('/login')
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('rejects disabled accounts with the correct password', function () {
    User::factory()->create([
        'email' => 'disabled@test.edu',
        'password' => Hash::make('secret-password'),
        'account_status' => AccountStatus::Disabled,
    ]);

    $this->post('/login', [
        'email' => 'disabled@test.edu',
        'password' => 'secret-password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('logs out an authenticated user', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post('/logout')
        ->assertRedirect(route('login'));

    $this->assertGuest();
});
