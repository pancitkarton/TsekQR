<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicle_registrations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('vehicle_id')->constrained('vehicles')->noActionOnDelete();
            $table->string('term_label', 100);
            $table->string('or_number', 50)->nullable();
            $table->date('or_expiry_date')->nullable();
            $table->date('valid_until')->nullable();
            $table->string('status', 30)->default('pending');
            $table->timestamp('submitted_at')->useCurrent();
            $table->foreignId('reviewed_by_user_id')->nullable()->constrained('users')->noActionOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();

            $table->index(['vehicle_id', 'status', 'submitted_at'], 'vehicle_registrations_vehicle_status_submitted_idx');
            $table->index(['status', 'submitted_at'], 'vehicle_registrations_status_submitted_idx');
        });

        $this->backfillApprovedRegistrations();
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_registrations');
    }

    private function backfillApprovedRegistrations(): void
    {
        $cutoff = DB::table('academic_cutoffs')->orderByDesc('id')->first();

        DB::table('vehicles')
            ->whereNull('deleted_at')
            ->where('registration_status', 'approved')
            ->orderBy('id')
            ->get()
            ->each(function (object $vehicle) use ($cutoff): void {
                $affiliation = DB::table('users')
                    ->where('id', $vehicle->driver_user_id)
                    ->value('affiliation');

                $validUntil = $vehicle->semester_end_date;
                if ($validUntil === null && $cutoff !== null) {
                    $validUntil = match ($affiliation) {
                        'student' => $cutoff->semester_cutoff ?? null,
                        'faculty', 'staff' => $cutoff->school_year_cutoff ?? null,
                        default => null,
                    };
                }

                DB::table('vehicle_registrations')->insert([
                    'vehicle_id' => $vehicle->id,
                    'term_label' => 'Initial registration (backfilled)',
                    'or_number' => $vehicle->or_number ?? null,
                    'or_expiry_date' => $vehicle->or_expiry_date ?? null,
                    'valid_until' => $validUntil,
                    'status' => 'approved',
                    'submitted_at' => $vehicle->created_at ?? now(),
                    'reviewed_by_user_id' => $vehicle->approved_by_user_id ?? null,
                    'reviewed_at' => $vehicle->approved_at ?? null,
                    'rejection_reason' => null,
                    'created_at' => $vehicle->created_at ?? now(),
                    'updated_at' => $vehicle->updated_at ?? now(),
                ]);
            });
    }
};
