<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('access_logs', function (Blueprint $table): void {
            $table->unsignedBigInteger('temporary_visitor_id')->nullable()->after('vehicle_id');
            $table->foreign('temporary_visitor_id')->references('id')->on('temporary_visitors')->noActionOnDelete();
        });

        Schema::table('access_logs', function (Blueprint $table): void {
            $table->foreignId('vehicle_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('access_logs', function (Blueprint $table): void {
            $table->dropForeign(['temporary_visitor_id']);
            $table->dropColumn('temporary_visitor_id');
            $table->foreignId('vehicle_id')->nullable(false)->change();
        });
    }
};
