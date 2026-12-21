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

        $checks = [
            'users_role_check' => "ALTER TABLE dbo.users ADD CONSTRAINT users_role_check CHECK ([role] IN ('admin', 'security', 'user'))",
            'users_affiliation_check' => "ALTER TABLE dbo.users ADD CONSTRAINT users_affiliation_check CHECK ([affiliation] IS NULL OR [affiliation] IN ('student', 'faculty', 'staff'))",
            'users_account_status_check' => "ALTER TABLE dbo.users ADD CONSTRAINT users_account_status_check CHECK ([account_status] IN ('pending', 'active', 'inactive'))",
            'users_driver_status_check' => "ALTER TABLE dbo.users ADD CONSTRAINT users_driver_status_check CHECK ([driver_status] IN ('active', 'inactive', 'suspended'))",
            'vehicles_status_check' => "ALTER TABLE dbo.vehicles ADD CONSTRAINT vehicles_status_check CHECK ([status] IN ('active', 'inactive'))",
            'vehicles_registration_status_check' => "ALTER TABLE dbo.vehicles ADD CONSTRAINT vehicles_registration_status_check CHECK ([registration_status] IN ('pending', 'approved', 'rejected'))",
            'access_logs_event_type_check' => "ALTER TABLE dbo.access_logs ADD CONSTRAINT access_logs_event_type_check CHECK ([event_type] IN ('entry', 'exit'))",
            'access_logs_outcome_check' => "ALTER TABLE dbo.access_logs ADD CONSTRAINT access_logs_outcome_check CHECK ([verification_outcome] IN ('allowed', 'denied'))",
            'violation_logs_status_check' => "ALTER TABLE dbo.violation_logs ADD CONSTRAINT violation_logs_status_check CHECK ([status] IN ('reported', 'under_review', 'confirmed', 'dismissed'))",
        ];

        foreach ($checks as $name => $statement) {
            DB::statement("IF NOT EXISTS (SELECT 1 FROM sys.check_constraints WHERE name = N'{$name}') BEGIN {$statement}; END");
        }

        DB::unprepared(<<<'SQL'
CREATE OR ALTER VIEW dbo.vw_vehicle_registration_overview
AS
SELECT
    v.id AS vehicle_id,
    v.plate_number,
    v.vehicle_type,
    v.make,
    v.model,
    v.color,
    v.status AS vehicle_status,
    v.registration_status,
    v.or_expiry_date,
    u.id AS owner_id,
    u.name AS owner_name,
    u.email AS owner_email,
    u.affiliation,
    u.account_status,
    u.driver_status
FROM dbo.vehicles AS v
LEFT JOIN dbo.users AS u ON u.id = v.driver_user_id
WHERE v.deleted_at IS NULL;
SQL);

        DB::unprepared(<<<'SQL'
CREATE OR ALTER VIEW dbo.vw_violation_summary
AS
SELECT
    vl.id AS violation_id,
    vl.recorded_at,
    vl.status,
    vl.violation_details,
    v.plate_number,
    COALESCE(driver_user.name, visitor.owner_name, 'Temporary pass holder') AS owner_name,
    reporter.name AS reported_by
FROM dbo.violation_logs AS vl
LEFT JOIN dbo.vehicles AS v ON v.id = vl.vehicle_id
LEFT JOIN dbo.users AS driver_user ON driver_user.id = vl.offending_user_id
LEFT JOIN dbo.temporary_visitors AS visitor ON visitor.id = vl.temporary_visitor_id
LEFT JOIN dbo.users AS reporter ON reporter.id = vl.reported_by_user_id;
SQL);

        DB::unprepared(<<<'SQL'
CREATE OR ALTER PROCEDURE dbo.usp_GetVehicleRegistrationReport
    @RegistrationStatus nvarchar(30) = NULL
AS
BEGIN
    SET NOCOUNT ON;

    SELECT *
    FROM dbo.vw_vehicle_registration_overview
    WHERE @RegistrationStatus IS NULL
       OR registration_status = @RegistrationStatus
    ORDER BY plate_number;
END;
SQL);

        DB::unprepared(<<<'SQL'
CREATE OR ALTER PROCEDURE dbo.usp_GetViolationReport
    @ViolationStatus nvarchar(30) = NULL
AS
BEGIN
    SET NOCOUNT ON;

    SELECT *
    FROM dbo.vw_violation_summary
    WHERE @ViolationStatus IS NULL
       OR status = @ViolationStatus
    ORDER BY recorded_at DESC;
END;
SQL);
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'sqlsrv') {
            return;
        }

        DB::unprepared("IF OBJECT_ID(N'dbo.usp_GetViolationReport', N'P') IS NOT NULL DROP PROCEDURE dbo.usp_GetViolationReport;");
        DB::unprepared("IF OBJECT_ID(N'dbo.usp_GetVehicleRegistrationReport', N'P') IS NOT NULL DROP PROCEDURE dbo.usp_GetVehicleRegistrationReport;");
        DB::unprepared("IF OBJECT_ID(N'dbo.vw_violation_summary', N'V') IS NOT NULL DROP VIEW dbo.vw_violation_summary;");
        DB::unprepared("IF OBJECT_ID(N'dbo.vw_vehicle_registration_overview', N'V') IS NOT NULL DROP VIEW dbo.vw_vehicle_registration_overview;");

        foreach ([
            'users_role_check' => 'users',
            'users_affiliation_check' => 'users',
            'users_account_status_check' => 'users',
            'users_driver_status_check' => 'users',
            'vehicles_status_check' => 'vehicles',
            'vehicles_registration_status_check' => 'vehicles',
            'access_logs_event_type_check' => 'access_logs',
            'access_logs_outcome_check' => 'access_logs',
            'violation_logs_status_check' => 'violation_logs',
        ] as $constraint => $table) {
            DB::statement("IF EXISTS (SELECT 1 FROM sys.check_constraints WHERE name = N'{$constraint}') ALTER TABLE dbo.{$table} DROP CONSTRAINT {$constraint}");
        }
    }
};
