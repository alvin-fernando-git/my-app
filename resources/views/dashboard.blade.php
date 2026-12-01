<x-layouts.app>
    <div class="flex flex-col gap-6">
        <div>
            <flux:heading size="xl">Dashboard</flux:heading>
            <flux:subheading>Halo, {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</flux:subheading>
        </div>

        @include('partials.alert')

        @if (! empty($missingProfile))
            <flux:callout variant="warning" icon="exclamation-triangle"
                heading="Akun Anda belum terhubung ke data {{ auth()->user()->isDosen() ? 'dosen' : 'mahasiswa' }}. Hubungi admin untuk menambahkannya." />
        @endif

        @if (! empty($stats))
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($stats as $label => $value)
                    <div class="rounded-xl border border-neutral-200 p-5 dark:border-neutral-700">
                        <div class="text-3xl font-semibold">{{ $value }}</div>
                        <div class="mt-1 text-sm text-zinc-500">{{ $label }}</div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="flex flex-col gap-3">
            <flux:heading size="lg">{{ $heading }}</flux:heading>

            <flux:table>
                <flux:table.columns>
                    <flux:table.column>Tanggal</flux:table.column>
                    <flux:table.column>Waktu</flux:table.column>
                    <flux:table.column>Kelas</flux:table.column>
                    <flux:table.column>Topik</flux:table.column>
                    <flux:table.column>Mode</flux:table.column>
                    @if (auth()->user()->isDosen())
                        <flux:table.column>Presensi</flux:table.column>
                    @endif
                    @if (auth()->user()->isMahasiswa())
                        <flux:table.column>Absensi</flux:table.column>
                    @endif
                </flux:table.columns>
                <flux:table.rows>
                    @forelse ($schedules as $schedule)
                        <flux:table.row :key="$schedule->id">
                            <flux:table.cell>{{ $schedule->tanggal->format('d/m/Y') }}</flux:table.cell>
                            <flux:table.cell>{{ $schedule->waktu() }}</flux:table.cell>
                            <flux:table.cell>{{ $schedule->course->nama }}</flux:table.cell>
                            <flux:table.cell>{{ $schedule->topik }}</flux:table.cell>
                            <flux:table.cell>
                                <flux:badge size="sm" :color="$schedule->isOnline() ? 'blue' : 'amber'">{{ $schedule->modeLabel() }}</flux:badge>
                            </flux:table.cell>
                            @if (auth()->user()->isDosen())
                                <flux:table.cell>
                                    <flux:button size="sm" variant="primary" :href="route('presence.show', $schedule)">{{ $schedule->presensiLabel() }}</flux:button>
                                </flux:table.cell>
                            @endif
                            @if (auth()->user()->isMahasiswa())
                                <flux:table.cell>
                                    <flux:button size="sm" :variant="$schedule->isPresensiDibuka() ? 'primary' : 'filled'" :href="route('attendance.index')">
                                        {{ $schedule->isPresensiDibuka() ? 'Absen sekarang' : 'Presensi '.strtolower($schedule->presensiLabel()) }}
                                    </flux:button>
                                </flux:table.cell>
                            @endif
                        </flux:table.row>
                    @empty
                        <flux:table.row>
                            <flux:table.cell colspan="6">Tidak ada jadwal.</flux:table.cell>
                        </flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table>
        </div>
    </div>
</x-layouts.app>
