<?php

namespace App\Models;

use Database\Factories\LabScheduleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'laboratory_id',
    'activity',
    'borrower',
    'date',
    'start_time',
    'end_time',
    'status',
    'notes',
])]
class LabSchedule extends Model
{
    public const STATUS_PENDING = 'Menunggu';

    public const STATUS_APPROVED = 'Disetujui';

    public const STATUS_REJECTED = 'Ditolak';

    /** @use HasFactory<LabScheduleFactory> */
    use HasFactory;

    public function getTimeRangeAttribute(): string
    {
        $start = $this->start_time ? substr((string) $this->start_time, 0, 5) : '';
        $end = $this->end_time ? substr((string) $this->end_time, 0, 5) : '';

        return $start !== '' && $end !== '' ? $start.' - '.$end : ($start ?: $end);
    }

    /**
     * @return BelongsTo<Laboratory, $this>
     */
    public function laboratory(): BelongsTo
    {
        return $this->belongsTo(Laboratory::class);
    }

    /**
     * @param  Builder<LabSchedule>  $query
     * @return Builder<LabSchedule>
     */
    public function scopeForStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }
}
