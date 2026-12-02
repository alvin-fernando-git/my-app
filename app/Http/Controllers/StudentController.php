<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudentRequest;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $students = Student::with('user')
            ->withCount('courses')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereLike('nim', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->whereLike('name', "%{$search}%"));
                });
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(StudentRequest $request)
    {
        $data = $request->validated();

        // Akun login (users) dan profil mahasiswa (students) dibuat sekaligus.
        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['nama'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'mahasiswa',
            ]);
            $user->forceFill(['email_verified_at' => now()])->save();

            $user->student()->create(Arr::only($data, ['nim', 'nomor_telepon', 'alamat', 'status']));
        });

        return redirect()->route('students.index')
            ->with('success', "Mahasiswa \"{$data['nama']}\" berhasil ditambahkan.");
    }

    public function show(Student $student)
    {
        $student->load(['user', 'courses.teacher.user']);

        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $student->load('user');

        return view('students.edit', compact('student'));
    }

    public function update(StudentRequest $request, Student $student)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $student) {
            $user = $student->user;
            $user->fill(['name' => $data['nama'], 'email' => $data['email']]);

            if (! empty($data['password'])) {
                $user->password = $data['password'];
            }

            $user->save();
            $student->update(Arr::only($data, ['nim', 'nomor_telepon', 'alamat', 'status']));
        });

        return redirect()->route('students.index')
            ->with('success', "Mahasiswa \"{$data['nama']}\" berhasil diperbarui.");
    }

    public function destroy(Student $student)
    {
        $nama = $student->user->name;

        // Menghapus akun ikut menghapus profil mahasiswa, keikutsertaan kelas, dan data absensinya (cascade).
        $student->user->delete();

        return redirect()->route('students.index')
            ->with('success', "Mahasiswa \"{$nama}\" berhasil dihapus.");
    }
}
