<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'sqlsrv') {
            return;
        }

        DB::transaction(function (): void {
            $archivedDisabledCount = (int) DB::table('users')
                ->where('account_status', 'disabled')
                ->whereNotNull('deleted_at')
                ->whereNotNull('archived_by_user_id')
                ->count();

            if ($archivedDisabledCount > 1) {
                throw new RuntimeException(
                    'Expected at most one archived disabled account to convert, found '.$archivedDisabledCount.'.'
                );
            }

            $disabledCount = (int) DB::table('users')
                ->where('account_status', 'disabled')
                ->count();

            if ($disabledCount !== $archivedDisabledCount) {
                throw new RuntimeException(
                    'Found disabled accounts that are not archived. No account status was changed.'
                );
            }

            $converted = $archivedDisabledCount === 1
                ? DB::table('users')
                    ->where('account_status', 'disabled')
                    ->whereNotNull('deleted_at')
                    ->whereNotNull('archived_by_user_id')
                    ->select('id')
                    ->first()
                : null;

            if (! Schema::hasTable('account_status_migration_tracking')) {
                Schema::create('account_status_migration_tracking', function (Blueprint $table): void {
                    $table->string('migration_name', 255)->primary();
                    $table->unsignedBigInteger('converted_user_id')->nullable();
                    $table->timestamps();
                });
            }

            $migrationName = '2026_12_19_000002_extend_users_account_status_check';
            DB::table('account_status_migration_tracking')->updateOrInsert(
                ['migration_name' => $migrationName],
                [
                    'converted_user_id' => $converted?->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            );

            DB::unprepared(
                "IF OBJECT_ID(N'dbo.users_account_status_check', N'C') IS NOT NULL
                 BEGIN
                     ALTER TABLE dbo.users DROP CONSTRAINT users_account_status_check;
                 END;"
            );

            if ($converted) {
                DB::table('users')
                    ->where('id', $converted->id)
                    ->update(['account_status' => 'inactive']);
            }

            DB::unprepared(
                "IF OBJECT_ID(N'dbo.users_account_status_check', N'C') IS NOT NULL
                 BEGIN
                     ALTER TABLE dbo.users DROP CONSTRAINT users_account_status_check;
                 END;
                 ALTER TABLE dbo.users
                 ADD CONSTRAINT users_account_status_check
                 CHECK ([account_status] IN ('pending', 'active', 'inactive'));"
            );
        });
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'sqlsrv') {
            return;
        }

        DB::transaction(function (): void {
            $migrationName = '2026_12_19_000002_extend_users_account_status_check';
            $tracking = DB::table('account_status_migration_tracking')
                ->where('migration_name', $migrationName)
                ->first();

            if (! $tracking) {
                throw new RuntimeException(
                    'Rollback stopped: migration tracking record is missing; no account status or constraint was changed.'
                );
            }

            $account = $tracking->converted_user_id
                ? DB::table('users')->where('id', $tracking->converted_user_id)->first()
                : null;

            if ($tracking->converted_user_id && ! $account) {
                throw new RuntimeException(
                    'Rollback stopped: converted user ID '.$tracking->converted_user_id
                    .' no longer exists; no unrelated account was changed.'
                );
            }

            if ($account && $account->account_status === 'inactive') {
                if (! $account->deleted_at || ! $account->archived_by_user_id) {
                    throw new RuntimeException(
                        'Rollback stopped: converted user ID '.$tracking->converted_user_id
                        .' is inactive but is no longer archived; no unrelated account was changed.'
                    );
                }
            } elseif ($account && $account->account_status !== 'disabled') {
                throw new RuntimeException(
                    'Rollback stopped: converted user ID '.$tracking->converted_user_id
                    .' was not left in the migration-converted inactive state.'
                );
            }

            DB::unprepared(
                "IF OBJECT_ID(N'dbo.users_account_status_check', N'C') IS NOT NULL
                 BEGIN
                     ALTER TABLE dbo.users DROP CONSTRAINT users_account_status_check;
                 END;"
            );

            if ($account && $account->account_status === 'inactive') {
                DB::table('users')
                    ->where('id', $tracking->converted_user_id)
                    ->update(['account_status' => 'disabled']);
            }

            DB::unprepared(
                "ALTER TABLE dbo.users
                 ADD CONSTRAINT users_account_status_check
                 CHECK ([account_status] IN ('pending', 'active', 'disabled'));"
            );

            DB::table('account_status_migration_tracking')
                ->where('migration_name', $migrationName)
                ->delete();

            if (DB::table('account_status_migration_tracking')->count() === 0) {
                Schema::drop('account_status_migration_tracking');
            }
        });
    }
};
