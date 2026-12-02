@php
    $hadirCount = $attendances->where('status', 'hadir')->count();
    $izinCount = $attendances->where('status', 'izin')->count();
    $sakitCount = $attendances->where('status', 'sakit')->count();
    $alpaCount = $attendances->where('status', 'alpa')->count();
    $belumAbsenCount = max(0, $students->count() - $attendances->count());
@endphp

<x-layouts.app :title="'Presensi: '.$schedule->topik">
    <div class="flex flex-col gap-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <flux:heading size="xl">{{ $schedule->topik }}</flux:heading>
                <flux:subheading>{{ $schedule->course->nama }}</flux:subheading>
            </div>
            <flux:button icon="arrow-left" :href="route('presence.index')">Kembali</flux:button>
        </div>

        @include('partials.alert')

        <dl class="grid max-w-xl grid-cols-[10rem_1fr] gap-x-4 gap-y-3 text-sm">
            <dt class="text-zinc-500">Tanggal</dt><dd>{{ $schedule->tanggal->format('d/m/Y') }}</dd>
            <dt class="text-zinc-500">Waktu</dt><dd>{{ $schedule->waktu() }}</dd>
            <dt class="text-zinc-500">Mode</dt>
            <dd><flux:badge size="sm" :color="$schedule->isOnline() ? 'blue' : 'amber'">{{ $schedule->modeLabel() }}</flux:badge></dd>
            @if ($schedule->isOnline())
                <dt class="text-zinc-500">Link Meeting</dt>
                <dd><a href="{{ $schedule->link_meeting }}" target="_blank" rel="noopener" class="underline">{{ $schedule->link_meeting }}</a></dd>
            @else
                <dt class="text-zinc-500">Lokasi</dt><dd>{{ $schedule->lokasi }}</dd>
            @endif
            <dt class="text-zinc-500">Status Presensi</dt>
            <dd><flux:badge size="sm" :color="$schedule->presensiColor()">{{ $schedule->presensiLabel() }}</flux:badge></dd>
            @if ($schedule->presensi_dibuka_pada)
                <dt class="text-zinc-500">Dibuka pada</dt><dd>{{ $schedule->presensi_dibuka_pada->format('d/m/Y H:i') }}</dd>
            @endif
            @if ($schedule->presensi_ditutup_pada)
                <dt class="text-zinc-500">Ditutup pada</dt><dd>{{ $schedule->presensi_ditutup_pada->format('d/m/Y H:i') }}</dd>
            @endif
        </dl>

        <div class="flex gap-2">
            @if ($schedule->isPresensiDibuka())
                <form action="{{ route('presence.close', $schedule) }}" method="POST" onsubmit="return confirm('Tutup presensi? Mahasiswa yang belum absen akan dicatat alpa.')">
                    @csrf
                    <flux:button type="submit" variant="danger" icon="lock-closed">Tutup Presensi</flux:button>
                </form>
            @else
                <form action="{{ route('presence.open', $schedule) }}" method="POST">
                    @csrf
                    <flux:button type="submit" variant="primary" icon="lock-open">
                        {{ $schedule->presensi_status === 'ditutup' ? 'Buka Kembali Presensi' : 'Buka Presensi' }}
                    </flux:button>
                </form>
            @endif
        </div>

        <div class="flex flex-col gap-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <flux:heading size="lg">Rekap Kehadiran ({{ $hadirCount }}/{{ $students->count() }} hadir)</flux:heading>
                <div class="flex flex-wrap gap-1.5 text-xs">
                    <flux:badge size="sm" color="green">Hadir: {{ $hadirCount }}</flux:badge>
                    <flux:badge size="sm" color="blue">Izin: {{ $izinCount }}</flux:badge>
                    <flux:badge size="sm" color="amber">Sakit: {{ $sakitCount }}</flux:badge>
                    <flux:badge size="sm" color="red">Alpa: {{ $alpaCount }}</flux:badge>
                    @if ($belumAbsenCount > 0)
                        <flux:badge size="sm" color="zinc">Belum absen: {{ $belumAbsenCount }}</flux:badge>
                    @endif
                </div>
            </div>

            <flux:table>
                <flux:table.columns>
                    <flux:table.column>Nama</flux:table.column>
                    <flux:table.column>NIM</flux:table.column>
                    <flux:table.column>Status</flux:table.column>
                    <flux:table.column>Waktu Absen</flux:table.column>
                    <flux:table.column>Ubah Status</flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @forelse ($students as $student)
                        @php $attendance = $attendances->get($student->id); @endphp
                        <flux:table.row :key="$student->id">
                            <flux:table.cell>{{ $student->user->name }}</flux:table.cell>
                            <flux:table.cell>{{ $student->nim }}</flux:table.cell>
                            <flux:table.cell>
                                @if ($attendance)
                                    <flux:badge size="sm" :color="$attendance->statusColor()">{{ ucfirst($attendance->status) }}</flux:badge>
                                @else
                                    <flux:badge size="sm" color="zinc">Belum absen</flux:badge>
                                @endif
                            </flux:table.cell>
                            <flux:table.cell>{{ $attendance?->waktu_absen?->format('H:i') ?? '-' }}</flux:table.cell>
                            <flux:table.cell>
                                <form action="{{ route('presence.update', [$schedule, $student]) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <flux:select name="status" size="sm" class="w-28" aria-label="Status kehadiran {{ $student->user->name }}">
                                        @foreach (\App\Models\Attendance::STATUSES as $status)
                                            <option value="{{ $status }}" @selected($attendance?->status === $status)>{{ ucfirst($status) }}</option>
                                        @endforeach
                                    </flux:select>
                                    <flux:button type="submit" size="sm">Simpan</flux:button>
                                </form>
                            </flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row>
                            <flux:table.cell colspan="5">Kelas ini belum punya peserta.</flux:table.cell>
                        </flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table>
        </div>
    </div>
</x-layouts.app>
