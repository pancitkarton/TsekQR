<?php

namespace App\Models;

use App\Enums\RegistrationStatus;
use App\Enums\VehicleFSMStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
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
        'fsm_status',
        'registration_status',
        'registered_by_user_id',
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
            'fsm_status' => VehicleFSMStatus::class,
            'registration_status' => RegistrationStatus::class,
            'or_expiry_date' => 'date',
            'semester_end_date' => 'date',
            'approved_at' => 'datetime',
        ];
    }

    /**
     * The primary applicant/registrant who submitted this vehicle.
     */
    public function registrant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registered_by_user_id');
    }

    /**
     * The administrator who approved this vehicle registration.
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_user_id');
    }

    /**
     * All authorized drivers for this vehicle (many-to-many).
     */
    public function drivers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'vehicle_drivers')
            ->using(VehicleDriver::class)
            ->withPivot(['id', 'driver_role', 'association_status', 'is_active', 'approved_by_user_id', 'start_date', 'end_date'])
            ->withTimestamps();
    }

    /**
     * Direct relationship to junction rows.
     */
    public function vehicleDrivers(): HasMany
    {
        return $this->hasMany(VehicleDriver::class, 'vehicle_id');
    }

    /**
     * Audit history for this vehicle's FSM status transitions.
     */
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
        return $this->fsm_status === VehicleFSMStatus::Active;
    }

    public function isInactive(): bool
    {
        return $this->fsm_status === VehicleFSMStatus::Inactive;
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
}
