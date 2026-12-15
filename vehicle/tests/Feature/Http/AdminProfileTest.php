<?php

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('allows administrators to update their profile details and picture', function () {
    Storage::fake('public');

    $admin = User::factory()->create([
        'role' => UserRole::Administrator,
        'account_status' => AccountStatus::Active,
        'photo_path' => 'profile-photos/old.png',
    ]);
    Storage::disk('public')->put('profile-photos/old.png', 'old photo');

    $this->actingAs($admin)
        ->post(route('admin.profile.update'), [
            'name' => 'Updated Administrator',
            'email' => 'updated-admin@test.edu',
            'photo' => UploadedFile::fake()->image('admin.png'),
        ])
        ->assertRedirect(route('admin.dashboard', ['section' => 'profile']))
        ->assertSessionHas('message');

    $admin->refresh();

    expect($admin->name)->toBe('Updated Administrator')
        ->and($admin->email)->toBe('updated-admin@test.edu')
        ->and($admin->photo_path)->not->toBe('profile-photos/old.png');

    Storage::disk('public')->assertExists($admin->photo_path);
    Storage::disk('public')->assertMissing('profile-photos/old.png');
});

it('denies profile updates from non-administrator accounts', function () {
    $user = User::factory()->create([
        'role' => UserRole::RegisteredUser,
        'account_status' => AccountStatus::Active,
    ]);

    $this->actingAs($user)
        ->post(route('admin.profile.update'), [
            'name' => 'Changed Name',
            'email' => $user->email,
        ])
        ->assertForbidden();

    expect($user->fresh()->name)->not->toBe('Changed Name');
});
