<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('temporary_visitors', function (Blueprint $table): void {
            foreach (['visitor_name', 'visitor_contact'] as $column) {
                if (Schema::hasColumn('temporary_visitors', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('temporary_visitors', function (Blueprint $table): void {
            $table->string('visitor_name')->nullable();
            $table->string('visitor_contact')->nullable();
        });
    }
};
