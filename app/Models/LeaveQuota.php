<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveQuota extends Model
{
    protected $fillable = ['user_id', 'year', 'quota_days'];

    protected function casts(): array
    {
        return [
            'year'       => 'integer',
            'quota_days' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Sisa hari cuti: kuota dikurangi cuti yang sudah approved di tahun ini. */
    public function getRemainingDaysAttribute(): int
    {
        $used = EmployeeRequest::query()
            ->where('user_id', $this->user_id)
            ->where('type', 'cuti')
            ->where('status', 'approved')
            ->whereYear('start_date', $this->year)
            ->get()
            ->sum('duration_days');

        return max(0, $this->quota_days - $used);
    }
}
