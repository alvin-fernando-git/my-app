<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id', 'topik', 'tanggal', 'jam_mulai', 'jam_selesai',
        'mode', 'lokasi', 'link_meeting',
        'presensi_status', 'presensi_dibuka_pada', 'presensi_ditutup_pada',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'presensi_dibuka_pada' => 'datetime',
            'presensi_ditutup_pada' => 'datetime',
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function isOnline(): bool
    {
        return $this->mode === 'online';
    }

    public function modeLabel(): string
    {
        return $this->isOnline() ? 'Online' : 'Tatap muka';
    }

    /** Contoh: "08:00 - 09:30" (kolom time dari database berformat H:i:s). */
    public function waktu(): string
    {
        return substr($this->jam_mulai, 0, 5).' - '.substr($this->jam_selesai, 0, 5);
    }

    public function isPresensiDibuka(): bool
    {
        return $this->presensi_status === 'dibuka';
    }

    public function presensiLabel(): string
    {
        return match ($this->presensi_status) {
            'dibuka' => 'Dibuka',
            'ditutup' => 'Ditutup',
            default => 'Belum dibuka',
        };
    }

    public function presensiColor(): string
    {
        return match ($this->presensi_status) {
            'dibuka' => 'green',
            'ditutup' => 'red',
            default => 'zinc',
        };
    }
}
