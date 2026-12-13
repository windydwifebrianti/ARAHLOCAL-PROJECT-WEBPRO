<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $fillable = [
        'guide_id',
        'user_id',
        'booking_id',
        'reviewer_name',
        'reviewer_location',
        'tour_title',
        'rating',
        'review_text',
        'traveled_at',
        'guide_response',
        'guide_response_at',
        'is_seeded_sample',
        'moderation_status',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'traveled_at' => 'date',
            'guide_response_at' => 'datetime',
            'is_seeded_sample' => 'boolean',
        ];
    }

    public function guide(): BelongsTo
    {
        return $this->belongsTo(GuideProfile::class, 'guide_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
