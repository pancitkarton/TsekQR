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
        Schema::create('violation_decisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('violation_log_id')->constrained('violation_logs')->cascadeOnDelete();
            $table->foreignId('decided_by_user_id')->constrained('users')->noActionOnDelete();
            $table->string('decision', 30); // confirmed, dismissed
            $table->string('resulting_driver_status', 30)->nullable(); // e.g. suspended, inactive
            $table->text('penalty_details')->nullable();
            $table->date('suspension_start_date')->nullable();
            $table->date('suspension_end_date')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamp('decided_at')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('violation_decisions');
    }
};
