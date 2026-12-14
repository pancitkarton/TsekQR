<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('temporary_visitors', function (Blueprint $table): void {
            $table->string('reason_for_visit')->nullable()->after('owner_contact');
        });
    }

    public function down(): void
    {
        Schema::table('temporary_visitors', function (Blueprint $table): void {
            $table->dropColumn('reason_for_visit');
        });
    }
};
