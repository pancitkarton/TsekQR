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

        DB::unprepared(<<<'SQL'
CREATE OR ALTER PROCEDURE dbo.usp_ExtendVehicleRegistrationValidity
    @VehicleId bigint,
    @ValidUntil date
AS
BEGIN
    SET NOCOUNT ON;
    SET XACT_ABORT ON;

    UPDATE dbo.vehicles
    SET semester_end_date = @ValidUntil,
        updated_at = SYSDATETIME()
    WHERE id = @VehicleId AND deleted_at IS NULL;

    IF @@ROWCOUNT <> 1
        THROW 51003, 'Vehicle for validity extension was not found.', 1;
END;
SQL);

        DB::unprepared(<<<'SQL'
CREATE OR ALTER PROCEDURE dbo.usp_ApproveInitialVehicleRegistration
    @VehicleId bigint,
    @OrExpiryDate date,
    @ValidUntil date,
    @ApprovedByUserId bigint,
    @ApprovedAt datetime2
AS
BEGIN
    SET NOCOUNT ON;
    SET XACT_ABORT ON;

    UPDATE dbo.vehicles
    SET registration_status = 'approved',
        status = 'active',
        driver_authorization_status = 'active',
        driver_authorization_active = 1,
        driver_authorized_from = CONVERT(date, @ApprovedAt),
        or_expiry_date = @OrExpiryDate,
        semester_end_date = @ValidUntil,
        approved_by_user_id = @ApprovedByUserId,
        approved_at = @ApprovedAt,
        updated_at = @ApprovedAt
    WHERE id = @VehicleId AND deleted_at IS NULL;

    IF @@ROWCOUNT <> 1
        THROW 51002, 'Vehicle for initial registration approval was not found.', 1;
END;
SQL);
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlsrv') {
            DB::unprepared('DROP PROCEDURE IF EXISTS dbo.usp_ExtendVehicleRegistrationValidity;');
            DB::unprepared('DROP PROCEDURE IF EXISTS dbo.usp_ApproveInitialVehicleRegistration;');
            DB::unprepared('DROP PROCEDURE IF EXISTS dbo.usp_ApproveVehicleRenewal;');
        }
    }
};
