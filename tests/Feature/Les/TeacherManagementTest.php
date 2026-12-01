<?php

namespace Tests\Feature\Les;

use App\Models\Course;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_add_teacher_with_dosen_role(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/teachers', [
            'nama' => 'Budi Santoso',
            'email' => 'budi@les.test',
            'password' => 'rahasia123',
            'nidn' => '0711018801',
            'nomor_telepon' => '081234567801',
            'alamat' => 'Surabaya',
            'status' => 'aktif',
        ])->assertRedirect('/teachers');

        $user = User::where('email', 'budi@les.test')->first();
        $this->assertSame('dosen', $user->role);
        $this->assertSame('0711018801', $user->teacher->nidn);
    }

    public function test_nidn_must_be_unique(): void
    {
        $admin = User::factory()->admin()->create();
        Teacher::factory()->create(['nidn' => '0711018801']);

        $this->actingAs($admin)->post('/teachers', [
            'nama' => 'Lain', 'email' => 'lain@les.test', 'password' => 'rahasia123',
            'nidn' => '0711018801', 'nomor_telepon' => '0812', 'alamat' => 'x', 'status' => 'aktif',
        ])->assertSessionHasErrors('nidn');
    }

    public function test_teacher_with_courses_cannot_be_deleted(): void
    {
        $admin = User::factory()->admin()->create();
        $teacher = Teacher::factory()->create();
        Course::factory()->create(['teacher_id' => $teacher->id]);

        $this->actingAs($admin)->delete("/teachers/{$teacher->id}")
            ->assertRedirect('/teachers')
            ->assertSessionHas('error');

        $this->assertDatabaseHas('teachers', ['id' => $teacher->id]);
    }

    public function test_teacher_without_courses_can_be_deleted(): void
    {
        $admin = User::factory()->admin()->create();
        $teacher = Teacher::factory()->create();

        $this->actingAs($admin)->delete("/teachers/{$teacher->id}")->assertSessionHas('success');

        $this->assertDatabaseMissing('teachers', ['id' => $teacher->id]);
        $this->assertDatabaseMissing('users', ['id' => $teacher->user_id]);
    }

    public function test_pages_render(): void
    {
        $admin = User::factory()->admin()->create();
        $teacher = Teacher::factory()->create();
        Course::factory()->create(['teacher_id' => $teacher->id]);

        $this->actingAs($admin)->get('/teachers')->assertOk()->assertSee($teacher->nidn);
        $this->actingAs($admin)->get('/teachers/create')->assertOk();
        $this->actingAs($admin)->get("/teachers/{$teacher->id}/edit")->assertOk();
        $this->actingAs($admin)->get("/teachers/{$teacher->id}")->assertOk();
    }
}
