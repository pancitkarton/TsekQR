<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() !== 'sqlsrv') {
            Schema::table('users', function (Blueprint $table) {
                $table->dropUnique('users_id_number_unique');
            });

            DB::statement(
                'CREATE UNIQUE INDEX users_id_number_unique ON users (id_number) WHERE id_number IS NOT NULL'
            );

            return;
        }

        // SQL Server may have generated a different physical index name for
        // the original nullable unique constraint. Find it by its column and
        // remove only the unfiltered unique index before creating the fix.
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
            WHERE i.object_id = OBJECT_ID(N'dbo.users')
              AND i.is_unique = 1
              AND i.is_primary_key = 0
              AND i.has_filter = 0
              AND c.name = N'id_number';

            IF @objectName IS NOT NULL AND @isUniqueConstraint = 1
            BEGIN
                SET @sql = N'ALTER TABLE dbo.users DROP CONSTRAINT ' + QUOTENAME(@objectName);
                EXEC sp_executesql @sql;
            END
            ELSE IF @objectName IS NOT NULL
            BEGIN
                SET @sql = N'DROP INDEX ' + QUOTENAME(@objectName) + N' ON dbo.users';
                EXEC sp_executesql @sql;
            END;
            SQL);

        DB::statement(
            'CREATE UNIQUE INDEX users_id_number_unique ON users (id_number) WHERE id_number IS NOT NULL'
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() !== 'sqlsrv') {
            DB::statement('DROP INDEX users_id_number_unique');

            Schema::table('users', function (Blueprint $table) {
                $table->unique('id_number');
            });

            return;
        }

        DB::statement('DROP INDEX users_id_number_unique ON users');

        DB::statement('ALTER TABLE users ADD CONSTRAINT users_id_number_unique UNIQUE (id_number)');
    }
};
