<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EmployeeType extends Model
{
    protected $fillable = [
        'name',
        'salary_type',
        'salary_amount',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'salary_amount' => 'decimal:2',
        ];
    }

    /** @return HasMany<User, $this> */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function isFixed(): bool
    {
        return $this->salary_type === 'fixed';
    }

    public function isDaily(): bool
    {
        return $this->salary_type === 'daily';
    }

    public function salaryTypeLabel(): string
    {
        return match ($this->salary_type) {
            'fixed' => 'Gaji Tetap',
            'daily' => 'Harian',
            default => $this->salary_type,
        };
    }
}
