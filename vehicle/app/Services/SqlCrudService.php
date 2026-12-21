<?php

namespace App\Services;

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class SqlCrudService
{
    public function createUser(array $values): ?int
    {
        $row = $this->selectOne(
            'EXEC dbo.usp_CreateUser ?, ?, ?, ?, ?, ?, ?, ?, ?, ?',
            [
                $values['name'],
                $values['first_name'] ?? null,
                $values['last_name'] ?? null,
                $values['email'],
                $values['password'],
                $values['role'] ?? 'user',
                $values['affiliation'] ?? null,
                $values['id_number'] ?? null,
                $values['account_status'] ?? 'pending',
                $values['driver_status'] ?? 'inactive',
            ],
        );

        return $row ? (int) $row->id : null;
    }

    public function updateUser(int $id, array $values): bool
    {
        return $this->execute(
            'EXEC dbo.usp_UpdateUser ?, ?, ?, ?, ?, ?',
            [
                $id,
                $values['name'] ?? null,
                $values['email'] ?? null,
                $values['photo_path'] ?? null,
                $values['account_status'] ?? null,
                $values['driver_status'] ?? null,
            ],
        );
    }

    public function softDeleteUser(int $id, ?int $deletedBy = null, ?string $reason = null, array $values = []): bool
    {
        return $this->execute(
            'EXEC dbo.usp_SoftDeleteUser ?, ?, ?, ?, ?',
            [
                $id,
                $deletedBy,
                $reason,
                $values['account_status'] ?? 'disabled',
                $values['driver_status'] ?? 'inactive',
            ],
        );
    }

    public function createVehicle(array $values): ?int
    {
        $row = $this->selectOne(
            'EXEC dbo.usp_CreateVehicle ?, ?, ?, ?, ?, ?, ?, ?',
            [
                strtoupper((string) $values['plate_number']),
                $values['vehicle_type'],
                $values['make'],
                $values['model'],
                $values['color'],
                $values['driver_user_id'],
                $values['registration_status'] ?? 'pending',
                $values['status'] ?? 'inactive',
            ],
        );

        return $row ? (int) $row->id : null;
    }

    public function updateVehicle(int $id, array $values): bool
    {
        return $this->execute(
            'EXEC dbo.usp_UpdateVehicle ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?',
            [
                $id,
                $values['plate_number'] ?? null,
                $values['vehicle_type'] ?? null,
                $values['make'] ?? null,
                $values['model'] ?? null,
                $values['color'] ?? null,
                $values['registration_status'] ?? null,
                $values['status'] ?? null,
                $values['qr_code_reference'] ?? null,
                $values['or_expiry_date'] ?? null,
                $values['approved_by_user_id'] ?? null,
                $values['rejection_reason'] ?? null,
            ],
        );
    }

    public function approveVehicleRenewal(
        int $id,
        string $orNumber,
        string $orExpiryDate,
        string $validUntil,
        int $reviewedBy,
    ): bool {
        return $this->execute(
            'EXEC dbo.usp_ApproveVehicleRenewal ?, ?, ?, ?, ?',
            [$id, $orNumber, $orExpiryDate, $validUntil, $reviewedBy],
        );
    }

    public function approveInitialVehicleRegistration(
        int $id,
        string $orExpiryDate,
        string $validUntil,
        int $approvedBy,
        string $approvedAt,
    ): bool {
        return $this->execute(
            'EXEC dbo.usp_ApproveInitialVehicleRegistration ?, ?, ?, ?, ?',
            [$id, $orExpiryDate, $validUntil, $approvedBy, $approvedAt],
        );
    }

    public function extendVehicleRegistrationValidity(int $id, string $validUntil): bool
    {
        return $this->execute(
            'EXEC dbo.usp_ExtendVehicleRegistrationValidity ?, ?',
            [$id, $validUntil],
        );
    }

    public function softDeleteVehicle(int $id, ?int $deletedBy = null, ?string $reason = null, array $values = []): bool
    {
        return $this->execute(
            'EXEC dbo.usp_SoftDeleteVehicle ?, ?, ?, ?',
            [$id, $deletedBy, $reason, $values['status'] ?? 'inactive'],
        );
    }

    public function createDocument(array $values): ?int
    {
        $row = $this->selectOne(
            'EXEC dbo.usp_CreateDocument ?, ?, ?, ?, ?, ?, ?, ?',
            [
                $values['documentable_type'],
                $values['documentable_id'],
                $values['document_type'],
                $values['file_path'],
                $values['file_name'] ?? null,
                $values['mime_type'] ?? null,
                $values['file_size'] ?? null,
                $values['uploaded_by_user_id'] ?? null,
            ],
        );

        return $row ? (int) $row->id : null;
    }

    public function deleteDocument(int $id): bool
    {
        return $this->execute('EXEC dbo.usp_DeleteDocument ?', [$id]);
    }

    public function createAccessLog(array $values): ?int
    {
        $row = $this->selectOne(
            'EXEC dbo.usp_CreateAccessLog ?, ?, ?, ?, ?, ?, ?, ?, ?',
            [
                $values['vehicle_id'] ?? null,
                $values['temporary_visitor_id'] ?? null,
                $values['driver_user_id'] ?? null,
                $values['scanned_by_user_id'],
                $values['gate'],
                $values['event_type'],
                $values['verification_outcome'],
                $values['denial_reason'] ?? null,
                $values['scanned_at'],
            ],
        );

        return $row ? (int) $row->id : null;
    }

    public function createViolation(array $values): ?int
    {
        $row = $this->selectOne(
            'EXEC dbo.usp_CreateViolation ?, ?, ?, ?, ?, ?, ?, ?',
            [
                $values['vehicle_id'] ?? null,
                $values['temporary_visitor_id'] ?? null,
                $values['offending_user_id'] ?? null,
                $values['reported_by_user_id'],
                $values['incident_gate'] ?? null,
                $values['violation_details'],
                $values['status'] ?? 'reported',
                $values['recorded_at'],
            ],
        );

        return $row ? (int) $row->id : null;
    }

    public function updateViolationStatus(int $id, string $status): bool
    {
        return $this->execute(
            'EXEC dbo.usp_UpdateViolationStatus ?, ?',
            [$id, $status],
        );
    }

    public function createTemporaryVisitor(array $values): ?int
    {
        $row = $this->selectOne(
            'EXEC dbo.usp_CreateTemporaryVisitor ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?',
            [
                $values['qr_token'],
                $values['owner_name'],
                $values['owner_contact'] ?? null,
                $values['vehicle_plate'],
                $values['vehicle_type'],
                $values['vehicle_make'] ?? null,
                $values['vehicle_model'] ?? null,
                $values['vehicle_color'] ?? null,
                $values['reason_for_visit'] ?? null,
                $values['issued_by_user_id'],
                $values['valid_from'],
                $values['expires_at'],
                $values['status'] ?? 'active',
            ],
        );

        return $row ? (int) $row->id : null;
    }

    public function updateTemporaryVisitorStatus(int $id, string $status): bool
    {
        return $this->execute(
            'EXEC dbo.usp_UpdateTemporaryVisitorStatus ?, ?',
            [$id, $status],
        );
    }

    protected function selectOne(string $sql, array $bindings): ?object
    {
        if (! $this->isSqlServer()) {
            return null;
        }

        try {
            return DB::selectOne($sql, $bindings);
        } catch (QueryException) {
            return null;
        }
    }

    protected function execute(string $sql, array $bindings): bool
    {
        if (! $this->isSqlServer()) {
            return false;
        }

        try {
            DB::statement($sql, $bindings);
            return true;
        } catch (QueryException) {
            return false;
        }
    }

    protected function isSqlServer(): bool
    {
        return DB::connection()->getDriverName() === 'sqlsrv';
    }
}
