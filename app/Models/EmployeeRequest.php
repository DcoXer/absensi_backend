<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeRequest extends Model
{
    /** @use HasFactory<\Database\Factories\EmployeeRequestFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'reason',
        'attachment',
        'started_at',
        'ended_at',
        'total_overtime_minutes',
        'start_photo',
        'is_start_face_verified',
        'end_photo',
        'is_end_face_verified',
        'status',
        'admin_notes',
        'approved_by',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'start_date'             => 'date',
            'end_date'               => 'date',
            'started_at'             => 'datetime',
            'ended_at'               => 'datetime',
            'approved_at'            => 'datetime',
            'is_start_face_verified' => 'boolean',
            'is_end_face_verified'   => 'boolean',
            'total_overtime_minutes' => 'integer',
        ];
    }

    public function isOvertimeComplete(): bool
    {
        return $this->type === 'lembur' && $this->ended_at !== null;
    }

    /**
     * Durasi lembur dalam format "Xj Ym", diambil dari total_overtime_minutes.
     */
    public function getOvertimeDurationFormattedAttribute(): ?string
    {
        if (! $this->total_overtime_minutes) {
            return null;
        }

        $hours   = intdiv($this->total_overtime_minutes, 60);
        $minutes = $this->total_overtime_minutes % 60;

        if ($hours > 0 && $minutes > 0) {
            return "{$hours}j {$minutes}m";
        }

        if ($hours > 0) {
            return "{$hours}j";
        }

        return "{$minutes}m";
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function scopePending(Builder $query): void
    {
        $query->where('status', 'pending');
    }

    public function scopeApproved(Builder $query): void
    {
        $query->where('status', 'approved');
    }

    /** Jumlah hari untuk cuti/sakit (inklusif). */
    public function getDurationDaysAttribute(): int
    {
        if (! $this->end_date) {
            return 1;
        }

        return $this->start_date->diffInDays($this->end_date) + 1;
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }
}
