<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Schedule;
use App\Models\Student;
use Illuminate\Database\UniqueConstraintViolationException;

/**
 * Absensi (sisi mahasiswa): melihat jadwal kelas yang diikuti dan absen saat presensi dibuka dosen.
 * Sisi dosen (membuka dan menutup presensi) ada di PresenceController.
 */
class AttendanceController extends Controller
{
    public function index()
    {
        $student = $this->student();

        // Jadwal dari kelas yang diikuti mahasiswa ini, lengkap dengan catatan kehadirannya sendiri.
        $mySchedules = fn () => Schedule::with([
            'course.teacher.user',
            'attendances' => fn ($q) => $q->where('student_id', $student->id),
        ])->whereHas('course.students', fn ($q) => $q->where('students.id', $student->id));

        return view('attendance.index', [
            'open' => $mySchedules()
                ->where('presensi_status', 'dibuka')
                ->orderBy('tanggal')->orderBy('jam_mulai')
                ->get(),
            'schedules' => $mySchedules()
                ->orderByDesc('tanggal')->orderByDesc('jam_mulai')
                ->paginate(10),
        ]);
    }

    public function store(Schedule $schedule)
    {
        $student = $this->student();

        abort_unless(
            $schedule->course->students()->whereKey($student->id)->exists(),
            403,
            'Anda bukan peserta kelas ini.'
        );

        if (! $schedule->isPresensiDibuka()) {
            return back()->with('error', 'Presensi belum dibuka atau sudah ditutup oleh dosen.');
        }

        $attendance = Attendance::firstOrNew([
            'schedule_id' => $schedule->id,
            'student_id' => $student->id,
        ]);

        // Sudah tercatat (hadir, izin, atau sakit) -> tidak boleh absen ulang.
        // Catatan "alpa" masih boleh diubah menjadi hadir selama presensi dibuka kembali.
        if ($attendance->exists && $attendance->status !== 'alpa') {
            return back()->with('error', "Kehadiran Anda sudah tercatat: {$attendance->status}.");
        }

        $attendance->status = 'hadir';
        $attendance->waktu_absen = now();

        try {
            $attendance->save();
        } catch (UniqueConstraintViolationException) {
            // Tombol ditekan dua kali hampir bersamaan: catatan pertama sudah masuk.
            return back()->with('error', 'Kehadiran Anda sudah tercatat.');
        }

        return back()->with('success', "Absensi berhasil untuk \"{$schedule->topik}\". Selamat belajar!");
    }

    private function student(): Student
    {
        $student = auth()->user()->student
            ?? abort(403, 'Akun Anda belum terhubung ke data mahasiswa. Hubungi admin.');

        abort_unless($student->status === 'aktif', 403, 'Status mahasiswa Anda nonaktif. Hubungi admin.');

        return $student;
    }
}
