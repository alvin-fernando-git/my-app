<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $teachers = Teacher::orderBy('id')->get();
        $students = Student::where('status', 'aktif')->orderBy('id')->get();

        $kelas = [
            ['Les Pemrograman Web (PHP)', 'Dasar HTML, PHP, dan Laravel untuk pemula.'],
            ['Les Struktur Data dan Algoritma', 'Latihan struktur data dan algoritma dengan bahasa C.'],
            ['Les Basis Data PostgreSQL', 'Perancangan database, SQL, dan PL/pgSQL.'],
            ['Les Bahasa Inggris untuk IT', 'Percakapan dan penulisan teknis bahasa Inggris.'],
        ];

        foreach ($kelas as $i => [$nama, $deskripsi]) {
            $course = Course::updateOrCreate(
                ['nama' => $nama],
                [
                    'teacher_id' => $teachers[$i % $teachers->count()]->id,
                    'deskripsi' => $deskripsi,
                    'status' => 'aktif',
                ]
            );

            // Setiap kelas diikuti 6 mahasiswa (bergeser agar tiap kelas pesertanya berbeda)
            $course->students()->sync(
                $students->slice($i * 2, 6)->pluck('id')->all()
            );
        }
    }
}
