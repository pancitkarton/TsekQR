<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ViolationDecision extends Model
{
    use HasFactory;

    protected $fillable = [
        'violation_log_id',
        'decided_by_user_id',
        'decision',
        'resulting_driver_status',
        'penalty_details',
        'suspension_start_date',
        'suspension_end_date',
        'remarks',
        'decided_at',
    ];

    protected function casts(): array
    {
        return [
            'suspension_start_date' => 'date',
            'suspension_end_date' => 'date',
            'decided_at' => 'datetime',
        ];
    }

    public function violationLog(): BelongsTo
    {
        return $this->belongsTo(ViolationLog::class, 'violation_log_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decided_by_user_id');
    }
}
