<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'sqlsrv') {
            Schema::table('vehicles', function (Blueprint $table) {
                $table->dropUnique('vehicles_qr_code_reference_unique');
            });

            DB::statement(
                'CREATE UNIQUE INDEX vehicles_qr_code_reference_unique ON vehicles (qr_code_reference)'
            );

            return;
        }

        // SQL Server unique indexes treat NULL as a value, so an unfiltered
        // unique index allows only one vehicle without an issued QR reference.
        DB::statement(<<<'SQL'
            DECLARE @objectName sysname;
            DECLARE @isUniqueConstraint bit;
            DECLARE @sql nvarchar(max);

            SELECT TOP 1
                @objectName = i.name,
                @isUniqueConstraint = i.is_unique_constraint
            FROM sys.indexes AS i
            INNER JOIN sys.index_columns AS ic
                ON i.object_id = ic.object_id
                AND i.index_id = ic.index_id
            INNER JOIN sys.columns AS c
                ON ic.object_id = c.object_id
                AND ic.column_id = c.column_id
            WHERE i.object_id = OBJECT_ID(N'dbo.vehicles')
              AND i.is_unique = 1
              AND i.is_primary_key = 0
              AND i.has_filter = 0
              AND c.name = N'qr_code_reference';

            IF @objectName IS NOT NULL AND @isUniqueConstraint = 1
            BEGIN
                SET @sql = N'ALTER TABLE dbo.vehicles DROP CONSTRAINT ' + QUOTENAME(@objectName);
                EXEC sp_executesql @sql;
            END
            ELSE IF @objectName IS NOT NULL
            BEGIN
                SET @sql = N'DROP INDEX ' + QUOTENAME(@objectName) + N' ON dbo.vehicles';
                EXEC sp_executesql @sql;
            END;
            SQL);

        DB::statement(
            'CREATE UNIQUE INDEX vehicles_qr_code_reference_unique ON vehicles (qr_code_reference) WHERE qr_code_reference IS NOT NULL'
        );
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'sqlsrv') {
            Schema::table('vehicles', function (Blueprint $table) {
                $table->dropUnique('vehicles_qr_code_reference_unique');
                $table->unique('qr_code_reference');
            });

            return;
        }

        DB::statement('DROP INDEX vehicles_qr_code_reference_unique ON vehicles');
        DB::statement('ALTER TABLE dbo.vehicles ADD CONSTRAINT vehicles_qr_code_reference_unique UNIQUE (qr_code_reference)');
    }
};
