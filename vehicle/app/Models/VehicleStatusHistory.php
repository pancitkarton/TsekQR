<?php

namespace App\Models;

use App\Enums\VehicleFSMStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VehicleStatusHistory extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'vehicle_id',
        'previous_status',
        'new_status',
        'reason',
        'changed_by_user_id',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'previous_status' => VehicleFSMStatus::class,
            'new_status' => VehicleFSMStatus::class,
            'created_at' => 'datetime',
        ];
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by_user_id');
    }
}
