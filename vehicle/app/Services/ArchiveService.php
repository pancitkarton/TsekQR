<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Enums\AccountStatus;
use App\Enums\DriverStatus;
use App\Enums\VehicleStatus;
use App\Models\AdminAuditLog;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ArchiveService
{
    public function archiveUser(User $target, User $admin, string $reason): void
    {
        $this->ensureAdministrator($admin);

        if ($target->is($admin)) {
            throw ValidationException::withMessages([
                'archive' => 'You cannot archive your own administrator account.',
            ]);
        }

        if ($target->role === UserRole::Administrator && $this->activeAdministratorCount() <= 1) {
            throw ValidationException::withMessages([
                'archive' => 'The last active administrator cannot be archived.',
            ]);
        }

        DB::transaction(function () use ($target, $admin, $reason): void {
            $previousAccountStatus = $target->account_status?->value ?? 'unknown';
            $previousDriverStatus = $target->driver_status?->value ?? 'unknown';

            $target->account_status = AccountStatus::Disabled;
            $target->driver_status = DriverStatus::Inactive;
            $this->setArchiveMetadata($target, $admin, $reason);
            $crudDeleted = app(SqlCrudService::class)->softDeleteUser(
                $target->id,
                $admin->id,
                trim($reason),
                [
                    'account_status' => AccountStatus::Disabled->value,
                    'driver_status' => DriverStatus::Inactive->value,
                ],
            );
            if (! $crudDeleted) {
                $target->delete();
            }

            $this->writeAuditLog(
                $admin,
                'USER_ARCHIVED',
                $target->name,
                sprintf(
                    'Archived; account status %s -> disabled and driver status %s -> inactive. Reason: %s',
                    $previousAccountStatus,
                    $previousDriverStatus,
                    mb_substr(trim($reason), 0, 700),
                ),
            );
        });
    }

    public function archiveVehicle(Vehicle $vehicle, User $admin, string $reason): void
    {
        $this->ensureAdministrator($admin);
        DB::transaction(function () use ($vehicle, $admin, $reason): void {
            $previousStatus = $vehicle->status?->value ?? 'unknown';
            $vehicle->status = VehicleStatus::Inactive;
            $this->setArchiveMetadata($vehicle, $admin, $reason);
            $crudDeleted = app(SqlCrudService::class)->softDeleteVehicle(
                $vehicle->id,
                $admin->id,
                trim($reason),
                ['status' => VehicleStatus::Inactive->value],
            );
            if (! $crudDeleted) {
                $vehicle->delete();
            }

            $this->writeAuditLog(
                $admin,
                'VEHICLE_ARCHIVED',
                $vehicle->plate_number,
                sprintf(
                    'Archived; vehicle status %s -> inactive and registration status %s preserved. Reason: %s',
                    $previousStatus,
                    $vehicle->registration_status?->value ?? 'unknown',
                    mb_substr(trim($reason), 0, 700),
                ),
            );
        });
    }

    public function restoreUser(User $target, User $admin, string $reason): void
    {
        $this->ensureAdministrator($admin);

        DB::transaction(function () use ($target, $admin, $reason): void {
            $previousAccountStatus = $target->account_status?->value ?? 'unknown';
            $previousDriverStatus = $target->driver_status?->value ?? 'unknown';
            $target->restore();
            $target->account_status = AccountStatus::Active;
            $target->driver_status = DriverStatus::Active;
            $target->archived_by_user_id = null;
            $target->archive_reason = null;
            $target->save();

            $this->writeAuditLog(
                $admin,
                'USER_RESTORED',
                $target->name,
                sprintf(
                    'Restored; account status %s -> active and driver status %s -> active. Restore reason: %s',
                    $previousAccountStatus,
                    $previousDriverStatus,
                    mb_substr(trim($reason), 0, 700),
                ),
            );
        });
    }

    public function restoreVehicle(Vehicle $vehicle, User $admin, string $reason): void
    {
        $this->ensureAdministrator($admin);

        $driver = User::withTrashed()->find($vehicle->driver_user_id);
        if ($driver?->trashed()) {
            throw ValidationException::withMessages([
                'restore' => 'Restore the archived vehicle owner before restoring this vehicle.',
            ]);
        }

        DB::transaction(function () use ($vehicle, $admin, $reason): void {
            $previousStatus = $vehicle->status?->value ?? 'unknown';
            $vehicle->restore();
            $vehicle->status = VehicleStatus::Active;
            $vehicle->archived_by_user_id = null;
            $vehicle->archive_reason = null;
            $vehicle->save();

            $this->writeAuditLog(
                $admin,
                'VEHICLE_RESTORED',
                $vehicle->plate_number,
                sprintf(
                    'Restored; vehicle status %s -> active and registration status %s preserved. Restore reason: %s',
                    $previousStatus,
                    $vehicle->registration_status?->value ?? 'unknown',
                    mb_substr(trim($reason), 0, 700),
                ),
            );
        });
    }

    private function ensureAdministrator(User $admin): void
    {
        if ($admin->role !== UserRole::Administrator || $admin->trashed()) {
            throw ValidationException::withMessages([
                'archive' => 'Only an active administrator can manage archived records.',
            ]);
        }
    }

    private function activeAdministratorCount(): int
    {
        return User::query()
            ->where('role', UserRole::Administrator->value)
            ->count();
    }

    private function setArchiveMetadata(object $record, User $admin, string $reason): void
    {
        $reason = trim($reason);
        if ($reason === '') {
            throw ValidationException::withMessages([
                'archive' => 'An archive reason is required.',
            ]);
        }

        $record->archived_by_user_id = $admin->id;
        $record->archive_reason = $reason;
        $record->save();
    }

    private function writeAuditLog(User $admin, string $action, string $target, string $transition): void
    {
        AdminAuditLog::create([
            'admin_user_id' => $admin->id,
            'action' => $action,
            'target' => $target,
            'transition' => $transition,
        ]);
    }
}
