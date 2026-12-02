<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Presensi (sisi dosen): membuka dan menutup presensi untuk jadwal kelas yang diampu,
 * serta melihat dan memperbaiki rekap kehadiran.
 * Sisi mahasiswa (absensi) ada di AttendanceController.
 */
class PresenceController extends Controller
{
    public function index(Request $request)
    {
        $teacher = $this->teacher();
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('presensi_status');

        $schedules = Schedule::with(['course' => fn ($q) => $q->withCount('students')])
            ->withCount(['attendances as hadir_count' => fn ($q) => $q->where('status', 'hadir')])
            ->whereHas('course', fn ($q) => $q->where('teacher_id', $teacher->id))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereLike('topik', "%{$search}%")
                        ->orWhereHas('course', fn ($c) => $c->whereLike('nama', "%{$search}%"));
                });
            })
            ->when(in_array($status, ['belum_dibuka', 'dibuka', 'ditutup'], true), fn ($q) => $q->where('presensi_status', $status))
            ->orderByDesc('tanggal')
            ->orderByDesc('jam_mulai')
            ->paginate(10)
            ->withQueryString();

        return view('presence.index', compact('schedules', 'teacher'));
    }

    public function show(Schedule $schedule)
    {
        $this->authorizeSchedule($schedule);

        $schedule->load(['course.students.user', 'attendances']);

        return view('presence.show', [
            'schedule' => $schedule,
            'students' => $schedule->course->students->sortBy('user.name'),
            'attendances' => $schedule->attendances->keyBy('student_id'),
        ]);
    }

    /** Buka presensi: mahasiswa peserta kelas baru bisa absen setelah ini. */
    public function open(Schedule $schedule)
    {
        $teacher = $this->teacher();
        $this->authorizeSchedule($schedule);

        if ($teacher->status !== 'aktif') {
            return back()->with('error', 'Status dosen Anda sedang nonaktif. Hubungi admin.');
        }

        if ($schedule->isPresensiDibuka()) {
            return back()->with('error', 'Presensi sudah dibuka.');
        }

        $schedule->update([
            'presensi_status' => 'dibuka',
            'presensi_dibuka_pada' => now(),
            'presensi_ditutup_pada' => null,
        ]);

        return back()->with('success', 'Presensi dibuka. Mahasiswa sekarang bisa melakukan absensi.');
    }

    /** Tutup presensi: mahasiswa yang belum absen otomatis dicatat alpa. */
    public function close(Schedule $schedule)
    {
        $this->authorizeSchedule($schedule);

        if (! $schedule->isPresensiDibuka()) {
            return back()->with('error', 'Presensi belum dibuka.');
        }

        DB::transaction(function () use ($schedule) {
            $sudahAda = $schedule->attendances()->pluck('student_id');

            $schedule->course->students()
                ->whereNotIn('students.id', $sudahAda)
                ->pluck('students.id')
                ->each(fn ($studentId) => $schedule->attendances()->create([
                    'student_id' => $studentId,
                    'status' => 'alpa',
                ]));

            $schedule->update([
                'presensi_status' => 'ditutup',
                'presensi_ditutup_pada' => now(),
            ]);
        });

        return back()->with('success', 'Presensi ditutup. Mahasiswa yang belum absen dicatat alpa.');
    }

    /** Ubah status kehadiran satu mahasiswa (misalnya menjadi izin atau sakit). */
    public function updateStatus(Request $request, Schedule $schedule, Student $student)
    {
        $this->authorizeSchedule($schedule);

        abort_unless(
            $schedule->course->students()->whereKey($student->id)->exists(),
            404,
            'Mahasiswa ini bukan peserta kelas.'
        );

        $validated = $request->validate([
            'status' => ['required', 'in:'.implode(',', Attendance::STATUSES)],
        ], [
            'status.required' => 'Status kehadiran wajib dipilih.',
            'status.in' => 'Status kehadiran tidak valid.',
        ]);

        $attendance = Attendance::firstOrNew([
            'schedule_id' => $schedule->id,
            'student_id' => $student->id,
        ]);

        $attendance->status = $validated['status'];

        if ($validated['status'] !== 'hadir') {
            $attendance->waktu_absen = null;
        } elseif (! $attendance->waktu_absen) {
            $attendance->waktu_absen = now();
        }

        $attendance->save();

        return back()->with('success', "Kehadiran {$student->user->name} diubah menjadi {$validated['status']}.");
    }

    private function teacher(): Teacher
    {
        return auth()->user()->teacher
            ?? abort(403, 'Akun Anda belum terhubung ke data dosen. Hubungi admin.');
    }

    private function authorizeSchedule(Schedule $schedule): void
    {
        abort_unless(
            $schedule->course->teacher_id === $this->teacher()->id,
            403,
            'Anda bukan dosen pengampu kelas ini.'
        );
    }
}
