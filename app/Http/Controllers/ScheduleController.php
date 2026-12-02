<?php

namespace App\Http\Controllers;

use App\Http\Requests\ScheduleRequest;
use App\Models\Course;
use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $mode = $request->query('mode');

        $schedules = Schedule::with('course.teacher.user')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereLike('topik', "%{$search}%")
                        ->orWhereHas('course', fn ($c) => $c->whereLike('nama', "%{$search}%"));
                });
            })
            ->when($mode, fn ($query) => $query->where('mode', $mode))
            ->orderByDesc('tanggal')
            ->orderByDesc('jam_mulai')
            ->paginate(10)
            ->withQueryString();

        return view('schedules.index', compact('schedules'));
    }

    public function create()
    {
        return view('schedules.create', $this->formData());
    }

    public function store(ScheduleRequest $request)
    {
        $schedule = Schedule::create($request->scheduleData());

        return redirect()->route('schedules.index')
            ->with('success', "Jadwal \"{$schedule->topik}\" berhasil ditambahkan.");
    }

    public function show(Schedule $schedule)
    {
        $schedule->load(['course.teacher.user', 'course.students.user', 'attendances.student.user']);

        return view('schedules.show', [
            'schedule' => $schedule,
            'students' => $schedule->course->students->sortBy('user.name'),
            'attendances' => $schedule->attendances->keyBy('student_id'),
        ]);
    }

    public function edit(Schedule $schedule)
    {
        return view('schedules.edit', ['schedule' => $schedule] + $this->formData($schedule));
    }

    public function update(ScheduleRequest $request, Schedule $schedule)
    {
        $schedule->update($request->scheduleData());

        return redirect()->route('schedules.index')
            ->with('success', "Jadwal \"{$schedule->topik}\" berhasil diperbarui.");
    }

    public function destroy(Schedule $schedule)
    {
        $topik = $schedule->topik;
        $schedule->delete();

        return redirect()->route('schedules.index')
            ->with('success', "Jadwal \"{$topik}\" berhasil dihapus.");
    }

    /** Pilihan kelas aktif (plus kelas jadwal saat edit). */
    private function formData(?Schedule $schedule = null): array
    {
        return [
            'courses' => Course::with('teacher.user')
                ->where(function ($query) use ($schedule) {
                    $query->where('status', 'aktif');
                    if ($schedule) {
                        $query->orWhere('id', $schedule->course_id);
                    }
                })
                ->orderBy('nama')
                ->get(),
        ];
    }
}
