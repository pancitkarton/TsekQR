<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class TemporaryVisitor extends Model
{
    use HasFactory;

    protected $fillable = [
        'qr_token', 'vehicle_plate',
        'vehicle_type', 'vehicle_make', 'vehicle_model', 'vehicle_color',
        'owner_name', 'owner_contact', 'reason_for_visit', 'issued_by_user_id', 'valid_from',
        'expires_at', 'status',
    ];

    protected function casts(): array
    {
        return [
            'valid_from' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $visitor): void {
            $visitor->qr_token ??= Str::random(64);
        });
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by_user_id');
    }

    public function accessLogs(): HasMany
    {
        return $this->hasMany(AccessLog::class, 'temporary_visitor_id')->latest('scanned_at');
    }

    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    public function isUsable(): bool
    {
        return $this->status === 'active' && ! $this->isExpired();
    }
}
