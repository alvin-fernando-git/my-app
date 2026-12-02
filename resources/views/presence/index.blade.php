<x-layouts.app title="Presensi">
    <div class="flex flex-col gap-6">
        <div>
            <flux:heading size="xl">Presensi</flux:heading>
            <flux:subheading>Buka presensi pada jadwal kelas yang Anda ampu agar mahasiswa bisa absen.</flux:subheading>
        </div>

        @include('partials.alert')

        @if ($teacher->status !== 'aktif')
            <flux:callout variant="warning" icon="exclamation-triangle" heading="Status dosen Anda sedang nonaktif. Anda masih dapat melihat rekap, namun tidak dapat membuka presensi baru." />
        @endif

        <search>
            <form action="{{ route('presence.index') }}" method="GET" class="flex max-w-2xl flex-wrap gap-2">
                <flux:input name="search" :value="request('search')" placeholder="Cari topik atau kelas..." class="min-w-48 flex-1" />
                <flux:select name="presensi_status" class="w-44" aria-label="Filter status presensi">
                    <option value="">Semua status</option>
                    <option value="belum_dibuka" @selected(request('presensi_status') === 'belum_dibuka')>Belum dibuka</option>
                    <option value="dibuka" @selected(request('presensi_status') === 'dibuka')>Dibuka</option>
                    <option value="ditutup" @selected(request('presensi_status') === 'ditutup')>Ditutup</option>
                </flux:select>
                <flux:button type="submit">Cari</flux:button>
                @if (filled(request('search')) || filled(request('presensi_status')))
                    <flux:button :href="route('presence.index')">Reset</flux:button>
                @endif
            </form>
        </search>

        <flux:table :paginate="$schedules">
            <flux:table.columns>
                <flux:table.column>Tanggal</flux:table.column>
                <flux:table.column>Waktu</flux:table.column>
                <flux:table.column>Kelas</flux:table.column>
                <flux:table.column>Topik</flux:table.column>
                <flux:table.column>Mode</flux:table.column>
                <flux:table.column>Link / Lokasi</flux:table.column>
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
                            @if ($schedule->isOnline())
                                <a href="{{ $schedule->link_meeting }}" target="_blank" rel="noopener" class="underline">Link meeting</a>
                            @else
                                {{ $schedule->lokasi }}
                            @endif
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
                        <flux:table.cell colspan="9">
                            {{ filled(request('search')) || filled(request('presensi_status')) ? 'Tidak ada jadwal yang cocok dengan filter.' : 'Belum ada jadwal untuk kelas yang Anda ampu.' }}
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </div>
</x-layouts.app>
