<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicle_renewal_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->noActionOnDelete();
            $table->foreignId('vehicle_id')->constrained('vehicles')->noActionOnDelete();
            $table->string('renewal_reason', 30);
            $table->string('status', 30)->default('pending');
            $table->text('remarks')->nullable();
            $table->foreignId('reviewed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'vehicle_id', 'renewal_reason', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_renewal_applications');
    }
};
