<x-layouts.app>
    <div class="flex flex-col gap-6">
        <div>
            <flux:heading size="xl">Tambah Dosen</flux:heading>
            <flux:subheading>Akun login dosen dibuat bersamaan dengan datanya.</flux:subheading>
        </div>

        @include('teachers._form', [
            'teacher' => null,
            'action' => route('teachers.store'),
        ])
    </div>
</x-layouts.app>
