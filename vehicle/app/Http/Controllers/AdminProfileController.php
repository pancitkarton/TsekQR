<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\User;
use App\Services\SqlCrudService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use RuntimeException;
use Throwable;

class AdminProfileController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 401);
        abort_unless($user->role === UserRole::Administrator, 403);

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->getKey())],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('admin.dashboard', ['section' => 'profile'])
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();
        $oldPhotoPath = $user->photo_path;
        $storedPhotoPath = null;

        try {
            DB::transaction(function () use ($request, $data, $user, &$storedPhotoPath): void {
                if ($request->hasFile('photo')) {
                    $storedPhotoPath = $request->file('photo')->store('profile-photos', 'public');

                    if ($storedPhotoPath === false) {
                        throw new RuntimeException('The profile photo could not be saved.');
                    }
                }

                $updates = [
                    'name' => $data['name'],
                    'email' => $data['email'],
                ];

                if ($storedPhotoPath) {
                    $updates['photo_path'] = $storedPhotoPath;
                }

                $crudUpdated = app(SqlCrudService::class)->updateUser($user->id, $updates);
                if (! $crudUpdated) {
                    $user->update($updates);
                }
            });
        } catch (Throwable $exception) {
            if ($storedPhotoPath) {
                Storage::disk('public')->delete($storedPhotoPath);
            }

            throw $exception;
        }

        if ($storedPhotoPath && $oldPhotoPath && $oldPhotoPath !== $storedPhotoPath) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        return redirect()
            ->route('admin.dashboard', ['section' => 'profile'])
            ->with('message', 'Your profile has been updated.');
    }
}
