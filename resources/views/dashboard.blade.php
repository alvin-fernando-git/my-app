@php
    $user = auth()->user();
    $roleBadge = match ($user->role) {
        'admin' => 'Admin Tempat Les',
        'dosen' => 'Pengajar (Dosen)',
        default => 'Peserta (Mahasiswa)',
    };
@endphp

<x-layouts.app title="Dashboard">
    <div class="flex flex-col gap-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <flux:heading size="xl">Dashboard</flux:heading>
                    <flux:badge size="sm" color="zinc">{{ $roleBadge }}</flux:badge>
                </div>
                <flux:subheading class="mt-1">Halo, {{ $user->name }}. Kelola kegiatan belajar tempat les Anda dari sini.</flux:subheading>
            </div>

            @if ($user->isAdmin())
                <div class="flex flex-wrap gap-2">
                    <flux:button size="sm" variant="primary" icon="plus" :href="route('courses.create')">Tambah Kelas</flux:button>
                    <flux:button size="sm" icon="plus" :href="route('schedules.create')">Tambah Jadwal</flux:button>
                    <flux:button size="sm" icon="plus" :href="route('students.create')">Tambah Mahasiswa</flux:button>
                    <flux:button size="sm" icon="plus" :href="route('teachers.create')">Tambah Dosen</flux:button>
                </div>
            @endif
        </div>

        @include('partials.alert')

        @if (! empty($missingProfile))
            <flux:callout variant="warning" icon="exclamation-triangle"
                heading="Akun Anda belum terhubung ke data {{ $user->isDosen() ? 'dosen' : 'mahasiswa' }}. Hubungi admin untuk menambahkannya." />
        @elseif (! empty($inactiveProfile))
            <flux:callout variant="warning" icon="exclamation-triangle"
                heading="Status {{ $user->isDosen() ? 'dosen' : 'mahasiswa' }} Anda sedang nonaktif. Hubungi admin untuk mengaktifkan kembali." />
        @endif

        @if (! empty($stats))
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($stats as $stat)
                    <a
                        href="{{ $stat['href'] }}"
                        class="group rounded-xl border border-neutral-200 p-5 transition hover:border-zinc-400 dark:border-neutral-700 dark:hover:border-zinc-500"
                    >
                        <div class="text-3xl font-semibold">{{ $stat['value'] }}</div>
                        <div class="mt-1 flex items-center justify-between text-sm text-zinc-500 dark:text-zinc-400">
                            <span>{{ $stat['label'] }}</span>
                            <span class="text-xs opacity-70 group-hover:opacity-100">Lihat &rarr;</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif

        @if (! empty($openPresences) && $openPresences->isNotEmpty())
            <div class="flex flex-col gap-3">
                <flux:heading size="lg">Presensi sedang dibuka</flux:heading>

                <div class="grid gap-3">
                    @foreach ($openPresences as $openSchedule)
                        @php $myRecord = $user->isMahasiswa() ? $openSchedule->attendances->first() : null; @endphp
                        <div class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-green-300 bg-green-50 p-4 dark:border-green-700 dark:bg-green-950/30">
                            <div class="flex flex-col gap-1">
                                <div class="font-semibold">{{ $openSchedule->course->nama }} - {{ $openSchedule->topik }}</div>
                                <div class="flex flex-wrap items-center gap-2 text-sm text-zinc-600 dark:text-zinc-300">
                                    <span>{{ $openSchedule->tanggal->format('d/m/Y') }}, {{ $openSchedule->waktu() }}</span>
                                    <flux:badge size="sm" :color="$openSchedule->isOnline() ? 'blue' : 'amber'">{{ $openSchedule->modeLabel() }}</flux:badge>
                                    @if ($openSchedule->isOnline())
                                        <a href="{{ $openSchedule->link_meeting }}" target="_blank" rel="noopener" class="underline">Link meeting</a>
                                    @else
                                        <span>{{ $openSchedule->lokasi }}</span>
                                    @endif
                                </div>
                            </div>

                            @if ($user->isDosen())
                                <flux:button size="sm" variant="primary" :href="route('presence.show', $openSchedule)">Kelola Presensi</flux:button>
                            @elseif ($myRecord && $myRecord->status !== 'alpa')
                                <div class="flex items-center gap-2">
                                    <flux:badge :color="$myRecord->statusColor()">Kehadiran: {{ ucfirst($myRecord->status) }}</flux:badge>
                                    <flux:button size="sm" :href="route('attendance.index')">Detail</flux:button>
                                </div>
                            @else
                                <flux:button size="sm" variant="primary" :href="route('attendance.index')">Absen sekarang</flux:button>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="flex flex-col gap-3">
            <div class="flex items-center justify-between gap-3">
                <flux:heading size="lg">{{ $heading }}</flux:heading>
                @if ($user->isAdmin())
                    <flux:button size="sm" :href="route('schedules.index')">Semua Jadwal</flux:button>
                @elseif ($user->isDosen())
                    <flux:button size="sm" :href="route('presence.index')">Semua Jadwal Mengajar</flux:button>
                @else
                    <flux:button size="sm" :href="route('attendance.index')">Semua Jadwal &amp; Kelas</flux:button>
                @endif
            </div>

            <flux:table>
                <flux:table.columns>
                    <flux:table.column>Tanggal</flux:table.column>
                    <flux:table.column>Waktu</flux:table.column>
                    <flux:table.column>Kelas</flux:table.column>
                    <flux:table.column>Topik</flux:table.column>
                    <flux:table.column>Mode</flux:table.column>
                    <flux:table.column>Link / Lokasi</flux:table.column>
                    @if ($user->isAdmin())
                        <flux:table.column>Presensi</flux:table.column>
                        <flux:table.column>Aksi</flux:table.column>
                    @elseif ($user->isDosen())
                        <flux:table.column>Presensi</flux:table.column>
                    @else
                        <flux:table.column>Absensi</flux:table.column>
                    @endif
                </flux:table.columns>
                <flux:table.rows>
                    @forelse ($schedules as $schedule)
                        @php $record = $user->isMahasiswa() ? $schedule->attendances->first() : null; @endphp
                        <flux:table.row :key="$schedule->id">
                            <flux:table.cell>{{ $schedule->tanggal->format('d/m/Y') }}</flux:table.cell>
                            <flux:table.cell>{{ $schedule->waktu() }}</flux:table.cell>
                            <flux:table.cell>{{ $schedule->course->nama }}</flux:table.cell>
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
                            @if ($user->isAdmin())
                                <flux:table.cell>
                                    <flux:badge size="sm" :color="$schedule->presensiColor()">{{ $schedule->presensiLabel() }}</flux:badge>
                                </flux:table.cell>
                                <flux:table.cell>
                                    <flux:button size="sm" :href="route('schedules.show', $schedule)">Detail</flux:button>
                                </flux:table.cell>
                            @elseif ($user->isDosen())
                                <flux:table.cell>
                                    <flux:button size="sm" variant="primary" :href="route('presence.show', $schedule)">{{ $schedule->presensiLabel() }}</flux:button>
                                </flux:table.cell>
                            @else
                                <flux:table.cell>
                                    @if ($record && $record->status !== 'alpa')
                                        <flux:badge size="sm" :color="$record->statusColor()">{{ ucfirst($record->status) }}</flux:badge>
                                    @elseif ($schedule->isPresensiDibuka())
                                        <flux:button size="sm" variant="primary" :href="route('attendance.index')">Absen sekarang</flux:button>
                                    @else
                                        <flux:badge size="sm" :color="$schedule->presensiColor()">{{ $schedule->presensiLabel() }}</flux:badge>
                                    @endif
                                </flux:table.cell>
                            @endif
                        </flux:table.row>
                    @empty
                        <flux:table.row>
                            <flux:table.cell :colspan="$user->isAdmin() ? 8 : 7">Tidak ada jadwal.</flux:table.cell>
                        </flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table>
        </div>

        @if (! empty($upcomingSchedules) && $upcomingSchedules->isNotEmpty())
            <div class="flex flex-col gap-3">
                <flux:heading size="lg">Jadwal berikutnya</flux:heading>

                <flux:table>
                    <flux:table.columns>
                        <flux:table.column>Tanggal</flux:table.column>
                        <flux:table.column>Waktu</flux:table.column>
                        <flux:table.column>Kelas</flux:table.column>
                        <flux:table.column>Topik</flux:table.column>
                        <flux:table.column>Mode</flux:table.column>
                        <flux:table.column>Link / Lokasi</flux:table.column>
                        <flux:table.column>Aksi</flux:table.column>
                    </flux:table.columns>
                    <flux:table.rows>
                        @foreach ($upcomingSchedules as $upcoming)
                            <flux:table.row :key="$upcoming->id">
                                <flux:table.cell>{{ $upcoming->tanggal->format('d/m/Y') }}</flux:table.cell>
                                <flux:table.cell>{{ $upcoming->waktu() }}</flux:table.cell>
                                <flux:table.cell>{{ $upcoming->course->nama }}</flux:table.cell>
                                <flux:table.cell>{{ $upcoming->topik }}</flux:table.cell>
                                <flux:table.cell>
                                    <flux:badge size="sm" :color="$upcoming->isOnline() ? 'blue' : 'amber'">{{ $upcoming->modeLabel() }}</flux:badge>
                                </flux:table.cell>
                                <flux:table.cell>
                                    @if ($upcoming->isOnline())
                                        <a href="{{ $upcoming->link_meeting }}" target="_blank" rel="noopener" class="underline">Link meeting</a>
                                    @else
                                        {{ $upcoming->lokasi }}
                                    @endif
                                </flux:table.cell>
                                <flux:table.cell>
                                    @if ($user->isDosen())
                                        <flux:button size="sm" :href="route('presence.show', $upcoming)">Kelola</flux:button>
                                    @else
                                        <flux:button size="sm" :href="route('attendance.index')">Lihat</flux:button>
                                    @endif
                                </flux:table.cell>
                            </flux:table.row>
                        @endforeach
                    </flux:table.rows>
                </flux:table>
            </div>
        @endif
    </div>
</x-layouts.app>
