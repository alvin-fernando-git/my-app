<x-layouts.app>
    <div class="flex flex-col gap-6">
        <div>
            <flux:heading size="xl">Jadwal &amp; Absensi</flux:heading>
            <flux:subheading>Absen kehadiran saat dosen membuka presensi.</flux:subheading>
        </div>

        @include('partials.alert')

        {{-- Presensi yang sedang dibuka --}}
        <div class="flex flex-col gap-3">
            <flux:heading size="lg">Presensi sedang dibuka</flux:heading>

            @forelse ($open as $schedule)
                @php $record = $schedule->attendances->first(); @endphp
                <div class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-green-300 bg-green-50 p-4 dark:border-green-700 dark:bg-green-950/30">
                    <div class="flex flex-col gap-1">
                        <div class="font-semibold">{{ $schedule->course->nama }} - {{ $schedule->topik }}</div>
                        <div class="text-sm text-zinc-600 dark:text-zinc-300">
                            {{ $schedule->tanggal->format('d/m/Y') }}, {{ $schedule->waktu() }}
                            <flux:badge size="sm" :color="$schedule->isOnline() ? 'blue' : 'amber'">{{ $schedule->modeLabel() }}</flux:badge>
                        </div>
                        <div class="text-sm">
                            @if ($schedule->isOnline())
                                <a href="{{ $schedule->link_meeting }}" target="_blank" rel="noopener" class="underline">Buka link meeting</a>
                            @else
                                Lokasi: {{ $schedule->lokasi }}
                            @endif
                        </div>
                    </div>

                    @if ($record && $record->status !== 'alpa')
                        <flux:badge :color="$record->statusColor()">Kehadiran: {{ ucfirst($record->status) }}</flux:badge>
                    @else
                        <form action="{{ route('attendance.store', $schedule) }}" method="POST">
                            @csrf
                            <flux:button type="submit" variant="primary" icon="check-circle">Absen Hadir</flux:button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="text-sm text-zinc-500">Belum ada presensi yang dibuka dosen.</p>
            @endforelse
        </div>

        {{-- Semua jadwal kelas yang diikuti --}}
        <div class="flex flex-col gap-3">
            <flux:heading size="lg">Semua jadwal</flux:heading>

            <flux:table :paginate="$schedules">
                <flux:table.columns>
                    <flux:table.column>Tanggal</flux:table.column>
                    <flux:table.column>Waktu</flux:table.column>
                    <flux:table.column>Kelas</flux:table.column>
                    <flux:table.column>Topik</flux:table.column>
                    <flux:table.column>Mode</flux:table.column>
                    <flux:table.column>Link / Lokasi</flux:table.column>
                    <flux:table.column>Presensi</flux:table.column>
                    <flux:table.column>Kehadiran</flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @forelse ($schedules as $schedule)
                        @php $record = $schedule->attendances->first(); @endphp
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
                            <flux:table.cell>
                                <flux:badge size="sm" :color="$schedule->presensiColor()">{{ $schedule->presensiLabel() }}</flux:badge>
                            </flux:table.cell>
                            <flux:table.cell>
                                @if ($record)
                                    <flux:badge size="sm" :color="$record->statusColor()">{{ ucfirst($record->status) }}</flux:badge>
                                @else
                                    -
                                @endif
                            </flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row>
                            <flux:table.cell colspan="8">Anda belum terdaftar di kelas mana pun.</flux:table.cell>
                        </flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table>
        </div>
    </div>
</x-layouts.app>
