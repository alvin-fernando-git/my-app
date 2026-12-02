<?php

namespace Tests\Feature\Les;

use App\Models\Attendance;
use App\Models\Course;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PresenceTest extends TestCase
{
    use RefreshDatabase;

    /** Dosen + kelas + 3 mahasiswa peserta + 1 jadwal. */
    private function setUpClass(): array
    {
        $teacher = Teacher::factory()->create();
        $course = Course::factory()->create(['teacher_id' => $teacher->id]);
        $students = Student::factory()->count(3)->aktif()->create();
        $course->students()->attach($students);
        $schedule = Schedule::factory()->create(['course_id' => $course->id, 'topik' => 'Topik Saya']);

        return [$teacher->user, $schedule, $students];
    }

    public function test_only_dosen_can_open_presence_pages(): void
    {
        [, $schedule] = $this->setUpClass();

        foreach ([User::factory()->admin()->create(), User::factory()->mahasiswa()->create()] as $user) {
            $this->actingAs($user)->get('/presensi')->assertForbidden();
            $this->actingAs($user)->post("/presensi/{$schedule->id}/buka")->assertForbidden();
        }
    }

    public function test_dosen_without_teacher_profile_is_forbidden(): void
    {
        $this->actingAs(User::factory()->dosen()->create())->get('/presensi')->assertForbidden();
    }

    public function test_index_lists_only_own_schedules(): void
    {
        [$dosen] = $this->setUpClass();
        Schedule::factory()->create(['topik' => 'Topik Dosen Lain']);

        $this->actingAs($dosen)->get('/presensi')
            ->assertOk()
            ->assertSee('Topik Saya')
            ->assertDontSee('Topik Dosen Lain');
    }

    public function test_dosen_can_open_presence(): void
    {
        [$dosen, $schedule] = $this->setUpClass();

        $this->actingAs($dosen)->post("/presensi/{$schedule->id}/buka")->assertSessionHas('success');

        $schedule->refresh();
        $this->assertSame('dibuka', $schedule->presensi_status);
        $this->assertNotNull($schedule->presensi_dibuka_pada);
        $this->assertNull($schedule->presensi_ditutup_pada);
    }

    public function test_opening_twice_shows_error(): void
    {
        [$dosen, $schedule] = $this->setUpClass();

        $this->actingAs($dosen)->post("/presensi/{$schedule->id}/buka");
        $this->actingAs($dosen)->post("/presensi/{$schedule->id}/buka")->assertSessionHas('error');
    }

    public function test_other_dosen_cannot_manage_the_schedule(): void
    {
        [, $schedule] = $this->setUpClass();
        $other = Teacher::factory()->create()->user;

        $this->actingAs($other)->get("/presensi/{$schedule->id}")->assertForbidden();
        $this->actingAs($other)->post("/presensi/{$schedule->id}/buka")->assertForbidden();
        $this->actingAs($other)->post("/presensi/{$schedule->id}/tutup")->assertForbidden();

        $this->assertSame('belum_dibuka', $schedule->refresh()->presensi_status);
    }

    public function test_closing_marks_students_without_record_as_alpa(): void
    {
        [$dosen, $schedule, $students] = $this->setUpClass();

        $this->actingAs($dosen)->post("/presensi/{$schedule->id}/buka");
        Attendance::factory()->create(['schedule_id' => $schedule->id, 'student_id' => $students[0]->id, 'status' => 'hadir']);

        $this->actingAs($dosen)->post("/presensi/{$schedule->id}/tutup")->assertSessionHas('success');

        $schedule->refresh();
        $this->assertSame('ditutup', $schedule->presensi_status);
        $this->assertNotNull($schedule->presensi_ditutup_pada);
        $this->assertSame(1, $schedule->attendances()->where('status', 'hadir')->count());
        $this->assertSame(2, $schedule->attendances()->where('status', 'alpa')->count());
    }

    public function test_cannot_close_presence_that_is_not_open(): void
    {
        [$dosen, $schedule] = $this->setUpClass();

        $this->actingAs($dosen)->post("/presensi/{$schedule->id}/tutup")->assertSessionHas('error');

        $this->assertDatabaseCount('attendances', 0);
    }

    public function test_dosen_can_reopen_closed_presence(): void
    {
        [$dosen, $schedule] = $this->setUpClass();

        $this->actingAs($dosen)->post("/presensi/{$schedule->id}/buka");
        $this->actingAs($dosen)->post("/presensi/{$schedule->id}/tutup");
        $this->actingAs($dosen)->get("/presensi/{$schedule->id}")->assertSee('Buka Kembali Presensi');
        $this->actingAs($dosen)->post("/presensi/{$schedule->id}/buka")->assertSessionHas('success');

        $schedule->refresh();
        $this->assertSame('dibuka', $schedule->presensi_status);
        $this->assertNull($schedule->presensi_ditutup_pada);
    }

    public function test_dosen_can_change_student_status(): void
    {
        [$dosen, $schedule, $students] = $this->setUpClass();

        $this->actingAs($dosen)->put("/presensi/{$schedule->id}/mahasiswa/{$students[0]->id}", ['status' => 'sakit'])
            ->assertSessionHas('success');
        $attendance = Attendance::where('student_id', $students[0]->id)->first();
        $this->assertSame('sakit', $attendance->status);
        $this->assertNull($attendance->waktu_absen);

        $this->actingAs($dosen)->put("/presensi/{$schedule->id}/mahasiswa/{$students[0]->id}", ['status' => 'hadir']);
        $attendance->refresh();
        $this->assertSame('hadir', $attendance->status);
        $this->assertNotNull($attendance->waktu_absen);
        $this->assertDatabaseCount('attendances', 1);
    }

    public function test_invalid_status_and_non_participant_are_rejected(): void
    {
        [$dosen, $schedule, $students] = $this->setUpClass();
        $outsider = Student::factory()->create();

        $this->actingAs($dosen)->put("/presensi/{$schedule->id}/mahasiswa/{$students[0]->id}", ['status' => 'terbang'])
            ->assertSessionHasErrors('status');
        $this->actingAs($dosen)->put("/presensi/{$schedule->id}/mahasiswa/{$outsider->id}", ['status' => 'hadir'])
            ->assertNotFound();

        $this->assertDatabaseCount('attendances', 0);
    }

    public function test_show_page_renders_recap(): void
    {
        [$dosen, $schedule, $students] = $this->setUpClass();
        Attendance::factory()->create(['schedule_id' => $schedule->id, 'student_id' => $students[0]->id, 'status' => 'hadir']);

        $this->actingAs($dosen)->get("/presensi/{$schedule->id}")
            ->assertOk()
            ->assertSee($students[0]->user->name)
            ->assertSee($students[1]->user->name)
            ->assertSee('Belum absen')
            ->assertSee('Buka Presensi')
            ->assertSee('1/3 hadir');
    }

    public function test_admin_sees_attendance_recap_on_schedule_detail(): void
    {
        [, $schedule, $students] = $this->setUpClass();
        Attendance::factory()->create(['schedule_id' => $schedule->id, 'student_id' => $students[0]->id, 'status' => 'izin']);

        $this->actingAs(User::factory()->admin()->create())->get("/schedules/{$schedule->id}")
            ->assertOk()
            ->assertSee($students[0]->user->name)
            ->assertSee('Izin');
    }

    public function test_dosen_menu_and_dashboard_show_presence_link(): void
    {
        [$dosen, $schedule] = $this->setUpClass();
        $schedule->update(['tanggal' => now()->toDateString()]);

        $this->actingAs($dosen)->get('/dashboard')
            ->assertOk()
            ->assertSee('Presensi')
            ->assertSee(route('presence.show', $schedule), false);
    }

    public function test_inactive_dosen_cannot_open_presence(): void
    {
        [$dosen, $schedule] = $this->setUpClass();
        $dosen->teacher->update(['status' => 'nonaktif']);

        $this->actingAs($dosen)->post("/presensi/{$schedule->id}/buka")
            ->assertSessionHas('error');

        $this->assertSame('belum_dibuka', $schedule->refresh()->presensi_status);
    }
}
