<x-layouts.app>
    <div class="flex flex-col gap-6">
        <div>
            <flux:heading size="xl">Tambah Mahasiswa</flux:heading>
            <flux:subheading>Akun login mahasiswa dibuat bersamaan dengan datanya.</flux:subheading>
        </div>

        @include('students._form', [
            'student' => null,
            'action' => route('students.store'),
        ])
    </div>
</x-layouts.app>
