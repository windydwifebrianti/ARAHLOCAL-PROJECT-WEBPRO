<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupportTicket extends Model
{
    /**
     * Kolom yang boleh diisi.
     */
    protected $fillable = [
        'user_id',
        'category',
        'subject',
        'description',
        'status',
    ];

    /**
     * Relasi laporan dengan Traveler.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
