<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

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

    protected function casts(): array
    {
        return [
            'hourly_rate' => 'decimal:2',
            'experience_years' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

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

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class, 'guide_id');
    }
}
