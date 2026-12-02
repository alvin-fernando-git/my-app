<x-layouts.app :title="$course->nama">
    <div class="flex flex-col gap-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <flux:heading size="xl">{{ $course->nama }}</flux:heading>
                <flux:subheading>Dosen pengampu: {{ $course->teacher->user->name }}</flux:subheading>
            </div>
            <div class="flex gap-2">
                <flux:button icon="arrow-left" :href="route('courses.index')">Kembali</flux:button>
                <flux:button variant="primary" :href="route('courses.edit', $course)">Edit</flux:button>
            </div>
        </div>

        @include('partials.alert')

        <dl class="grid max-w-xl grid-cols-[10rem_1fr] gap-x-4 gap-y-3 text-sm">
            <dt class="text-zinc-500">Deskripsi</dt><dd>{{ $course->deskripsi ?: '-' }}</dd>
            <dt class="text-zinc-500">Status</dt>
            <dd><flux:badge size="sm" :color="$course->status === 'aktif' ? 'green' : 'zinc'">{{ ucfirst($course->status) }}</flux:badge></dd>
        </dl>

        <div class="flex flex-col gap-3">
            <div class="flex items-center justify-between gap-3">
                <flux:heading size="lg">Jadwal Pertemuan</flux:heading>
                <flux:button size="sm" icon="plus" :href="route('schedules.create', ['course_id' => $course->id])">Tambah Jadwal</flux:button>
            </div>

            <flux:table>
                <flux:table.columns>
                    <flux:table.column>Tanggal</flux:table.column>
                    <flux:table.column>Waktu</flux:table.column>
                    <flux:table.column>Topik</flux:table.column>
                    <flux:table.column>Mode</flux:table.column>
                    <flux:table.column>Link / Lokasi</flux:table.column>
                    <flux:table.column>Presensi</flux:table.column>
                    <flux:table.column>Aksi</flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @forelse ($course->schedules as $schedule)
                        <flux:table.row :key="$schedule->id">
                            <flux:table.cell>{{ $schedule->tanggal->format('d/m/Y') }}</flux:table.cell>
                            <flux:table.cell>{{ $schedule->waktu() }}</flux:table.cell>
                            <flux:table.cell>{{ $schedule->topik }}</flux:table.cell>
                            <flux:table.cell>
                                <flux:badge size="sm" :color="$schedule->isOnline() ? 'blue' : 'amber'">{{ $schedule->modeLabel() }}</flux:badge>
                            </flux:table.cell>
                            <flux:table.cell>
                                @if ($schedule->isOnline())
                                    <a href="{{ $schedule->link_meeting }}" target="_blank" rel="noopener" class="underline">Link meeting</a>
                                @else
                                    {{ $schedule->lokasi }}
                                @endif
                            </flux:table.cell>
                            <flux:table.cell>
                                <flux:badge size="sm" :color="$schedule->presensiColor()">{{ $schedule->presensiLabel() }}</flux:badge>
                            </flux:table.cell>
                            <flux:table.cell>
                                <flux:button size="sm" :href="route('schedules.show', $schedule)">Detail</flux:button>
                            </flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row>
                            <flux:table.cell colspan="7">Belum ada jadwal untuk kelas ini.</flux:table.cell>
                        </flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table>
        </div>

        <div class="flex flex-col gap-3">
            <flux:heading size="lg">Peserta ({{ $course->students->count() }})</flux:heading>

            <flux:table>
                <flux:table.columns>
                    <flux:table.column>Nama</flux:table.column>
                    <flux:table.column>NIM</flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @forelse ($course->students->sortBy('user.name') as $student)
                        <flux:table.row :key="$student->id">
                            <flux:table.cell>{{ $student->user->name }}</flux:table.cell>
                            <flux:table.cell>{{ $student->nim }}</flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row>
                            <flux:table.cell colspan="2">Belum ada peserta. Tambahkan lewat tombol Edit.</flux:table.cell>
                        </flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table>
        </div>
    </div>
</x-layouts.app>
