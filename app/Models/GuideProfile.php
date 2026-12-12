<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GuideProfile extends Model
{
    protected $fillable = [
        'user_id',
        'display_name',
        'slug',
        'headline',
        'main_province',
        'main_city',
        'region_label',
        'gender',
        'short_bio',
        'overview',
        'about_text',
        'experience_years',
        'hourly_rate',
        'currency',
        'verification_status',
        'is_featured',
        'is_active',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'guide_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'guide_id');
    }
}