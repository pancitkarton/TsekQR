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
CREATE OR ALTER VIEW dbo.vw_access_log_details
AS
SELECT
    al.id,
    al.scanned_at,
    al.gate,
    al.event_type,
    al.verification_outcome,
    al.denial_reason,
    al.vehicle_id,
    v.plate_number,
    v.vehicle_type,
    al.driver_user_id,
    driver.name AS driver_name,
    driver.affiliation AS driver_affiliation,
    al.scanned_by_user_id,
    guard.name AS scanned_by_name,
    al.temporary_visitor_id,
    tv.owner_name AS temporary_visitor_name,
    tv.vehicle_plate AS temporary_vehicle_plate
FROM dbo.access_logs AS al
LEFT JOIN dbo.vehicles AS v ON v.id = al.vehicle_id
LEFT JOIN dbo.users AS driver ON driver.id = al.driver_user_id
LEFT JOIN dbo.users AS guard ON guard.id = al.scanned_by_user_id
LEFT JOIN dbo.temporary_visitors AS tv ON tv.id = al.temporary_visitor_id;
SQL);

        DB::unprepared(<<<'SQL'
CREATE OR ALTER VIEW dbo.vw_vehicle_registration_overview
AS
SELECT
    v.id,
    v.plate_number,
    v.vehicle_type,
    v.make,
    v.model,
    v.color,
    v.status AS vehicle_status,
    v.registration_status,
    v.or_expiry_date,
    v.approved_at,
    v.driver_user_id AS owner_id,
    u.name AS owner_name,
    u.email AS owner_email,
    u.affiliation AS owner_affiliation,
    u.account_status AS owner_account_status,
    COUNT(d.id) AS document_count
FROM dbo.vehicles AS v
LEFT JOIN dbo.users AS u ON u.id = v.driver_user_id
LEFT JOIN dbo.documents AS d
    ON d.documentable_id = v.id
    AND d.documentable_type = 'App\Models\Vehicle'
WHERE v.deleted_at IS NULL
GROUP BY
    v.id, v.plate_number, v.vehicle_type, v.make, v.model, v.color,
    v.status, v.registration_status, v.or_expiry_date, v.approved_at,
    v.driver_user_id, u.name, u.email, u.affiliation, u.account_status;
SQL);

        DB::unprepared(<<<'SQL'
CREATE OR ALTER VIEW dbo.vw_violation_summary
AS
SELECT
    vl.id,
    vl.recorded_at,
    vl.incident_gate,
    vl.violation_details,
    vl.status,
    vl.vehicle_id,
    v.plate_number,
    v.vehicle_type,
    vl.offending_user_id,
    offender.name AS offending_user_name,
    vl.reported_by_user_id,
    reporter.name AS reported_by_name,
    vl.temporary_visitor_id,
    tv.owner_name AS temporary_visitor_name,
    tv.vehicle_plate AS temporary_vehicle_plate
FROM dbo.violation_logs AS vl
LEFT JOIN dbo.vehicles AS v ON v.id = vl.vehicle_id
LEFT JOIN dbo.users AS offender ON offender.id = vl.offending_user_id
LEFT JOIN dbo.users AS reporter ON reporter.id = vl.reported_by_user_id
LEFT JOIN dbo.temporary_visitors AS tv ON tv.id = vl.temporary_visitor_id;
SQL);

        DB::unprepared(<<<'SQL'
CREATE OR ALTER VIEW dbo.vw_user_account_overview
AS
SELECT
    u.id,
    u.name,
    u.email,
    u.role,
    u.affiliation,
    u.id_number,
    u.account_status,
    u.driver_status,
    COUNT(v.id) AS vehicle_count,
    SUM(CASE WHEN v.status = 'active' THEN 1 ELSE 0 END) AS active_vehicle_count
FROM dbo.users AS u
LEFT JOIN dbo.vehicles AS v
    ON v.driver_user_id = u.id
    AND v.deleted_at IS NULL
WHERE u.deleted_at IS NULL
GROUP BY
    u.id, u.name, u.email, u.role, u.affiliation, u.id_number,
    u.account_status, u.driver_status;
SQL);

        DB::unprepared(<<<'SQL'
CREATE OR ALTER VIEW dbo.vw_temporary_pass_activity
AS
SELECT
    tv.id,
    tv.qr_token,
    tv.owner_name,
    tv.owner_contact,
    tv.vehicle_plate,
    tv.vehicle_type,
    tv.vehicle_make,
    tv.vehicle_model,
    tv.vehicle_color,
    tv.reason_for_visit,
    tv.valid_from,
    tv.expires_at,
    tv.status,
    tv.issued_by_user_id,
    issuer.name AS issued_by_name,
    MAX(al.scanned_at) AS last_scanned_at,
    MAX(CASE WHEN al.event_type = 'entry' THEN al.scanned_at END) AS last_entry_at,
    MAX(CASE WHEN al.event_type = 'exit' THEN al.scanned_at END) AS last_exit_at
FROM dbo.temporary_visitors AS tv
LEFT JOIN dbo.users AS issuer ON issuer.id = tv.issued_by_user_id
LEFT JOIN dbo.access_logs AS al ON al.temporary_visitor_id = tv.id
GROUP BY
    tv.id, tv.qr_token, tv.owner_name, tv.owner_contact, tv.vehicle_plate,
    tv.vehicle_type, tv.vehicle_make, tv.vehicle_model, tv.vehicle_color,
    tv.reason_for_visit, tv.valid_from, tv.expires_at, tv.status,
    tv.issued_by_user_id, issuer.name;
SQL);

        DB::unprepared(<<<'SQL'
CREATE OR ALTER PROCEDURE dbo.usp_GetAccessLogReport
    @FromDate datetime2 = NULL,
    @ToDate datetime2 = NULL
AS
BEGIN
    SET NOCOUNT ON;

    SELECT *
    FROM dbo.vw_access_log_details
    WHERE (@FromDate IS NULL OR scanned_at >= @FromDate)
      AND (@ToDate IS NULL OR scanned_at < DATEADD(day, 1, CAST(@ToDate AS date)))
    ORDER BY scanned_at DESC;
END;
SQL);

        DB::unprepared(<<<'SQL'
CREATE OR ALTER PROCEDURE dbo.usp_GetVehicleRegistrationReport
    @RegistrationStatus nvarchar(30) = NULL,
    @VehicleStatus nvarchar(30) = NULL
AS
BEGIN
    SET NOCOUNT ON;

    SELECT *
    FROM dbo.vw_vehicle_registration_overview
    WHERE (@RegistrationStatus IS NULL OR registration_status = @RegistrationStatus)
      AND (@VehicleStatus IS NULL OR vehicle_status = @VehicleStatus)
    ORDER BY owner_name, plate_number;
END;
SQL);

        DB::unprepared(<<<'SQL'
CREATE OR ALTER PROCEDURE dbo.usp_GetViolationReport
    @FromDate datetime2 = NULL,
    @ToDate datetime2 = NULL,
    @Status nvarchar(30) = NULL
AS
BEGIN
    SET NOCOUNT ON;

    SELECT *
    FROM dbo.vw_violation_summary
    WHERE (@FromDate IS NULL OR recorded_at >= @FromDate)
      AND (@ToDate IS NULL OR recorded_at < DATEADD(day, 1, CAST(@ToDate AS date)))
      AND (@Status IS NULL OR status = @Status)
    ORDER BY recorded_at DESC;
END;
SQL);

        DB::unprepared(<<<'SQL'
CREATE OR ALTER PROCEDURE dbo.usp_GetDashboardSummary
AS
BEGIN
    SET NOCOUNT ON;

    SELECT
        (SELECT COUNT(*) FROM dbo.users WHERE deleted_at IS NULL) AS total_users,
        (SELECT COUNT(*) FROM dbo.vehicles WHERE deleted_at IS NULL) AS total_vehicles,
        (SELECT COUNT(*) FROM dbo.vehicles WHERE deleted_at IS NULL AND status = 'active') AS active_vehicles,
        (SELECT COUNT(*) FROM dbo.vehicles WHERE deleted_at IS NULL AND registration_status = 'pending') AS pending_vehicles,
        (SELECT COUNT(*) FROM dbo.access_logs) AS total_access_logs,
        (SELECT COUNT(*) FROM dbo.violation_logs WHERE status IN ('reported', 'under_review', 'confirmed')) AS open_violations;
END;
SQL);

        DB::unprepared(<<<'SQL'
CREATE OR ALTER PROCEDURE dbo.usp_GetTemporaryVisitorReport
    @Status nvarchar(30) = NULL
AS
BEGIN
    SET NOCOUNT ON;

    SELECT *
    FROM dbo.vw_temporary_pass_activity
    WHERE @Status IS NULL OR status = @Status
    ORDER BY id DESC;
END;
SQL);
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'sqlsrv') {
            return;
        }

        foreach ([
            'usp_GetTemporaryVisitorReport',
            'usp_GetDashboardSummary',
            'usp_GetViolationReport',
            'usp_GetVehicleRegistrationReport',
            'usp_GetAccessLogReport',
        ] as $procedure) {
            DB::unprepared("DROP PROCEDURE IF EXISTS dbo.{$procedure};");
        }

        foreach ([
            'vw_temporary_pass_activity',
            'vw_user_account_overview',
            'vw_violation_summary',
            'vw_vehicle_registration_overview',
            'vw_access_log_details',
        ] as $view) {
            DB::unprepared("DROP VIEW IF EXISTS dbo.{$view};");
        }
    }
};
