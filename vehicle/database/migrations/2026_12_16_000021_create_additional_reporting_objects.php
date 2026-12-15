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
CREATE OR ALTER VIEW dbo.vw_vehicle_expiration_alerts
AS
SELECT
    v.id,
    v.plate_number,
    v.vehicle_type,
    v.make,
    v.model,
    v.status,
    v.registration_status,
    v.or_expiry_date,
    DATEDIFF(day, CAST(GETDATE() AS date), v.or_expiry_date) AS days_until_expiry,
    u.id AS driver_user_id,
    u.name AS driver_name,
    u.email AS driver_email
FROM dbo.vehicles AS v
INNER JOIN dbo.users AS u ON u.id = v.driver_user_id
WHERE v.or_expiry_date IS NOT NULL;
SQL);

        DB::unprepared(<<<'SQL'
CREATE OR ALTER VIEW dbo.vw_audit_trail_details
AS
SELECT
    a.id,
    a.admin_user_id,
    u.name AS admin_name,
    u.email AS admin_email,
    a.action,
    a.target,
    a.transition,
    a.created_at
FROM dbo.admin_audit_logs AS a
INNER JOIN dbo.users AS u ON u.id = a.admin_user_id;
SQL);

        DB::unprepared(<<<'SQL'
CREATE OR ALTER VIEW dbo.vw_daily_gate_activity
AS
SELECT
    CAST(scanned_at AS date) AS activity_date,
    event_type,
    verification_outcome,
    COUNT_BIG(*) AS total_events
FROM dbo.access_logs
GROUP BY CAST(scanned_at AS date), event_type, verification_outcome;
SQL);

        DB::unprepared(<<<'SQL'
CREATE OR ALTER PROCEDURE dbo.usp_GetVehicleExpirationReport
    @DaysAhead int = 30
AS
BEGIN
    SET NOCOUNT ON;

    SELECT *
    FROM dbo.vw_vehicle_expiration_alerts
    WHERE or_expiry_date BETWEEN CAST(GETDATE() AS date)
        AND DATEADD(day, @DaysAhead, CAST(GETDATE() AS date))
    ORDER BY or_expiry_date ASC, plate_number ASC;
END;
SQL);

        DB::unprepared(<<<'SQL'
CREATE OR ALTER PROCEDURE dbo.usp_GetAuditTrailReport
    @FromDate date = NULL,
    @ToDate date = NULL
AS
BEGIN
    SET NOCOUNT ON;

    SELECT *
    FROM dbo.vw_audit_trail_details
    WHERE (@FromDate IS NULL OR CAST(created_at AS date) >= @FromDate)
      AND (@ToDate IS NULL OR CAST(created_at AS date) <= @ToDate)
    ORDER BY created_at DESC, id DESC;
END;
SQL);

        DB::unprepared(<<<'SQL'
CREATE OR ALTER PROCEDURE dbo.usp_GetDailyGateActivity
    @FromDate date = NULL,
    @ToDate date = NULL
AS
BEGIN
    SET NOCOUNT ON;

    SELECT *
    FROM dbo.vw_daily_gate_activity
    WHERE (@FromDate IS NULL OR activity_date >= @FromDate)
      AND (@ToDate IS NULL OR activity_date <= @ToDate)
    ORDER BY activity_date DESC, event_type ASC, verification_outcome ASC;
END;
SQL);
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'sqlsrv') {
            return;
        }

        DB::unprepared('DROP PROCEDURE IF EXISTS dbo.usp_GetDailyGateActivity;');
        DB::unprepared('DROP PROCEDURE IF EXISTS dbo.usp_GetAuditTrailReport;');
        DB::unprepared('DROP PROCEDURE IF EXISTS dbo.usp_GetVehicleExpirationReport;');
        DB::unprepared('DROP VIEW IF EXISTS dbo.vw_daily_gate_activity;');
        DB::unprepared('DROP VIEW IF EXISTS dbo.vw_audit_trail_details;');
        DB::unprepared('DROP VIEW IF EXISTS dbo.vw_vehicle_expiration_alerts;');
    }
};
