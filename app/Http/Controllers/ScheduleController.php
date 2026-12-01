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
        $schedules = Schedule::with('course.teacher.user')
            ->when($request->query('search'), function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->whereLike('topik', "%{$search}%")
                        ->orWhereHas('course', fn ($c) => $c->whereLike('nama', "%{$search}%"));
                });
            })
            ->when($request->query('mode'), fn ($query, $mode) => $query->where('mode', $mode))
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
        $schedule->load(['course.teacher.user', 'attendances.student.user']);

        return view('schedules.show', compact('schedule'));
    }

    public function edit(Schedule $schedule)
    {
        return view('schedules.edit', ['schedule' => $schedule] + $this->formData());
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

    /** Pilihan kelas aktif untuk form tambah/ubah. */
    private function formData(): array
    {
        return [
            'courses' => Course::with('teacher.user')->where('status', 'aktif')->orderBy('nama')->get(),
        ];
    }
}
