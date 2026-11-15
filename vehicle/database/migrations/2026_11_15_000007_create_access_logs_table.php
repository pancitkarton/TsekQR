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
        Schema::create('access_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained('vehicles')->cascadeOnDelete();
            $table->foreignId('driver_user_id')->nullable()->constrained('users')->noActionOnDelete();
            $table->foreignId('scanned_by_user_id')->constrained('users')->noActionOnDelete();
            $table->string('gate', 50);
            $table->string('event_type', 20); // entry, exit
            $table->string('verification_outcome', 20); // allowed, denied
            $table->string('denial_reason', 255)->nullable();
            $table->timestamp('scanned_at')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('access_logs');
    }
};
