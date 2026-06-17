<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    /** @use HasFactory<\Database\Factories\AttendanceFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'office_location_id',
        'type',
        'photo',
        'latitude',
        'longitude',
        'is_face_verified',
        'is_location_verified',
        'is_late',
        'late_minutes',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'latitude'             => 'decimal:8',
            'longitude'            => 'decimal:8',
            'is_face_verified'     => 'boolean',
            'is_location_verified' => 'boolean',
            'is_late'              => 'boolean',
            'late_minutes'         => 'integer',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<OfficeLocation, $this> */
    public function officeLocation(): BelongsTo
    {
        return $this->belongsTo(OfficeLocation::class);
    }
}
