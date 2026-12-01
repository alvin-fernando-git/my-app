<x-layouts.app>
    <div class="flex flex-col gap-6">
        <div>
            <flux:heading size="xl">Tambah Jadwal</flux:heading>
            <flux:subheading>Buat jadwal pertemuan kelas les, online maupun tatap muka.</flux:subheading>
        </div>

        @include('schedules._form', [
            'schedule' => null,
            'action' => route('schedules.store'),
        ])
    </div>
</x-layouts.app>
