<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalarySettings extends Model
{
    protected $fillable = [
        'daily_rate',
        'overtime_rate_per_hour',
        'work_start_time',
        'work_end_time',
    ];

    protected function casts(): array
    {
        return [
            'daily_rate'             => 'decimal:2',
            'overtime_rate_per_hour' => 'decimal:2',
        ];
    }

    /** Always return the single settings row. */
    public static function current(): self
    {
        return self::firstOrCreate([], [
            'daily_rate'             => 150000,
            'overtime_rate_per_hour' => 25000,
            'work_start_time'        => '08:00:00',
            'work_end_time'          => '17:00:00',
        ]);
    }
}
