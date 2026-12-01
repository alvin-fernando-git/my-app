<x-layouts.app>
    <div class="flex flex-col gap-6">
        <div>
            <flux:heading size="xl">Tambah Kelas</flux:heading>
            <flux:subheading>Pilih dosen pengampu dan mahasiswa yang mengikuti kelas ini.</flux:subheading>
        </div>

        @include('courses._form', [
            'course' => null,
            'action' => route('courses.store'),
        ])
    </div>
</x-layouts.app>
