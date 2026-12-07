<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->renameExistingColumns([
            'registered_by_user_id' => 'driver_user_id',
            'registered_driver_status' => 'driver_authorization_status',
            'registered_driver_is_active' => 'driver_authorization_active',
            'registered_driver_start_date' => 'driver_authorized_from',
            'registered_driver_end_date' => 'driver_authorized_until',
        ]);
    }

    public function down(): void
    {
        $this->renameExistingColumns([
            'driver_user_id' => 'registered_by_user_id',
            'driver_authorization_status' => 'registered_driver_status',
            'driver_authorization_active' => 'registered_driver_is_active',
            'driver_authorized_from' => 'registered_driver_start_date',
            'driver_authorized_until' => 'registered_driver_end_date',
        ]);
    }

    /** @param array<string, string> $columnMap */
    private function renameExistingColumns(array $columnMap): void
    {
        foreach ($columnMap as $oldName => $newName) {
            if (! Schema::hasColumn('vehicles', $oldName) || Schema::hasColumn('vehicles', $newName)) {
                continue;
            }

            Schema::table('vehicles', function (Blueprint $table) use ($oldName, $newName): void {
                $table->renameColumn($oldName, $newName);
            });
        }
    }
};
