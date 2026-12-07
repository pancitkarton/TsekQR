<?php

namespace App\Models;

use App\Enums\RegistrationStatus;
use App\Enums\VehicleStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehicle extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'plate_number',
        'vehicle_type',
        'make',
        'model',
        'color',
        'qr_code_reference',
        'status',
        'registration_status',
        'driver_user_id',
        'driver_authorization_status',
        'driver_authorization_active',
        'driver_authorized_from',
        'driver_authorized_until',
        'or_number',
        'cr_number',
        'or_expiry_date',
        'semester_end_date',
        'rejection_reason',
        'approved_at',
        'approved_by_user_id',
    ];

    protected function casts(): array
    {
        return [
            'status' => VehicleStatus::class,
            'registration_status' => RegistrationStatus::class,
            'driver_authorization_active' => 'boolean',
            'driver_authorized_from' => 'date',
            'driver_authorized_until' => 'date',
            'or_expiry_date' => 'date',
            'semester_end_date' => 'date',
            'approved_at' => 'datetime',
        ];
    }

    /** The single user authorized to drive this vehicle. */
    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_user_id');
    }

    /**
     * The administrator who approved this vehicle registration.
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_user_id');
    }

    /** Audit history for this vehicle's status changes. */
    public function statusHistories(): HasMany
    {
        return $this->hasMany(VehicleStatusHistory::class, 'vehicle_id')->latest('created_at');
    }

    /**
     * Access logs for this vehicle at campus gates.
     */
    public function accessLogs(): HasMany
    {
        return $this->hasMany(AccessLog::class, 'vehicle_id')->latest('scanned_at');
    }

    /**
     * Violations involving this vehicle.
     */
    public function violationLogs(): HasMany
    {
        return $this->hasMany(ViolationLog::class, 'vehicle_id')->latest('recorded_at');
    }

    /**
     * Uploaded vehicle documents (OR/CR, photos, etc.).
     */
    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    /* --------------------------------------------------------------------------
     * Helper methods
     * -------------------------------------------------------------------------- */

    public function isActive(): bool
    {
        return $this->status === VehicleStatus::Active;
    }

    public function isInactive(): bool
    {
        return $this->status === VehicleStatus::Inactive;
    }

    public function isApproved(): bool
    {
        return $this->registration_status === RegistrationStatus::Approved;
    }

    public function isPending(): bool
    {
        return $this->registration_status === RegistrationStatus::Pending;
    }

    public function isRejected(): bool
    {
        return $this->registration_status === RegistrationStatus::Rejected;
    }

    public function hasValidDriverAuthorization(User $driver): bool
    {
        if ((int) $this->driver_user_id !== (int) $driver->getKey()
            || ! $this->driver_authorization_active
            || $this->driver_authorization_status !== 'active') {
            return false;
        }

        $today = now()->startOfDay();

        if ($this->driver_authorized_from && $today->lt($this->driver_authorized_from)) {
            return false;
        }

        if ($this->driver_authorized_until && $today->gt($this->driver_authorized_until)) {
            return false;
        }

        return true;
    }
}
