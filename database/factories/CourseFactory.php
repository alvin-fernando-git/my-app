<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama' => fake()->randomElement([
                'Les Pemrograman Web', 'Les Struktur Data', 'Les Basis Data', 'Les Bahasa Inggris',
            ]).' '.fake()->numerify('###'),
            'teacher_id' => Teacher::factory(),
            'deskripsi' => fake()->sentence(10),
            'status' => 'aktif',
        ];
    }
}
