<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalaryRecord extends Model
{
    protected $fillable = [
        'user_id',
        'period_year',
        'period_month',
        'total_present_days',
        'total_overtime_minutes',
        'daily_rate',
        'overtime_rate_per_hour',
        'base_salary',
        'overtime_salary',
        'total_salary',
        'status',
        'paid_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'daily_rate'             => 'decimal:2',
            'overtime_rate_per_hour' => 'decimal:2',
            'base_salary'            => 'decimal:2',
            'overtime_salary'        => 'decimal:2',
            'total_salary'           => 'decimal:2',
            'paid_at'                => 'datetime',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function overtimeHours(): float
    {
        return round($this->total_overtime_minutes / 60, 2);
    }

    public function periodLabel(): string
    {
        return \Carbon\Carbon::createFromDate($this->period_year, $this->period_month, 1)
            ->translatedFormat('F Y');
    }
}
