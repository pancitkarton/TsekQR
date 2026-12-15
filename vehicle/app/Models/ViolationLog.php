<?php

namespace App\Models;

use App\Enums\ViolationStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class ViolationLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'temporary_visitor_id',
        'offending_user_id',
        'reported_by_user_id',
        'incident_gate',
        'violation_details',
        'status',
        'recorded_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => ViolationStatus::class,
            'recorded_at' => 'datetime',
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

    public function offendingDriver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'offending_user_id');
    }

    public function reportingOfficer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by_user_id');
    }

    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    public function decision(): HasOne
    {
        return $this->hasOne(ViolationDecision::class, 'violation_log_id');
    }

    public function isPendingReview(): bool
    {
        return in_array($this->status, [
            ViolationStatus::Reported,
            ViolationStatus::UnderReview,
        ], true);
    }
}

