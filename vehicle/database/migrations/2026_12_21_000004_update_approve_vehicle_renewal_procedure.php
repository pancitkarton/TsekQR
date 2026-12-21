<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'sqlsrv') {
            return;
        }

        DB::unprepared(<<<'SQL'
CREATE OR ALTER PROCEDURE dbo.usp_ApproveVehicleRenewal
    @VehicleId bigint,
    @OrNumber nvarchar(50),
    @OrExpiryDate date,
    @ValidUntil date,
    @ReviewedByUserId bigint
AS
BEGIN
    SET NOCOUNT ON;
    SET XACT_ABORT ON;

    UPDATE dbo.vehicles
    SET or_number = @OrNumber,
        or_expiry_date = @OrExpiryDate,
        semester_end_date = @ValidUntil,
        approved_by_user_id = @ReviewedByUserId,
        approved_at = SYSDATETIME(),
        updated_at = SYSDATETIME()
    WHERE id = @VehicleId AND deleted_at IS NULL;

    IF @@ROWCOUNT <> 1
        THROW 51001, 'Vehicle for renewal approval was not found.', 1;
END;
SQL);
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'sqlsrv') {
            return;
        }

        DB::unprepared(<<<'SQL'
CREATE OR ALTER PROCEDURE dbo.usp_ApproveVehicleRenewal
    @VehicleId bigint,
    @OrExpiryDate date,
    @ValidUntil date,
    @ReviewedByUserId bigint
AS
BEGIN
    SET NOCOUNT ON;
    SET XACT_ABORT ON;

    UPDATE dbo.vehicles
    SET or_expiry_date = @OrExpiryDate,
        semester_end_date = @ValidUntil,
        approved_by_user_id = @ReviewedByUserId,
        approved_at = SYSDATETIME(),
        updated_at = SYSDATETIME()
    WHERE id = @VehicleId AND deleted_at IS NULL;

    IF @@ROWCOUNT <> 1
        THROW 51001, 'Vehicle for renewal approval was not found.', 1;
END;
SQL);
    }
};
