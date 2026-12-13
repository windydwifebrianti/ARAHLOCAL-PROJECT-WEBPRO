<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    protected $fillable = [
        'booking_code',
        'traveler_id',
        'guide_id',
        'starts_at',
        'ends_at',
        'guests',
        'hourly_rate_snapshot',
        'service_fee_amount',
        'transport_fee_amount',
        'total_amount',
        'currency',
        'status',
        'payment_status',
        'meeting_point',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'guests' => 'integer',
            'hourly_rate_snapshot' => 'decimal:2',
            'service_fee_amount' => 'decimal:2',
            'transport_fee_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
        ];
    }

    public function traveler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'traveler_id');
    }

    public function guide(): BelongsTo
    {
        return $this->belongsTo(GuideProfile::class, 'guide_id');
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }
}
