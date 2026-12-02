<?php

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    public string $email = '';

    /**
     * Send a password reset link to the provided email address.
     */
    public function sendPasswordResetLink(): void
    {
        $this->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        Password::sendResetLink($this->only('email'));

        session()->flash('status', __('Tautan atur ulang password akan dikirim jika akun terdaftar.'));
    }
}; ?>

<div class="flex flex-col gap-6">
    <x-auth-header title="Lupa Password" description="Masukkan email akun Anda untuk menerima tautan reset password" />

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form wire:submit="sendPasswordResetLink" class="flex flex-col gap-6">
        <flux:input
            wire:model="email"
            label="Alamat Email"
            type="email"
            name="email"
            required
            autofocus
            autocomplete="email"
            spellcheck="false"
            placeholder="email@les.test"
        />

        <flux:button variant="primary" type="submit" class="w-full">Kirim Tautan Reset Password</flux:button>
    </form>

    <div class="space-x-1 text-center text-sm text-zinc-500 dark:text-zinc-400">
        Atau kembali ke
        <x-text-link href="{{ route('login') }}">halaman masuk</x-text-link>
    </div>
</div>
