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

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    /** Kelas dengan 2 mahasiswa peserta dan 1 jadwal yang presensinya sudah dibuka. */
    private function setUpOpenClass(string $presensi = 'dibuka'): array
    {
        $teacher = Teacher::factory()->create();
        $course = Course::factory()->create(['teacher_id' => $teacher->id]);
        [$a, $b] = Student::factory()->count(2)->aktif()->create();
        $course->students()->attach([$a->id, $b->id]);
        $schedule = Schedule::factory()->create([
            'course_id' => $course->id,
            'topik' => 'Topik Kelas Saya',
            'presensi_status' => $presensi,
        ]);

        return [$schedule, $a, $b, $teacher];
    }

    public function test_only_mahasiswa_can_open_attendance_page(): void
    {
        $this->get('/absensi')->assertRedirect('/login');

        foreach ([User::factory()->admin()->create(), User::factory()->dosen()->create()] as $user) {
            $this->actingAs($user)->get('/absensi')->assertForbidden();
        }
    }

    public function test_mahasiswa_without_profile_or_inactive_is_forbidden(): void
    {
        $this->actingAs(User::factory()->mahasiswa()->create())->get('/absensi')->assertForbidden();

        $inactive = Student::factory()->create(['status' => 'nonaktif']);
        $this->actingAs($inactive->user)->get('/absensi')->assertForbidden();
    }

    public function test_index_shows_only_own_class_schedules(): void
    {
        [$schedule, $a] = $this->setUpOpenClass();
        Schedule::factory()->create(['topik' => 'Topik Kelas Lain']);

        $this->actingAs($a->user)->get('/absensi')
            ->assertOk()
            ->assertSee('Topik Kelas Saya')
            ->assertDontSee('Topik Kelas Lain')
            ->assertSee('Absen Hadir');
    }

    public function test_index_hides_absen_button_when_presence_is_not_open(): void
    {
        [, $a] = $this->setUpOpenClass('belum_dibuka');

        $this->actingAs($a->user)->get('/absensi')
            ->assertOk()
            ->assertSee('Belum ada presensi yang dibuka dosen.')
            ->assertDontSee('Absen Hadir');
    }

    public function test_mahasiswa_can_attend_when_presence_is_open(): void
    {
        [$schedule, $a] = $this->setUpOpenClass();

        $this->actingAs($a->user)->post("/absensi/{$schedule->id}")->assertSessionHas('success');

        $attendance = Attendance::where('schedule_id', $schedule->id)->where('student_id', $a->id)->first();
        $this->assertSame('hadir', $attendance->status);
        $this->assertNotNull($attendance->waktu_absen);

        // setelah absen, tombol diganti status kehadiran
        $this->actingAs($a->user)->get('/absensi')->assertSee('Kehadiran: Hadir')->assertDontSee('Absen Hadir');
    }

    public function test_cannot_attend_when_presence_is_not_open_or_already_closed(): void
    {
        foreach (['belum_dibuka', 'ditutup'] as $status) {
            [$schedule, $a] = $this->setUpOpenClass($status);

            $this->actingAs($a->user)->post("/absensi/{$schedule->id}")->assertSessionHas('error');

            $this->assertDatabaseMissing('attendances', ['schedule_id' => $schedule->id, 'student_id' => $a->id]);
        }
    }

    public function test_student_outside_the_class_cannot_attend(): void
    {
        [$schedule] = $this->setUpOpenClass();
        $outsider = Student::factory()->aktif()->create();

        $this->actingAs($outsider->user)->post("/absensi/{$schedule->id}")->assertForbidden();

        $this->assertDatabaseCount('attendances', 0);
    }

    public function test_cannot_attend_twice_or_override_izin(): void
    {
        [$schedule, $a, $b] = $this->setUpOpenClass();

        $this->actingAs($a->user)->post("/absensi/{$schedule->id}");
        $this->actingAs($a->user)->post("/absensi/{$schedule->id}")->assertSessionHas('error');
        $this->assertSame(1, Attendance::where('student_id', $a->id)->count());

        Attendance::factory()->create(['schedule_id' => $schedule->id, 'student_id' => $b->id, 'status' => 'izin', 'waktu_absen' => null]);
        $this->actingAs($b->user)->post("/absensi/{$schedule->id}")->assertSessionHas('error');
        $this->assertSame('izin', Attendance::where('student_id', $b->id)->first()->status);
    }

    public function test_alpa_can_become_hadir_when_presence_is_reopened(): void
    {
        [$schedule, $a] = $this->setUpOpenClass();
        Attendance::factory()->create(['schedule_id' => $schedule->id, 'student_id' => $a->id, 'status' => 'alpa', 'waktu_absen' => null]);

        $this->actingAs($a->user)->post("/absensi/{$schedule->id}")->assertSessionHas('success');

        $this->assertSame('hadir', Attendance::where('student_id', $a->id)->first()->status);
        $this->assertSame(1, Attendance::where('student_id', $a->id)->count());
    }

    public function test_full_flow_open_attend_close(): void
    {
        [$schedule, $a, $b, $teacher] = $this->setUpOpenClass('belum_dibuka');

        // 1. mahasiswa belum bisa absen
        $this->actingAs($a->user)->post("/absensi/{$schedule->id}")->assertSessionHas('error');

        // 2. dosen membuka presensi
        $this->actingAs($teacher->user)->post("/presensi/{$schedule->id}/buka")->assertSessionHas('success');

        // 3. mahasiswa A absen
        $this->actingAs($a->user)->post("/absensi/{$schedule->id}")->assertSessionHas('success');

        // 4. dosen menutup: mahasiswa B yang tidak absen menjadi alpa
        $this->actingAs($teacher->user)->post("/presensi/{$schedule->id}/tutup")->assertSessionHas('success');

        $this->assertSame('hadir', Attendance::where('student_id', $a->id)->first()->status);
        $this->assertSame('alpa', Attendance::where('student_id', $b->id)->first()->status);

        // 5. setelah ditutup, tidak ada yang bisa absen lagi
        $this->actingAs($b->user)->post("/absensi/{$schedule->id}")->assertSessionHas('error');
        $this->assertSame('alpa', Attendance::where('student_id', $b->id)->first()->status);
    }

    public function test_dashboard_for_mahasiswa_links_to_attendance(): void
    {
        [$schedule, $a] = $this->setUpOpenClass();
        $schedule->update(['tanggal' => now()->toDateString()]);

        $this->actingAs($a->user)->get('/dashboard')
            ->assertOk()
            ->assertSee('Absen sekarang')
            ->assertSee(route('attendance.index'), false);

        $this->actingAs($a->user)->post("/absensi/{$schedule->id}")->assertSessionHas('success');

        $this->actingAs($a->user)->get('/dashboard')
            ->assertOk()
            ->assertSee('Kehadiran: Hadir')
            ->assertDontSee('Absen sekarang');
    }
}
