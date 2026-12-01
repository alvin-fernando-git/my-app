<x-layouts.app>
    <div class="flex flex-col gap-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <flux:heading size="xl">{{ $schedule->topik }}</flux:heading>
                <flux:subheading>{{ $schedule->course->nama }}</flux:subheading>
            </div>
            <div class="flex gap-2">
                <flux:button icon="arrow-left" :href="route('schedules.index')">Kembali</flux:button>
                <flux:button variant="primary" :href="route('schedules.edit', $schedule)">Edit</flux:button>
            </div>
        </div>

        @include('partials.alert')

        <dl class="grid max-w-xl grid-cols-[10rem_1fr] gap-x-4 gap-y-3 text-sm">
            <dt class="text-zinc-500">Kelas</dt><dd>{{ $schedule->course->nama }}</dd>
            <dt class="text-zinc-500">Dosen</dt><dd>{{ $schedule->course->teacher->user->name }}</dd>
            <dt class="text-zinc-500">Tanggal</dt><dd>{{ $schedule->tanggal->format('d/m/Y') }}</dd>
            <dt class="text-zinc-500">Waktu</dt><dd>{{ $schedule->waktu() }}</dd>
            <dt class="text-zinc-500">Presensi</dt>
            <dd><flux:badge size="sm" :color="$schedule->presensiColor()">{{ $schedule->presensiLabel() }}</flux:badge></dd>
            <dt class="text-zinc-500">Mode</dt>
            <dd><flux:badge size="sm" :color="$schedule->isOnline() ? 'blue' : 'amber'">{{ $schedule->modeLabel() }}</flux:badge></dd>
            @if ($schedule->isOnline())
                <dt class="text-zinc-500">Link Meeting</dt>
                <dd><a href="{{ $schedule->link_meeting }}" target="_blank" rel="noopener" class="underline">{{ $schedule->link_meeting }}</a></dd>
            @else
                <dt class="text-zinc-500">Lokasi</dt><dd>{{ $schedule->lokasi }}</dd>
            @endif
        </dl>

        <div class="flex flex-col gap-3">
            <flux:heading size="lg">Rekap Kehadiran</flux:heading>

            <flux:table>
                <flux:table.columns>
                    <flux:table.column>Nama</flux:table.column>
                    <flux:table.column>NIM</flux:table.column>
                    <flux:table.column>Status</flux:table.column>
                    <flux:table.column>Waktu Absen</flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @forelse ($schedule->attendances->sortBy('student.user.name') as $attendance)
                        <flux:table.row :key="$attendance->id">
                            <flux:table.cell>{{ $attendance->student->user->name }}</flux:table.cell>
                            <flux:table.cell>{{ $attendance->student->nim }}</flux:table.cell>
                            <flux:table.cell>
                                <flux:badge size="sm" :color="$attendance->statusColor()">{{ ucfirst($attendance->status) }}</flux:badge>
                            </flux:table.cell>
                            <flux:table.cell>{{ $attendance->waktu_absen?->format('H:i') ?? '-' }}</flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row>
                            <flux:table.cell colspan="4">Belum ada data kehadiran.</flux:table.cell>
                        </flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table>
        </div>
    </div>
</x-layouts.app>
