<x-layouts.app>
    <div class="flex flex-col gap-6">
        <div>
            <flux:heading size="xl">Presensi</flux:heading>
            <flux:subheading>Buka presensi pada jadwal kelas yang Anda ampu agar mahasiswa bisa absen.</flux:subheading>
        </div>

        @include('partials.alert')

        <flux:table :paginate="$schedules">
            <flux:table.columns>
                <flux:table.column>Tanggal</flux:table.column>
                <flux:table.column>Waktu</flux:table.column>
                <flux:table.column>Kelas</flux:table.column>
                <flux:table.column>Topik</flux:table.column>
                <flux:table.column>Mode</flux:table.column>
                <flux:table.column>Presensi</flux:table.column>
                <flux:table.column>Hadir</flux:table.column>
                <flux:table.column>Aksi</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @forelse ($schedules as $schedule)
                    <flux:table.row :key="$schedule->id">
                        <flux:table.cell>
                            {{ $schedule->tanggal->format('d/m/Y') }}
                            @if ($schedule->tanggal->isToday())
                                <flux:badge size="sm" color="indigo">Hari ini</flux:badge>
                            @endif
                        </flux:table.cell>
                        <flux:table.cell>{{ $schedule->waktu() }}</flux:table.cell>
                        <flux:table.cell>{{ $schedule->course->nama }}</flux:table.cell>
                        <flux:table.cell>{{ $schedule->topik }}</flux:table.cell>
                        <flux:table.cell>
                            <flux:badge size="sm" :color="$schedule->isOnline() ? 'blue' : 'amber'">{{ $schedule->modeLabel() }}</flux:badge>
                        </flux:table.cell>
                        <flux:table.cell>
                            <flux:badge size="sm" :color="$schedule->presensiColor()">{{ $schedule->presensiLabel() }}</flux:badge>
                        </flux:table.cell>
                        <flux:table.cell>{{ $schedule->hadir_count }}/{{ $schedule->course->students_count }}</flux:table.cell>
                        <flux:table.cell>
                            <flux:button size="sm" variant="primary" :href="route('presence.show', $schedule)">Kelola</flux:button>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="8">Belum ada jadwal untuk kelas yang Anda ampu.</flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </div>
</x-layouts.app>
