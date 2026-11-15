<?php

namespace App\Models;

use App\Enums\AccountStatus;
use App\Enums\Affiliation;
use App\Enums\DriverFSMStatus;
use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'first_name',
        'last_name',
        'email',
        'email_verified_at',
        'password',
        'role',
        'affiliation',
        'id_number',
        'license_number',
        'photo_path',
        'account_status',
        'driver_fsm_status',
        'address',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'affiliation' => Affiliation::class,
            'account_status' => AccountStatus::class,
            'driver_fsm_status' => DriverFSMStatus::class,
        ];
    }

    /**
     * Vehicles registered by this user as the primary owner/applicant.
     */
    public function registeredVehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class, 'registered_by_user_id');
    }

    /**
     * Vehicles this user is authorized to drive (many-to-many).
     */
    public function vehicles(): BelongsToMany
    {
        return $this->belongsToMany(Vehicle::class, 'vehicle_drivers')
            ->using(VehicleDriver::class)
            ->withPivot(['id', 'driver_role', 'association_status', 'is_active', 'approved_by_user_id', 'start_date', 'end_date'])
            ->withTimestamps();
    }

    /**
     * Vehicle-driver junction rows directly.
     */
    public function vehicleDrivers(): HasMany
    {
        return $this->hasMany(VehicleDriver::class, 'user_id');
    }

    /**
     * Audit history for this driver's FSM status transitions.
     */
    public function driverStatusHistories(): HasMany
    {
        return $this->hasMany(DriverStatusHistory::class, 'user_id')->latest('created_at');
    }

    /**
     * Access logs where this user was the identified driver.
     */
    public function accessLogsAsDriver(): HasMany
    {
        return $this->hasMany(AccessLog::class, 'driver_user_id');
    }

    /**
     * Access logs scanned and recorded by this security officer.
     */
    public function accessLogsAsOfficer(): HasMany
    {
        return $this->hasMany(AccessLog::class, 'scanned_by_user_id');
    }

    /**
     * Violations recorded against this driver.
     */
    public function violationLogsAsOffender(): HasMany
    {
        return $this->hasMany(ViolationLog::class, 'offending_user_id');
    }

    /**
     * Violations reported by this user (security personnel).
     */
    public function violationLogsAsReporter(): HasMany
    {
        return $this->hasMany(ViolationLog::class, 'reported_by_user_id');
    }

    /**
     * Uploaded personal documents (ID, 2x2 photo, etc.).
     */
    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    /* --------------------------------------------------------------------------
     * Helper methods
     * -------------------------------------------------------------------------- */

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Administrator;
    }

    public function isSecurityOfficer(): bool
    {
        return $this->role === UserRole::SecurityOfficer;
    }

    public function isRegisteredUser(): bool
    {
        return $this->role === UserRole::RegisteredUser;
    }

    public function isAccountActive(): bool
    {
        return $this->account_status === AccountStatus::Active;
    }

    public function isDriverActive(): bool
    {
        return $this->driver_fsm_status === DriverFSMStatus::Active;
    }

    public function isDriverSuspended(): bool
    {
        return $this->driver_fsm_status === DriverFSMStatus::Suspended;
    }

    public function initials(): string
    {
        $name = trim("{$this->first_name} {$this->last_name}") ?: $this->name;
        $initials = Str::initials($name, true);

        return Str::length($initials) > 1
            ? Str::substr($initials, 0, 1).Str::substr($initials, -1)
            : $initials;
    }
}
