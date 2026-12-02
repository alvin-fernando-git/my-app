<?php

namespace App\Http\Controllers;

use App\Http\Requests\CourseRequest;
use App\Models\Course;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $courses = Course::with('teacher.user')
            ->withCount(['students', 'schedules'])
            ->when($search !== '', fn ($query) => $query->whereLike('nama', "%{$search}%"))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.create', $this->formData());
    }

    public function store(CourseRequest $request)
    {
        $data = $request->validated();

        $course = Course::create([
            'nama' => $data['nama'],
            'teacher_id' => $data['teacher_id'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'status' => $data['status'],
        ]);
        $course->students()->sync($data['student_ids'] ?? []);

        return redirect()->route('courses.index')
            ->with('success', "Kelas \"{$course->nama}\" berhasil ditambahkan.");
    }

    public function show(Course $course)
    {
        $course->load([
            'teacher.user',
            'students.user',
            'schedules' => fn ($q) => $q->orderBy('tanggal')->orderBy('jam_mulai'),
        ]);

        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        $course->load('students');

        return view('courses.edit', ['course' => $course] + $this->formData($course));
    }

    public function update(CourseRequest $request, Course $course)
    {
        $data = $request->validated();

        $course->update([
            'nama' => $data['nama'],
            'teacher_id' => $data['teacher_id'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'status' => $data['status'],
        ]);
        $course->students()->sync($data['student_ids'] ?? []);

        return redirect()->route('courses.index')
            ->with('success', "Kelas \"{$course->nama}\" berhasil diperbarui.");
    }

    public function destroy(Course $course)
    {
        $nama = $course->nama;
        $course->delete(); // jadwal dan peserta ikut terhapus (cascade)

        return redirect()->route('courses.index')
            ->with('success', "Kelas \"{$nama}\" berhasil dihapus.");
    }

    /** Pilihan dosen dan mahasiswa aktif (plus data yang sudah terpilih saat edit agar tidak hilang). */
    private function formData(?Course $course = null): array
    {
        $enrolledIds = $course?->students->pluck('id')->all() ?? [];

        return [
            'teachers' => Teacher::with('user')
                ->where(function ($query) use ($course) {
                    $query->where('status', 'aktif');
                    if ($course) {
                        $query->orWhere('id', $course->teacher_id);
                    }
                })
                ->get()
                ->sortBy('user.name'),
            'students' => Student::with('user')
                ->where(function ($query) use ($enrolledIds) {
                    $query->where('status', 'aktif');
                    if (! empty($enrolledIds)) {
                        $query->orWhereIn('id', $enrolledIds);
                    }
                })
                ->get()
                ->sortBy('user.name'),
        ];
    }
}
