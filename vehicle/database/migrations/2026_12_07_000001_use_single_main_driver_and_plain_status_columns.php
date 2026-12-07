<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->string('main_driver_status', 30)->default('pending');
            $table->boolean('main_driver_is_active')->default(false);
            $table->date('main_driver_start_date')->nullable();
            $table->date('main_driver_end_date')->nullable();
        });

        // The registered user is now the single main driver. Copy that user's
        // former association details, if present, before removing the old links.
        DB::table('vehicles')->orderBy('id')->chunkById(200, function ($vehicles): void {
            foreach ($vehicles as $vehicle) {
                $association = $vehicle->registered_by_user_id
                    ? DB::table('vehicle_drivers')
                        ->where('vehicle_id', $vehicle->id)
                        ->where('user_id', $vehicle->registered_by_user_id)
                        ->first()
                    : null;

                $registrationApproved = $vehicle->registration_status === 'approved';

                DB::table('vehicles')->where('id', $vehicle->id)->update([
                    'main_driver_status' => $association?->association_status
                        ?? ($registrationApproved ? 'active' : 'pending'),
                    'main_driver_is_active' => $association
                        ? (bool) $association->is_active
                        : $registrationApproved,
                    'main_driver_start_date' => $association?->start_date,
                    'main_driver_end_date' => $association?->end_date ?? $vehicle->semester_end_date,
                ]);
            }
        });

        Schema::dropIfExists('vehicle_drivers');

        Schema::table('vehicles', function (Blueprint $table) {
            $table->renameColumn('fsm_status', 'status');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('driver_fsm_status', 'driver_status');
        });
    }

    public function down(): void
    {
        // Rollback can reconstruct the one retained main-driver link per
        // vehicle, but cannot restore additional links removed by this change.
        Schema::create('vehicle_drivers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained('vehicles')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->noActionOnDelete();
            $table->string('driver_role', 50)->default('Authorized Driver');
            $table->string('association_status', 30)->default('active');
            $table->boolean('is_active')->default(true);
            $table->foreignId('approved_by_user_id')->nullable()->constrained('users')->noActionOnDelete();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->timestamps();
            $table->unique(['vehicle_id', 'user_id']);
        });

        DB::table('vehicles')
            ->whereNotNull('registered_by_user_id')
            ->orderBy('id')
            ->chunkById(200, function ($vehicles): void {
                foreach ($vehicles as $vehicle) {
                    DB::table('vehicle_drivers')->insert([
                        'vehicle_id' => $vehicle->id,
                        'user_id' => $vehicle->registered_by_user_id,
                        'driver_role' => 'Main Driver',
                        'association_status' => $vehicle->main_driver_status,
                        'is_active' => $vehicle->main_driver_is_active,
                        'start_date' => $vehicle->main_driver_start_date,
                        'end_date' => $vehicle->main_driver_end_date,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            });

        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('driver_status', 'driver_fsm_status');
        });

        Schema::table('vehicles', function (Blueprint $table) {
            $table->renameColumn('status', 'fsm_status');
            $table->dropColumn([
                'main_driver_status',
                'main_driver_is_active',
                'main_driver_start_date',
                'main_driver_end_date',
            ]);
        });
    }
};
