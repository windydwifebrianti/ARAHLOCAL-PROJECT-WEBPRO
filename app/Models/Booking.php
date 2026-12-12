<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Pemesanan jasa Tour Guide oleh Traveler.
 *
 * Siklus status:
 *   pending  -> confirmed -> completed
 *   pending  -> expired      (waktu bayar habis)
 *   pending/confirmed -> cancelled
 *
 * Catatan untuk Dina (Review): gunakan Booking::STATUS_COMPLETED
 * atau $booking->isReviewable() sebagai syarat memberi ulasan.
 */
class Booking extends Model
{
    public const STATUS_PENDING   = 'pending';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_EXPIRED   = 'expired';

    public const PAYMENT_UNPAID             = 'unpaid';
    public const PAYMENT_PENDING            = 'pending';
    public const PAYMENT_PAID               = 'paid';
    public const PAYMENT_REFUNDED           = 'refunded';
    public const PAYMENT_PARTIALLY_REFUNDED = 'partially_refunded';
    public const PAYMENT_REFUND_PENDING     = 'refund_pending';

    protected $fillable = [
        'booking_code',
        'traveler_id',
        'guide_id',
        'starts_at',
        'ends_at',
        'duration_hours',
        'guests',
        'hourly_rate_snapshot',
        'subtotal_amount',
        'service_fee_amount',
        'transport_fee_amount',
        'includes_transport',
        'total_amount',
        'currency',
        'status',
        'payment_status',
        'expires_at',
        'confirmed_at',
        'completed_at',
        'cancelled_at',
        'cancelled_by',
        'cancellation_reason',
        'meeting_point',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'starts_at'            => 'datetime',
            'ends_at'              => 'datetime',
            'expires_at'           => 'datetime',
            'confirmed_at'         => 'datetime',
            'completed_at'         => 'datetime',
            'cancelled_at'         => 'datetime',
            'includes_transport'   => 'boolean',
            'duration_hours'       => 'integer',
            'guests'               => 'integer',
            'hourly_rate_snapshot' => 'decimal:2',
            'subtotal_amount'      => 'decimal:2',
            'service_fee_amount'   => 'decimal:2',
            'transport_fee_amount' => 'decimal:2',
            'total_amount'         => 'decimal:2',
        ];
    }

    /* ------------------------------ Relasi ------------------------------ */

    public function traveler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'traveler_id');
    }

    public function guide(): BelongsTo
    {
        return $this->belongsTo(GuideProfile::class, 'guide_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function refunds(): HasMany
    {
        return $this->hasMany(Refund::class);
    }

    /** Ulasan milik booking ini (tabel reviews dikelola Dina). */
    public function review(): HasOne
    {
        return $this->hasOne(Review::class, 'booking_id');
    }

    /* ------------------------------ Scope ------------------------------- */

    /**
     * Booking yang MEMBLOKIR jadwal guide:
     * confirmed/completed, atau pending yang slotnya masih ditahan.
     */
    public function scopeBlocking(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->whereIn('status', [self::STATUS_CONFIRMED, self::STATUS_COMPLETED])
                ->orWhere(function (Builder $p) {
                    $p->where('status', self::STATUS_PENDING)
                        ->where('expires_at', '>', now());
                });
        });
    }

    /** Booking yang sudah selesai (syarat review). */
    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    /* ------------------------------ Helper ------------------------------ */

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isConfirmed(): bool
    {
        return $this->status === self::STATUS_CONFIRMED;
    }

    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    /** Masih menunggu pembayaran dan slot belum lepas. */
    public function isPayable(): bool
    {
        return $this->isPending()
            && $this->expires_at !== null
            && $this->expires_at->isFuture();
    }

    /** Booking boleh dibatalkan traveler. */
    public function isCancellable(): bool
    {
        if ($this->isPending()) {
            return true;
        }

        return $this->isConfirmed() && $this->starts_at->isFuture();
    }

    /**
     * Dipakai fitur Review (Dina): hanya booking selesai yang belum
     * memiliki ulasan yang boleh diulas.
     */
    public function isReviewable(): bool
    {
        return $this->isCompleted() && ! $this->review()->exists();
    }

    /** Pembayaran terakhir yang berstatus paid (untuk refund). */
    public function paidPayment(): ?Payment
    {
        return $this->payments()
            ->whereIn('status', [Payment::STATUS_PAID, Payment::STATUS_PARTIALLY_REFUNDED])
            ->latest('paid_at')
            ->first();
    }
}
