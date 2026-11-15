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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('plate_number', 20)->unique();
            $table->string('vehicle_type', 50);
            $table->string('make', 50);
            $table->string('model', 50);
            $table->string('color', 50);
            $table->string('qr_code_reference', 100)->nullable()->unique();
            $table->string('fsm_status', 30)->default('inactive');
            $table->string('registration_status', 30)->default('pending');
            $table->foreignId('registered_by_user_id')->nullable()->constrained('users')->noActionOnDelete();
            $table->string('or_number', 50)->nullable();
            $table->string('cr_number', 50)->nullable();
            $table->date('or_expiry_date')->nullable();
            $table->date('semester_end_date')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by_user_id')->nullable()->constrained('users')->noActionOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
