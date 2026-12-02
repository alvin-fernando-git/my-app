<?php

namespace App\Http\Controllers;

use App\Http\Requests\TeacherRequest;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $teachers = Teacher::with('user')
            ->withCount('courses')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereLike('nidn', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->whereLike('name', "%{$search}%"));
                });
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('teachers.create');
    }

    public function store(TeacherRequest $request)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['nama'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'dosen',
            ]);
            $user->forceFill(['email_verified_at' => now()])->save();

            $user->teacher()->create(Arr::only($data, ['nidn', 'nomor_telepon', 'alamat', 'status']));
        });

        return redirect()->route('teachers.index')
            ->with('success', "Dosen \"{$data['nama']}\" berhasil ditambahkan.");
    }

    public function show(Teacher $teacher)
    {
        $teacher->load(['user', 'courses' => fn ($q) => $q->withCount('students')]);

        return view('teachers.show', compact('teacher'));
    }

    public function edit(Teacher $teacher)
    {
        $teacher->load('user');

        return view('teachers.edit', compact('teacher'));
    }

    public function update(TeacherRequest $request, Teacher $teacher)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $teacher) {
            $user = $teacher->user;
            $user->fill(['name' => $data['nama'], 'email' => $data['email']]);

            if (! empty($data['password'])) {
                $user->password = $data['password'];
            }

            $user->save();
            $teacher->update(Arr::only($data, ['nidn', 'nomor_telepon', 'alamat', 'status']));
        });

        return redirect()->route('teachers.index')
            ->with('success', "Dosen \"{$data['nama']}\" berhasil diperbarui.");
    }

    public function destroy(Teacher $teacher)
    {
        // Dosen yang masih mengampu kelas tidak boleh dihapus (kelas butuh dosen pengampu).
        if ($teacher->courses()->exists()) {
            return redirect()->route('teachers.index')
                ->with('error', 'Dosen ini masih mengampu kelas. Pindahkan atau hapus kelasnya terlebih dahulu.');
        }

        $nama = $teacher->user->name;
        $teacher->user->delete();

        return redirect()->route('teachers.index')
            ->with('success', "Dosen \"{$nama}\" berhasil dihapus.");
    }
}
