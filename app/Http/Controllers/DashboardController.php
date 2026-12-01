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
                    'Mahasiswa' => Student::count(),
                    'Dosen' => Teacher::count(),
                    'Kelas' => Course::count(),
                    'Jadwal Mendatang' => Schedule::whereDate('tanggal', '>=', $today)->count(),
                ],
                'schedules' => Schedule::with('course')
                    ->whereDate('tanggal', '>=', $today)
                    ->orderBy('tanggal')->orderBy('jam_mulai')
                    ->limit(5)->get(),
                'heading' => 'Jadwal mendatang',
            ]);
        }

        if ($user->isDosen()) {
            $schedules = $user->teacher
                ? Schedule::with('course')
                    ->whereHas('course', fn ($q) => $q->where('teacher_id', $user->teacher->id))
                    ->whereDate('tanggal', $today)
                    ->orderBy('jam_mulai')->get()
                : collect();

            return view('dashboard', [
                'stats' => [],
                'schedules' => $schedules,
                'heading' => 'Jadwal mengajar hari ini',
                'missingProfile' => $user->teacher === null,
            ]);
        }

        $schedules = $user->student
            ? Schedule::with('course')
                ->whereHas('course.students', fn ($q) => $q->where('students.id', $user->student->id))
                ->whereDate('tanggal', $today)
                ->orderBy('jam_mulai')->get()
            : collect();

        return view('dashboard', [
            'stats' => [],
            'schedules' => $schedules,
            'heading' => 'Jadwal les hari ini',
            'missingProfile' => $user->student === null,
        ]);
    }
}
