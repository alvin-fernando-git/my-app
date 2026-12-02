<?php

use App\Models\Student;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    public string $name = '';
    public string $email = '';
    public string $nomor_telepon = '';
    public string $alamat = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'nomor_telepon' => ['nullable', 'string', 'max:15'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'mahasiswa',
            ]);

            $user->forceFill(['email_verified_at' => now()])->save();

            // Buat profil mahasiswa otomatis agar pendaftar baru siap masuk kelas & tidak terkena 403.
            $nim = 'LES'.now()->format('y').str_pad((string) $user->id, 5, '0', STR_PAD_LEFT);
            while (Student::where('nim', $nim)->exists()) {
                $nim = 'LES'.now()->format('y').mt_rand(10000, 99999);
            }

            $user->student()->create([
                'nim' => $nim,
                'nomor_telepon' => filled($validated['nomor_telepon'] ?? null) ? $validated['nomor_telepon'] : '-',
                'alamat' => filled($validated['alamat'] ?? null) ? $validated['alamat'] : '-',
                'status' => 'aktif',
            ]);

            return $user;
        });

        event(new Registered($user));

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="flex flex-col gap-6">
    <x-auth-header title="Daftar Akun Peserta" description="Lengkapi data di bawah ini untuk bergabung sebagai peserta les" />

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form wire:submit="register" class="flex flex-col gap-5">
        <flux:input
            wire:model="name"
            id="name"
            label="Nama Lengkap"
            type="text"
            name="name"
            required
            autofocus
            autocomplete="name"
            placeholder="Nama lengkap Anda"
        />

        <flux:input
            wire:model="email"
            id="email"
            label="Alamat Email"
            type="email"
            name="email"
            required
            autocomplete="username"
            spellcheck="false"
            placeholder="email@contoh.com"
        />

        <flux:input
            wire:model="nomor_telepon"
            id="nomor_telepon"
            label="Nomor Telepon (opsional)"
            type="tel"
            name="nomor_telepon"
            autocomplete="tel"
            placeholder="0812xxxxxxxx"
        />

        <flux:textarea
            wire:model="alamat"
            id="alamat"
            label="Alamat (opsional)"
            name="alamat"
            rows="2"
            autocomplete="street-address"
            placeholder="Alamat tempat tinggal"
        />

        <flux:input
            wire:model="password"
            id="password"
            label="Password"
            type="password"
            name="password"
            required
            viewable
            autocomplete="new-password"
            placeholder="Minimal 8 karakter"
        />

        <flux:input
            wire:model="password_confirmation"
            id="password_confirmation"
            label="Konfirmasi Password"
            type="password"
            name="password_confirmation"
            required
            viewable
            autocomplete="new-password"
            placeholder="Ulangi password"
        />

        <div class="flex items-center justify-end">
            <flux:button type="submit" variant="primary" class="w-full">
                Daftar Akun
            </flux:button>
        </div>
    </form>

    <div class="space-x-1 text-center text-sm text-zinc-600 dark:text-zinc-400">
        Sudah punya akun?
        <x-text-link href="{{ route('login') }}">Masuk di sini</x-text-link>
    </div>
</div>
