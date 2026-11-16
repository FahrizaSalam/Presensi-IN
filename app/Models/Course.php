<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'sks',
        'lecturer',
        'is_session_active',
    ];

    protected $casts = [
        'is_session_active' => 'boolean',
        'sks' => 'integer',
    ];

    public function attendanceSessions(): HasMany
    {
        return $this->hasMany(AttendanceSession::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function activeSession()
    {
        return $this->attendanceSessions()
            ->where('status', 'OPEN')
            ->latest('opened_at')
            ->first();
    }
}
