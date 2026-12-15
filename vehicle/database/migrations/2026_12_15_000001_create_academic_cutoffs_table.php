<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_cutoffs', function (Blueprint $table): void {
            $table->id();
            $table->date('semester_cutoff')->nullable();
            $table->date('school_year_cutoff')->nullable();
            $table->foreignId('set_by_user_id')
                ->nullable()
                ->constrained('users')
                ->noActionOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_cutoffs');
    }
};
