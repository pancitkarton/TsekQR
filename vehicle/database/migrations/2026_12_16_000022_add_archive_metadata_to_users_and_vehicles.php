<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->foreignId('archived_by_user_id')
                ->nullable()
                ->after('deleted_at')
                ->constrained('users')
                ->nullOnDelete();
            $table->text('archive_reason')->nullable()->after('archived_by_user_id');
        });

        Schema::table('vehicles', function (Blueprint $table): void {
            $table->foreignId('archived_by_user_id')
                ->nullable()
                ->after('deleted_at')
                ->constrained('users')
                ->nullOnDelete();
            $table->text('archive_reason')->nullable()->after('archived_by_user_id');
        });
    }

    public function down(): void
    {
        Schema::table('vehicles', function (Blueprint $table): void {
            $table->dropForeign(['archived_by_user_id']);
            $table->dropColumn(['archived_by_user_id', 'archive_reason']);
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->dropForeign(['archived_by_user_id']);
            $table->dropColumn(['archived_by_user_id', 'archive_reason']);
        });
    }
};
