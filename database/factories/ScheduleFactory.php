<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Schedule;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Schedule>
 */
class ScheduleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'topik' => fake()->sentence(4),
            'tanggal' => now()->addDays(fake()->numberBetween(1, 14))->toDateString(),
            'jam_mulai' => '08:00',
            'jam_selesai' => '09:30',
            'mode' => 'online',
            'lokasi' => null,
            'link_meeting' => 'https://meet.google.com/abc-defg-hij',
        ];
    }

    public function online(): static
    {
        return $this->state(fn (array $attributes) => [
            'mode' => 'online',
            'lokasi' => null,
            'link_meeting' => 'https://meet.google.com/abc-defg-hij',
        ]);
    }

    public function tatapMuka(): static
    {
        return $this->state(fn (array $attributes) => [
            'mode' => 'tatap_muka',
            'lokasi' => 'Ruang Lab 2',
            'link_meeting' => null,
        ]);
    }
}
