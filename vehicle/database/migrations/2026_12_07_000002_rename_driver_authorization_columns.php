<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->renameExistingColumns([
            'main_driver_status' => 'registered_driver_status',
            'main_driver_is_active' => 'registered_driver_is_active',
            'main_driver_start_date' => 'registered_driver_start_date',
            'main_driver_end_date' => 'registered_driver_end_date',
        ]);
    }

    public function down(): void
    {
        $this->renameExistingColumns([
            'registered_driver_status' => 'main_driver_status',
            'registered_driver_is_active' => 'main_driver_is_active',
            'registered_driver_start_date' => 'main_driver_start_date',
            'registered_driver_end_date' => 'main_driver_end_date',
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
