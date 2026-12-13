<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class GuideProfile extends Model
{
    /**
     * Foto profil guide. Belum ada kolom foto di tabel guide_profiles,
     * jadi sementara dipetakan dari slug ke file di public/images/guides.
     */
    private const PHOTOS = [
        'i-wayan-sudarma' => 'https://randomuser.me/api/portraits/men/32.jpg',
        'ni-kadek-ayu-lestari' => 'https://randomuser.me/api/portraits/women/44.jpg',
        'gede-ariantara' => 'https://randomuser.me/api/portraits/men/75.jpg',
        'ketut-suweta' => 'https://randomuser.me/api/portraits/men/52.jpg',
        'putu-saraswati' => 'https://randomuser.me/api/portraits/women/68.jpg',
        'made-sukadana' => 'https://randomuser.me/api/portraits/men/22.jpg',
        'bima-arya-prasetya' => 'https://randomuser.me/api/portraits/men/41.jpg',
        'rizal-pratama' => 'https://randomuser.me/api/portraits/men/64.jpg',
        'siti-rahmawati' => 'https://randomuser.me/api/portraits/women/26.jpg',
        'naomi-sinaga' => 'https://randomuser.me/api/portraits/women/12.jpg',
    ];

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

    /**
     * Menambahkan reviews_count dan reviews_avg_rating
     * (hanya ulasan dengan moderation_status = published).
     */
    public function scopeWithReviewStats(Builder $query): Builder
    {
        $published = fn ($q) => $q->where('moderation_status', 'published');

        return $query
            ->withCount(['reviews as reviews_count' => $published])
            ->withAvg(['reviews as reviews_avg_rating' => $published], 'rating');
    }

    public function getPhotoUrlAttribute(): ?string
    {
        $path = self::PHOTOS[$this->slug] ?? null;

        return $path ? asset($path) : null;
    }
}