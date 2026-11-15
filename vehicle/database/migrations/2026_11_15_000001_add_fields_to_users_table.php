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
        Schema::table('users', function (Blueprint $table) {
            $table->string('first_name', 100)->nullable()->after('name');
            $table->string('last_name', 100)->nullable()->after('first_name');
            $table->string('role', 30)->default('user')->after('password');
            $table->string('affiliation', 50)->nullable()->after('role');
            $table->string('id_number', 50)->nullable()->unique()->after('affiliation');
            $table->string('license_number', 50)->nullable()->after('id_number');
            $table->string('photo_path', 255)->nullable()->after('license_number');
            $table->string('account_status', 30)->default('active')->after('photo_path');
            $table->string('driver_fsm_status', 30)->default('active')->after('account_status');
            $table->string('address', 255)->nullable()->after('driver_fsm_status');
            $table->softDeletes()->after('updated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropColumn([
                'first_name',
                'last_name',
                'role',
                'affiliation',
                'id_number',
                'license_number',
                'photo_path',
                'account_status',
                'driver_fsm_status',
                'address',
            ]);
        });
    }
};
