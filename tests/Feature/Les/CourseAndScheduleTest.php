<?php

namespace Tests\Feature\Les;

use App\Models\Course;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseAndScheduleTest extends TestCase
{
    use RefreshDatabase;

    private function scheduleData(Course $course, array $override = []): array
    {
        return array_merge([
            'course_id' => $course->id,
            'topik' => 'Pertemuan 1',
            'tanggal' => now()->addDay()->toDateString(),
            'jam_mulai' => '08:00',
            'jam_selesai' => '09:30',
            'mode' => 'online',
            'link_meeting' => 'https://meet.google.com/abc-defg-hij',
            'lokasi' => '',
        ], $override);
    }

    public function test_admin_can_create_course_with_students(): void
    {
        $admin = User::factory()->admin()->create();
        $teacher = Teacher::factory()->create();
        $students = Student::factory()->count(2)->aktif()->create();

        $this->actingAs($admin)->post('/courses', [
            'nama' => 'Les Web',
            'teacher_id' => $teacher->id,
            'deskripsi' => 'Belajar Laravel',
            'status' => 'aktif',
            'student_ids' => $students->pluck('id')->all(),
        ])->assertRedirect('/courses');

        $course = Course::where('nama', 'Les Web')->first();
        $this->assertSame($teacher->id, $course->teacher_id);
        $this->assertCount(2, $course->students);
    }

    public function test_admin_can_update_course_participants(): void
    {
        $admin = User::factory()->admin()->create();
        $course = Course::factory()->create();
        [$a, $b] = Student::factory()->count(2)->aktif()->create();
        $course->students()->attach($a);

        $this->actingAs($admin)->put("/courses/{$course->id}", [
            'nama' => $course->nama,
            'teacher_id' => $course->teacher_id,
            'status' => 'aktif',
            'student_ids' => [$b->id],
        ])->assertRedirect('/courses');

        $this->assertSame([$b->id], $course->students()->pluck('students.id')->all());
    }

    public function test_course_pages_render_and_checkbox_is_checked(): void
    {
        $admin = User::factory()->admin()->create();
        $course = Course::factory()->create();
        $student = Student::factory()->aktif()->create();
        $course->students()->attach($student);
        Schedule::factory()->create(['course_id' => $course->id]);

        $this->actingAs($admin)->get('/courses')->assertOk()->assertSee($course->nama);
        $this->actingAs($admin)->get('/courses/create')->assertOk();
        $this->actingAs($admin)->get("/courses/{$course->id}")->assertOk()->assertSee($student->nim);

        $html = $this->actingAs($admin)->get("/courses/{$course->id}/edit")->assertOk()->getContent();
        $this->assertMatchesRegularExpression('/<input[^>]*value="'.$student->id.'"[^>]*checked/s', $html);
    }

    public function test_deleting_course_removes_its_schedules(): void
    {
        $admin = User::factory()->admin()->create();
        $schedule = Schedule::factory()->create();

        $this->actingAs($admin)->delete("/courses/{$schedule->course_id}")->assertRedirect('/courses');

        $this->assertDatabaseMissing('schedules', ['id' => $schedule->id]);
    }

    public function test_admin_can_create_online_schedule(): void
    {
        $admin = User::factory()->admin()->create();
        $course = Course::factory()->create();

        $this->actingAs($admin)->post('/schedules', $this->scheduleData($course))
            ->assertRedirect('/schedules');

        $schedule = Schedule::first();
        $this->assertSame('online', $schedule->mode);
        $this->assertSame('https://meet.google.com/abc-defg-hij', $schedule->link_meeting);
        $this->assertNull($schedule->lokasi);
    }

    public function test_admin_can_create_tatap_muka_schedule_and_unused_field_is_cleared(): void
    {
        $admin = User::factory()->admin()->create();
        $course = Course::factory()->create();

        $this->actingAs($admin)->post('/schedules', $this->scheduleData($course, [
            'mode' => 'tatap_muka', 'lokasi' => 'Ruang Lab 2', 'link_meeting' => 'https://zoom.us/j/123',
        ]))->assertRedirect('/schedules');

        $schedule = Schedule::first();
        $this->assertSame('Ruang Lab 2', $schedule->lokasi);
        $this->assertNull($schedule->link_meeting);
    }

    public function test_online_requires_link_and_tatap_muka_requires_location(): void
    {
        $admin = User::factory()->admin()->create();
        $course = Course::factory()->create();

        $this->actingAs($admin)->post('/schedules', $this->scheduleData($course, ['link_meeting' => '']))
            ->assertSessionHasErrors('link_meeting');

        $this->actingAs($admin)->post('/schedules', $this->scheduleData($course, ['mode' => 'tatap_muka', 'lokasi' => '']))
            ->assertSessionHasErrors('lokasi');

        $this->assertDatabaseCount('schedules', 0);
    }

    public function test_end_time_must_be_after_start_time(): void
    {
        $admin = User::factory()->admin()->create();
        $course = Course::factory()->create();

        $this->actingAs($admin)->post('/schedules', $this->scheduleData($course, ['jam_mulai' => '10:00', 'jam_selesai' => '09:00']))
            ->assertSessionHasErrors('jam_selesai');
    }

    public function test_admin_can_update_and_switch_mode(): void
    {
        $admin = User::factory()->admin()->create();
        $schedule = Schedule::factory()->online()->create();

        $this->actingAs($admin)->put("/schedules/{$schedule->id}", $this->scheduleData($schedule->course, [
            'mode' => 'tatap_muka', 'lokasi' => 'Ruang 301', 'topik' => 'Diubah',
        ]))->assertRedirect('/schedules');

        $schedule->refresh();
        $this->assertSame('tatap_muka', $schedule->mode);
        $this->assertSame('Ruang 301', $schedule->lokasi);
        $this->assertNull($schedule->link_meeting);
        $this->assertSame('Diubah', $schedule->topik);
    }

    public function test_schedule_pages_render(): void
    {
        $admin = User::factory()->admin()->create();
        $online = Schedule::factory()->online()->create(['topik' => 'Topik Online']);
        $offline = Schedule::factory()->tatapMuka()->create(['topik' => 'Topik Offline']);

        $this->actingAs($admin)->get('/schedules')->assertOk()->assertSee('Topik Online')->assertSee('Topik Offline');
        $this->actingAs($admin)->get('/schedules?mode=online')->assertSee('Topik Online')->assertDontSee('Topik Offline');
        $this->actingAs($admin)->get('/schedules/create?course_id='.$online->course_id)->assertOk()
            ->assertSee('<option value="'.$online->course_id.'" selected', false);
        $this->actingAs($admin)->get("/schedules/{$online->id}")->assertOk()->assertSee('meet.google.com');
        $this->actingAs($admin)->get("/schedules/{$offline->id}")->assertOk()->assertSee('Ruang Lab 2');
        $this->actingAs($admin)->get("/schedules/{$online->id}/edit")->assertOk()->assertSee('value="08:00"', false);
    }

    public function test_admin_can_delete_schedule(): void
    {
        $admin = User::factory()->admin()->create();
        $schedule = Schedule::factory()->create();

        $this->actingAs($admin)->delete("/schedules/{$schedule->id}")->assertRedirect('/schedules');

        $this->assertDatabaseMissing('schedules', ['id' => $schedule->id]);
    }

    public function test_edit_forms_preserve_inactive_assigned_records(): void
    {
        $admin = User::factory()->admin()->create();
        $inactiveTeacher = Teacher::factory()->create(['status' => 'nonaktif']);
        $inactiveStudent = Student::factory()->create(['status' => 'nonaktif']);
        $course = Course::factory()->create(['teacher_id' => $inactiveTeacher->id, 'status' => 'nonaktif']);
        $course->students()->attach($inactiveStudent);
        $schedule = Schedule::factory()->create(['course_id' => $course->id]);

        $this->actingAs($admin)->get("/courses/{$course->id}/edit")
            ->assertOk()
            ->assertSee($inactiveTeacher->nidn)
            ->assertSee($inactiveStudent->nim);

        $this->actingAs($admin)->get("/schedules/{$schedule->id}/edit")
            ->assertOk()
            ->assertSee($course->nama);
    }

    public function test_admin_schedule_detail_lists_enrolled_students_without_attendance(): void
    {
        $admin = User::factory()->admin()->create();
        $course = Course::factory()->create();
        $student = Student::factory()->aktif()->create();
        $course->students()->attach($student);
        $schedule = Schedule::factory()->create(['course_id' => $course->id]);

        $this->actingAs($admin)->get("/schedules/{$schedule->id}")
            ->assertOk()
            ->assertSee($student->user->name)
            ->assertSee('Belum absen');
    }
}
