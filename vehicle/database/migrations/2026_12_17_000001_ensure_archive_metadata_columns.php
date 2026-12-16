<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ensure archive metadata exists even if an earlier migration was marked
     * as complete before the SQL Server columns were actually created.
     */
    public function up(): void
    {
        foreach (['users', 'vehicles'] as $tableName) {
            if (! Schema::hasColumn($tableName, 'archived_by_user_id')) {
                Schema::table($tableName, function (Blueprint $table): void {
                    $table->foreignId('archived_by_user_id')
                        ->nullable()
                        ->constrained('users');
                });
            }

            if (! Schema::hasColumn($tableName, 'archive_reason')) {
                Schema::table($tableName, function (Blueprint $table): void {
                    $table->text('archive_reason')->nullable();
                });
            }
        }
    }

    /**
     * Keep archive metadata on rollback rather than risk deleting saved
     * reasons or attribution from existing archived records.
     */
    public function down(): void
    {
        // Intentionally preserve the archive metadata columns.
    }
};
