<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /** Isi dashboard berbeda untuk admin, dosen, dan mahasiswa. */
    public function index(Request $request)
    {
        $user = $request->user();
        $today = now()->toDateString();

        if ($user->isAdmin()) {
            return view('dashboard', [
                'stats' => [
                    ['label' => 'Mahasiswa', 'value' => Student::count(), 'href' => route('students.index')],
                    ['label' => 'Dosen', 'value' => Teacher::count(), 'href' => route('teachers.index')],
                    ['label' => 'Kelas Les', 'value' => Course::count(), 'href' => route('courses.index')],
                    ['label' => 'Jadwal Mendatang', 'value' => Schedule::whereDate('tanggal', '>=', $today)->count(), 'href' => route('schedules.index')],
                ],
                'schedules' => Schedule::with('course.teacher.user')
                    ->whereDate('tanggal', '>=', $today)
                    ->orderBy('tanggal')->orderBy('jam_mulai')
                    ->limit(5)->get(),
                'heading' => 'Jadwal mendatang',
            ]);
        }

        if ($user->isDosen()) {
            $teacher = $user->teacher;
            $baseQuery = fn () => Schedule::with('course')
                ->whereHas('course', fn ($q) => $q->where('teacher_id', $teacher->id));

            $schedules = $teacher
                ? $baseQuery()->whereDate('tanggal', $today)->orderBy('jam_mulai')->get()
                : collect();

            $openPresences = $teacher
                ? $baseQuery()->where('presensi_status', 'dibuka')->orderBy('tanggal')->orderBy('jam_mulai')->get()
                : collect();

            $upcomingSchedules = $teacher
                ? $baseQuery()->whereDate('tanggal', '>', $today)->orderBy('tanggal')->orderBy('jam_mulai')->limit(5)->get()
                : collect();

            return view('dashboard', [
                'stats' => $teacher ? [
                    ['label' => 'Kelas Diampu', 'value' => $teacher->courses()->count(), 'href' => route('presence.index')],
                    ['label' => 'Jadwal Hari Ini', 'value' => $schedules->count(), 'href' => route('presence.index')],
                    ['label' => 'Presensi Dibuka', 'value' => $openPresences->count(), 'href' => route('presence.index', ['presensi_status' => 'dibuka'])],
                ] : [],
                'schedules' => $schedules,
                'openPresences' => $openPresences,
                'upcomingSchedules' => $upcomingSchedules,
                'heading' => 'Jadwal mengajar hari ini',
                'missingProfile' => $teacher === null,
                'inactiveProfile' => $teacher !== null && $teacher->status !== 'aktif',
            ]);
        }

        $student = $user->student;
        $baseQuery = fn () => Schedule::with([
            'course.teacher.user',
            'attendances' => fn ($q) => $q->where('student_id', $student->id),
        ])->whereHas('course.students', fn ($q) => $q->where('students.id', $student->id));

        $schedules = $student
            ? $baseQuery()->whereDate('tanggal', $today)->orderBy('jam_mulai')->get()
            : collect();

        $openPresences = $student
            ? $baseQuery()->where('presensi_status', 'dibuka')->orderBy('tanggal')->orderBy('jam_mulai')->get()
            : collect();

        $upcomingSchedules = $student
            ? $baseQuery()->whereDate('tanggal', '>', $today)->orderBy('tanggal')->orderBy('jam_mulai')->limit(5)->get()
            : collect();

        return view('dashboard', [
            'stats' => $student ? [
                ['label' => 'Kelas Diikuti', 'value' => $student->courses()->count(), 'href' => route('attendance.index')],
                ['label' => 'Jadwal Hari Ini', 'value' => $schedules->count(), 'href' => route('attendance.index')],
                ['label' => 'Presensi Dibuka', 'value' => $openPresences->count(), 'href' => route('attendance.index')],
            ] : [],
            'schedules' => $schedules,
            'openPresences' => $openPresences,
            'upcomingSchedules' => $upcomingSchedules,
            'heading' => 'Jadwal les hari ini',
            'missingProfile' => $student === null,
            'inactiveProfile' => $student !== null && $student->status !== 'aktif',
        ]);
    }
}
