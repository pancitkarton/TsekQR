<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('violation_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->nullable()->constrained('vehicles')->noActionOnDelete();
            $table->foreignId('offending_user_id')->nullable()->constrained('users')->noActionOnDelete();
            $table->foreignId('reported_by_user_id')->constrained('users')->noActionOnDelete();
            $table->string('incident_gate', 50)->nullable();
            $table->text('violation_details');
            $table->string('status', 30)->default('reported'); // reported, under_review, confirmed, dismissed
            $table->timestamp('recorded_at')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('violation_logs');
    }
};
