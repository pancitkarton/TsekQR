<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AcademicCutoff extends Model
{
    protected $fillable = [
        'semester_cutoff',
        'school_year_cutoff',
        'set_by_user_id',
    ];

    protected function casts(): array
    {
        return [
            'semester_cutoff' => 'date',
            'school_year_cutoff' => 'date',
        ];
    }

    public function setBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'set_by_user_id');
    }
}
