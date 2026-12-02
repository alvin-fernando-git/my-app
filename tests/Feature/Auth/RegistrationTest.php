<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Volt\Volt;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $response = Volt::test('auth.register')
            ->set('name', 'Test User')
            ->set('email', 'test@example.com')
            ->set('password', 'password')
            ->set('password_confirmation', 'password')
            ->call('register');

        $response
            ->assertHasNoErrors()
            ->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticated();

        $user = auth()->user();
        $this->assertSame('mahasiswa', $user->role);
        $this->assertNotNull($user->student);
        $this->assertSame('aktif', $user->student->status);

        $this->get('/absensi')->assertOk();
    }

    public function test_new_users_can_register_with_optional_contact_details(): void
    {
        $response = Volt::test('auth.register')
            ->set('name', 'Budi Peserta')
            ->set('email', 'budi.peserta@example.com')
            ->set('nomor_telepon', '081234567899')
            ->set('alamat', 'Jl. Mawar No. 10')
            ->set('password', 'password')
            ->set('password_confirmation', 'password')
            ->call('register');

        $response->assertHasNoErrors();

        $student = auth()->user()->student;
        $this->assertSame('081234567899', $student->nomor_telepon);
        $this->assertSame('Jl. Mawar No. 10', $student->alamat);
    }
}
