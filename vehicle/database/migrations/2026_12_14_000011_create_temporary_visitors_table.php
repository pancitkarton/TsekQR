<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('temporary_visitors', function (Blueprint $table): void {
            $table->id();
            $table->string('qr_token', 64)->unique();
            $table->string('visitor_name');
            $table->string('visitor_contact')->nullable();
            $table->string('vehicle_plate', 30);
            $table->string('vehicle_type', 50);
            $table->string('vehicle_make')->nullable();
            $table->string('vehicle_model')->nullable();
            $table->string('vehicle_color')->nullable();
            $table->string('owner_name');
            $table->string('owner_contact')->nullable();
            $table->foreignId('issued_by_user_id')->constrained('users')->noActionOnDelete();
            $table->dateTime('valid_from');
            $table->dateTime('expires_at');
            $table->string('status', 20)->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('temporary_visitors');
    }
};
