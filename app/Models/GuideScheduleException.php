<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Pengecualian jadwal guide pada tanggal tertentu.
 *  - is_available = false  -> diblokir (seharian bila jam kosong)
 *  - is_available = true   -> jam layanan tambahan pada tanggal itu
 */
class GuideScheduleException extends Model
{
    protected $table = 'guide_schedule_exceptions';

    protected $fillable = [
        'guide_id',
        'exception_date',
        'is_available',
        'start_time',
        'end_time',
        'reason',
    ];

    protected function casts(): array
    {
        return [
            'exception_date' => 'date',
            'is_available'   => 'boolean',
        ];
    }

    public function guide(): BelongsTo
    {
        return $this->belongsTo(GuideProfile::class, 'guide_id');
    }
}
