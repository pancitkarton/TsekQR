<?php

namespace App\Models;

use App\Enums\AccessEventType;
use App\Enums\VerificationOutcome;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccessLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'temporary_visitor_id',
        'driver_user_id',
        'scanned_by_user_id',
        'gate',
        'event_type',
        'verification_outcome',
        'denial_reason',
        'scanned_at',
    ];

    protected function casts(): array
    {
        return [
            'event_type' => AccessEventType::class,
            'verification_outcome' => VerificationOutcome::class,
            'scanned_at' => 'datetime',
        ];
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }

    public function temporaryVisitor(): BelongsTo
    {
        return $this->belongsTo(TemporaryVisitor::class, 'temporary_visitor_id');
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_user_id');
    }

    public function securityOfficer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'scanned_by_user_id');
    }

    public function isAllowed(): bool
    {
        return $this->verification_outcome === VerificationOutcome::Allowed;
    }

    public function isDenied(): bool
    {
        return $this->verification_outcome === VerificationOutcome::Denied;
    }
}
