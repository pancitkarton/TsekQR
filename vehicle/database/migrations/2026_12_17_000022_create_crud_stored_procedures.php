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
CREATE OR ALTER PROCEDURE dbo.usp_CreateUser
    @Name nvarchar(255),
    @FirstName nvarchar(100) = NULL,
    @LastName nvarchar(100) = NULL,
    @Email nvarchar(255),
    @Password nvarchar(255),
    @Role nvarchar(30) = 'user',
    @Affiliation nvarchar(50) = NULL,
    @IdNumber nvarchar(50) = NULL,
    @AccountStatus nvarchar(30) = 'pending',
    @DriverStatus nvarchar(30) = 'inactive'
AS
BEGIN
    SET NOCOUNT ON;
    INSERT INTO dbo.users (name, first_name, last_name, email, password, role, affiliation, id_number, account_status, driver_status, created_at, updated_at)
    OUTPUT INSERTED.id
    VALUES (@Name, @FirstName, @LastName, @Email, @Password, @Role, @Affiliation, @IdNumber, @AccountStatus, @DriverStatus, GETDATE(), GETDATE());
END;
SQL);

        DB::unprepared(<<<'SQL'
CREATE OR ALTER PROCEDURE dbo.usp_UpdateUser
    @Id bigint,
    @Name nvarchar(255) = NULL,
    @Email nvarchar(255) = NULL,
    @PhotoPath nvarchar(255) = NULL,
    @AccountStatus nvarchar(30) = NULL,
    @DriverStatus nvarchar(30) = NULL
AS
BEGIN
    SET NOCOUNT ON;
    UPDATE dbo.users
    SET name = COALESCE(@Name, name),
        email = COALESCE(@Email, email),
        photo_path = COALESCE(@PhotoPath, photo_path),
        account_status = COALESCE(@AccountStatus, account_status),
        driver_status = COALESCE(@DriverStatus, driver_status),
        updated_at = GETDATE()
    WHERE id = @Id AND deleted_at IS NULL;
END;
SQL);

        DB::unprepared(<<<'SQL'
CREATE OR ALTER PROCEDURE dbo.usp_SoftDeleteUser
    @Id bigint,
    @DeletedBy bigint = NULL,
    @ArchiveReason nvarchar(255) = NULL,
    @AccountStatus nvarchar(30) = 'disabled',
    @DriverStatus nvarchar(30) = 'inactive'
AS
BEGIN
    SET NOCOUNT ON;
    UPDATE dbo.users
    SET deleted_at = GETDATE(),
        archived_by_user_id = @DeletedBy,
        archive_reason = @ArchiveReason,
        account_status = @AccountStatus,
        driver_status = @DriverStatus,
        updated_at = GETDATE()
    WHERE id = @Id AND deleted_at IS NULL;
END;
SQL);

        DB::unprepared(<<<'SQL'
CREATE OR ALTER PROCEDURE dbo.usp_CreateVehicle
    @PlateNumber nvarchar(20),
    @VehicleType nvarchar(50),
    @Make nvarchar(50),
    @Model nvarchar(50),
    @Color nvarchar(50),
    @DriverUserId bigint,
    @RegistrationStatus nvarchar(30) = 'pending',
    @Status nvarchar(30) = 'inactive'
AS
BEGIN
    SET NOCOUNT ON;
    INSERT INTO dbo.vehicles
        (plate_number, vehicle_type, make, model, color, driver_user_id, registration_status, status, created_at, updated_at)
    OUTPUT INSERTED.id
    VALUES
        (@PlateNumber, @VehicleType, @Make, @Model, @Color, @DriverUserId, @RegistrationStatus, @Status, GETDATE(), GETDATE());
END;
SQL);

        DB::unprepared(<<<'SQL'
CREATE OR ALTER PROCEDURE dbo.usp_UpdateVehicle
    @Id bigint,
    @PlateNumber nvarchar(20) = NULL,
    @VehicleType nvarchar(50) = NULL,
    @Make nvarchar(50) = NULL,
    @Model nvarchar(50) = NULL,
    @Color nvarchar(50) = NULL,
    @RegistrationStatus nvarchar(30) = NULL,
    @Status nvarchar(30) = NULL,
    @QrCodeReference nvarchar(100) = NULL,
    @OrExpiryDate date = NULL,
    @ApprovedBy bigint = NULL,
    @RejectionReason nvarchar(max) = NULL
AS
BEGIN
    SET NOCOUNT ON;
    UPDATE dbo.vehicles
    SET plate_number = COALESCE(@PlateNumber, plate_number),
        vehicle_type = COALESCE(@VehicleType, vehicle_type),
        make = COALESCE(@Make, make),
        model = COALESCE(@Model, model),
        color = COALESCE(@Color, color),
        registration_status = COALESCE(@RegistrationStatus, registration_status),
        status = COALESCE(@Status, status),
        qr_code_reference = COALESCE(@QrCodeReference, qr_code_reference),
        or_expiry_date = COALESCE(@OrExpiryDate, or_expiry_date),
        approved_by_user_id = COALESCE(@ApprovedBy, approved_by_user_id),
        rejection_reason = COALESCE(@RejectionReason, rejection_reason),
        updated_at = GETDATE()
    WHERE id = @Id AND deleted_at IS NULL;
END;
SQL);

        DB::unprepared(<<<'SQL'
CREATE OR ALTER PROCEDURE dbo.usp_SoftDeleteVehicle
    @Id bigint,
    @DeletedBy bigint = NULL,
    @ArchiveReason nvarchar(255) = NULL,
    @Status nvarchar(30) = 'inactive'
AS
BEGIN
    SET NOCOUNT ON;
    UPDATE dbo.vehicles
    SET deleted_at = GETDATE(),
        archived_by_user_id = @DeletedBy,
        archive_reason = @ArchiveReason,
        status = @Status,
        updated_at = GETDATE()
    WHERE id = @Id AND deleted_at IS NULL;
END;
SQL);

        DB::unprepared(<<<'SQL'
CREATE OR ALTER PROCEDURE dbo.usp_CreateDocument
    @DocumentableType nvarchar(255),
    @DocumentableId bigint,
    @DocumentType nvarchar(50),
    @FilePath nvarchar(255),
    @FileName nvarchar(255) = NULL,
    @MimeType nvarchar(100) = NULL,
    @FileSize bigint = NULL,
    @UploadedBy bigint = NULL
AS
BEGIN
    SET NOCOUNT ON;
    INSERT INTO dbo.documents
        (documentable_type, documentable_id, document_type, file_path, file_name, mime_type, file_size, uploaded_by_user_id, created_at, updated_at)
    OUTPUT INSERTED.id
    VALUES
        (@DocumentableType, @DocumentableId, @DocumentType, @FilePath, @FileName, @MimeType, @FileSize, @UploadedBy, GETDATE(), GETDATE());
END;
SQL);

        DB::unprepared(<<<'SQL'
CREATE OR ALTER PROCEDURE dbo.usp_DeleteDocument
    @Id bigint
AS
BEGIN
    SET NOCOUNT ON;
    DELETE FROM dbo.documents WHERE id = @Id;
END;
SQL);

        DB::unprepared(<<<'SQL'
CREATE OR ALTER PROCEDURE dbo.usp_CreateAccessLog
    @VehicleId bigint = NULL,
    @TemporaryVisitorId bigint = NULL,
    @DriverUserId bigint = NULL,
    @ScannedByUserId bigint,
    @Gate nvarchar(50),
    @EventType nvarchar(20),
    @Outcome nvarchar(20),
    @DenialReason nvarchar(255) = NULL,
    @ScannedAt datetime2
AS
BEGIN
    SET NOCOUNT ON;
    INSERT INTO dbo.access_logs
        (vehicle_id, temporary_visitor_id, driver_user_id, scanned_by_user_id, gate, event_type, verification_outcome, denial_reason, scanned_at, created_at, updated_at)
    OUTPUT INSERTED.id
    VALUES
        (@VehicleId, @TemporaryVisitorId, @DriverUserId, @ScannedByUserId, @Gate, @EventType, @Outcome, @DenialReason, @ScannedAt, GETDATE(), GETDATE());
END;
SQL);

        DB::unprepared(<<<'SQL'
CREATE OR ALTER PROCEDURE dbo.usp_CreateViolation
    @VehicleId bigint = NULL,
    @TemporaryVisitorId bigint = NULL,
    @OffendingUserId bigint = NULL,
    @ReportedByUserId bigint,
    @IncidentGate nvarchar(50) = NULL,
    @ViolationDetails nvarchar(max),
    @Status nvarchar(30) = 'reported',
    @RecordedAt datetime2
AS
BEGIN
    SET NOCOUNT ON;
    INSERT INTO dbo.violation_logs
        (vehicle_id, temporary_visitor_id, offending_user_id, reported_by_user_id, incident_gate, violation_details, status, recorded_at, created_at, updated_at)
    OUTPUT INSERTED.id
    VALUES
        (@VehicleId, @TemporaryVisitorId, @OffendingUserId, @ReportedByUserId, @IncidentGate, @ViolationDetails, @Status, @RecordedAt, GETDATE(), GETDATE());
END;
SQL);

        DB::unprepared(<<<'SQL'
CREATE OR ALTER PROCEDURE dbo.usp_UpdateViolationStatus
    @Id bigint,
    @Status nvarchar(30)
AS
BEGIN
    SET NOCOUNT ON;
    UPDATE dbo.violation_logs
    SET status = @Status, updated_at = GETDATE()
    WHERE id = @Id;
END;
SQL);

        DB::unprepared(<<<'SQL'
CREATE OR ALTER PROCEDURE dbo.usp_CreateTemporaryVisitor
    @QrToken nvarchar(64),
    @OwnerName nvarchar(255),
    @OwnerContact nvarchar(255) = NULL,
    @VehiclePlate nvarchar(30),
    @VehicleType nvarchar(50),
    @VehicleMake nvarchar(255) = NULL,
    @VehicleModel nvarchar(255) = NULL,
    @VehicleColor nvarchar(255) = NULL,
    @ReasonForVisit nvarchar(255) = NULL,
    @IssuedByUserId bigint,
    @ValidFrom datetime2,
    @ExpiresAt datetime2,
    @Status nvarchar(20) = 'active'
AS
BEGIN
    SET NOCOUNT ON;
    INSERT INTO dbo.temporary_visitors
        (qr_token, owner_name, owner_contact, vehicle_plate, vehicle_type, vehicle_make, vehicle_model, vehicle_color, reason_for_visit, issued_by_user_id, valid_from, expires_at, status, created_at, updated_at)
    OUTPUT INSERTED.id
    VALUES
        (@QrToken, @OwnerName, @OwnerContact, @VehiclePlate, @VehicleType, @VehicleMake, @VehicleModel, @VehicleColor, @ReasonForVisit, @IssuedByUserId, @ValidFrom, @ExpiresAt, @Status, GETDATE(), GETDATE());
END;
SQL);

        DB::unprepared(<<<'SQL'
CREATE OR ALTER PROCEDURE dbo.usp_UpdateTemporaryVisitorStatus
    @Id bigint,
    @Status nvarchar(20)
AS
BEGIN
    SET NOCOUNT ON;
    UPDATE dbo.temporary_visitors
    SET status = @Status, updated_at = GETDATE()
    WHERE id = @Id;
END;
SQL);
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'sqlsrv') {
            return;
        }

        foreach ([
            'usp_UpdateTemporaryVisitorStatus',
            'usp_CreateTemporaryVisitor',
            'usp_UpdateViolationStatus',
            'usp_CreateViolation',
            'usp_CreateAccessLog',
            'usp_DeleteDocument',
            'usp_CreateDocument',
            'usp_SoftDeleteVehicle',
            'usp_UpdateVehicle',
            'usp_CreateVehicle',
            'usp_SoftDeleteUser',
            'usp_UpdateUser',
            'usp_CreateUser',
        ] as $procedure) {
            DB::unprepared("DROP PROCEDURE IF EXISTS dbo.{$procedure};");
        }
    }
};
