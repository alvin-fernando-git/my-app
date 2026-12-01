<?php

namespace Tests\Feature\Les;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_admin_pages(): void
    {
        foreach (['students', 'teachers', 'courses', 'schedules'] as $page) {
            $this->get("/{$page}")->assertRedirect('/login');
        }
    }

    public function test_dosen_and_mahasiswa_cannot_open_admin_pages(): void
    {
        foreach ([User::factory()->dosen()->create(), User::factory()->mahasiswa()->create()] as $user) {
            foreach (['students', 'teachers', 'courses', 'schedules'] as $page) {
                $this->actingAs($user)->get("/{$page}")->assertForbidden();
            }
        }
    }

    public function test_admin_can_open_admin_pages_and_sees_menu(): void
    {
        $admin = User::factory()->admin()->create();

        foreach (['students', 'teachers', 'courses', 'schedules'] as $page) {
            $this->actingAs($admin)->get("/{$page}")->assertOk();
        }

        $this->actingAs($admin)->get('/dashboard')
            ->assertOk()
            ->assertSee('Kelas Les');
    }

    public function test_dashboard_works_for_every_role_even_without_profile(): void
    {
        foreach ([User::factory()->admin(), User::factory()->dosen(), User::factory()->mahasiswa()] as $factory) {
            $this->actingAs($factory->create())->get('/dashboard')->assertOk();
        }
    }
}
