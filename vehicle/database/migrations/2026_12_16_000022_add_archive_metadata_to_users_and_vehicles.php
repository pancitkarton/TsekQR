
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['users', 'vehicles'] as $tableName) {
            if (! Schema::hasColumn($tableName, 'archived_by_user_id')) {
                Schema::table($tableName, function (Blueprint $table): void {
                    $table->foreignId('archived_by_user_id')
                        ->nullable()
                        ->after('deleted_at')
                        ->constrained('users')
                        ->noActionOnDelete();
                });
            }

            if (! Schema::hasColumn($tableName, 'archive_reason')) {
                Schema::table($tableName, function (Blueprint $table): void {
                    $table->text('archive_reason')
                        ->nullable()
                        ->after('archived_by_user_id');
                });
            }
        }
    }

    public function down(): void
    {
        // Preserve archive metadata that may have existed before this migration.
    }
};
