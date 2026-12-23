<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicle_registration_reminders', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('vehicle_registration_id')->constrained('vehicle_registrations')->noActionOnDelete();
            $table->unsignedTinyInteger('days_before_expiry');
            $table->timestamp('queued_at');
            $table->timestamps();
            $table->unique(['vehicle_registration_id', 'days_before_expiry'], 'vehicle_registration_reminders_registration_days_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_registration_reminders');
    }
};
