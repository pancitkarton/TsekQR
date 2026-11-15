<?php

namespace App\Models;

use App\Enums\DriverFSMStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DriverStatusHistory extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'previous_status',
        'new_status',
        'reason',
        'changed_by_user_id',
        'effective_date',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'previous_status' => DriverFSMStatus::class,
            'new_status' => DriverFSMStatus::class,
            'effective_date' => 'date',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by_user_id');
    }
}
