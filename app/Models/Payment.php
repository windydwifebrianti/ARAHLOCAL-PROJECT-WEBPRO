<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payment extends Model
{
    public const STATUS_PENDING            = 'pending';
    public const STATUS_PAID               = 'paid';
    public const STATUS_FAILED             = 'failed';
    public const STATUS_EXPIRED            = 'expired';
    public const STATUS_PARTIALLY_REFUNDED = 'partially_refunded';
    public const STATUS_REFUNDED           = 'refunded';

    protected $fillable = [
        'payment_code',
        'booking_id',
        'method',
        'provider',
        'provider_reference',
        'amount',
        'refunded_amount',
        'currency',
        'status',
        'payment_instruction',
        'gateway_payload',
        'paid_at',
        'expires_at',
        'failure_reason',
    ];

    protected function casts(): array
    {
        return [
            'amount'              => 'decimal:2',
            'refunded_amount'     => 'decimal:2',
            'payment_instruction' => 'array',
            'gateway_payload'     => 'array',
            'paid_at'             => 'datetime',
            'expires_at'          => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function refunds(): HasMany
    {
        return $this->hasMany(Refund::class);
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID;
    }

    /** Status akhir: tidak boleh diubah lagi oleh notifikasi gateway. */
    public function isFinal(): bool
    {
        return $this->status !== self::STATUS_PENDING;
    }
}
