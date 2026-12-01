<?php

namespace Tests\Feature\Les;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Volt\Volt;
use Tests\TestCase;

class StudentManagementTest extends TestCase
{
    use RefreshDatabase;

    private function validData(array $override = []): array
    {
        return array_merge([
            'nama' => 'Rina Putri',
            'email' => 'rina@les.test',
            'password' => 'rahasia123',
            'nim' => '3125600099',
            'nomor_telepon' => '081234567890',
            'alamat' => 'Surabaya',
            'status' => 'aktif',
        ], $override);
    }

    public function test_admin_can_add_student_and_account_can_login(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/students', $this->validData())
            ->assertRedirect('/students')
            ->assertSessionHas('success');

        $user = User::where('email', 'rina@les.test')->first();
        $this->assertSame('mahasiswa', $user->role);
        $this->assertNotNull($user->email_verified_at);
        $this->assertSame('3125600099', $user->student->nim);

        // akun baru bisa dipakai login (halaman login starter kit adalah komponen Volt)
        auth()->logout();
        Volt::test('auth.login')
            ->set('email', 'rina@les.test')
            ->set('password', 'rahasia123')
            ->call('login')
            ->assertHasNoErrors()
            ->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticatedAs($user);
    }

    public function test_student_validation_errors(): void
    {
        $admin = User::factory()->admin()->create();
        Student::factory()->create(['nim' => '3125600099']);

        $this->actingAs($admin)->post('/students', $this->validData(['nama' => '', 'password' => '123']))
            ->assertSessionHasErrors(['nama', 'password', 'nim']);

        $this->assertDatabaseCount('students', 1);
    }

    public function test_admin_can_update_student_without_changing_password(): void
    {
        $admin = User::factory()->admin()->create();
        $student = Student::factory()->create();
        $oldHash = $student->user->password;

        $this->actingAs($admin)->put("/students/{$student->id}", $this->validData([
            'nama' => 'Nama Baru', 'email' => 'baru@les.test', 'password' => '', 'nim' => $student->nim,
        ]))->assertRedirect('/students');

        $student->refresh()->load('user');
        $this->assertSame('Nama Baru', $student->user->name);
        $this->assertSame('baru@les.test', $student->user->email);
        $this->assertSame($oldHash, $student->user->password);
    }

    public function test_admin_can_delete_student_with_account(): void
    {
        $admin = User::factory()->admin()->create();
        $student = Student::factory()->create();

        $this->actingAs($admin)->delete("/students/{$student->id}")->assertRedirect('/students');

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
        $this->assertDatabaseMissing('users', ['id' => $student->user_id]);
    }

    public function test_search_filters_by_name_or_nim(): void
    {
        $admin = User::factory()->admin()->create();
        Student::factory()->create(['nim' => '1111111111', 'user_id' => User::factory()->state(['name' => 'Zainal Cari'])]);
        Student::factory()->create(['nim' => '2222222222', 'user_id' => User::factory()->state(['name' => 'Yusuf Lain'])]);

        $this->actingAs($admin)->get('/students?search=Zainal')->assertSee('Zainal Cari')->assertDontSee('Yusuf Lain');
        $this->actingAs($admin)->get('/students?search=2222')->assertSee('Yusuf Lain')->assertDontSee('Zainal Cari');
    }

    public function test_form_pages_render_with_old_values(): void
    {
        $admin = User::factory()->admin()->create();
        $student = Student::factory()->create(['alamat' => 'Jl. Contoh 1', 'status' => 'nonaktif']);

        $this->actingAs($admin)->get('/students/create')->assertOk()->assertSee('Tambah Mahasiswa');
        $this->actingAs($admin)->get("/students/{$student->id}/edit")
            ->assertOk()
            ->assertSee('Jl. Contoh 1')
            ->assertSee($student->nim)
            ->assertSee('<option value="nonaktif" selected', false);
        $this->actingAs($admin)->get("/students/{$student->id}")->assertOk()->assertSee($student->user->name);
    }

    public function test_validation_messages_are_displayed_on_the_form(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->from('/students/create')
            ->post('/students', $this->validData(['nama' => '', 'nim' => '']))
            ->assertRedirect('/students/create');

        $this->actingAs($admin)->get('/students/create')
            ->assertSee('Nama mahasiswa wajib diisi.')
            ->assertSee('NIM wajib diisi.')
            ->assertSee('rina@les.test'); // input lain tidak hilang (old input)
    }
}
