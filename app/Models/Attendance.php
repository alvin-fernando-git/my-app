<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use HasFactory;

    public const STATUSES = ['hadir', 'izin', 'sakit', 'alpa'];

    protected $fillable = [
        'schedule_id', 'student_id', 'status', 'waktu_absen',
    ];

    protected function casts(): array
    {
        return [
            'waktu_absen' => 'datetime',
        ];
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function statusColor(): string
    {
        return match ($this->status) {
            'hadir' => 'green',
            'izin' => 'blue',
            'sakit' => 'amber',
            default => 'red',
        };
    }
}
