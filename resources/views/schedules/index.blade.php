<x-layouts.app title="Jadwal Kelas">
    <div class="flex flex-col gap-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <flux:heading size="xl">Jadwal Kelas</flux:heading>
                <flux:subheading>Semua jadwal pertemuan les, online dan tatap muka.</flux:subheading>
            </div>
            <flux:button variant="primary" icon="plus" :href="route('schedules.create')">Tambah Jadwal</flux:button>
        </div>

        @include('partials.alert')

        <search>
            <form action="{{ route('schedules.index') }}" method="GET" class="flex max-w-2xl flex-wrap gap-2">
                <flux:input name="search" :value="request('search')" placeholder="Cari topik atau kelas..." class="min-w-48 flex-1" />
                <flux:select name="mode" class="w-40" aria-label="Filter mode kelas">
                    <option value="">Semua mode</option>
                    <option value="online" @selected(request('mode') === 'online')>Online</option>
                    <option value="tatap_muka" @selected(request('mode') === 'tatap_muka')>Tatap muka</option>
                </flux:select>
                <flux:button type="submit">Cari</flux:button>
                @if (filled(request('search')) || filled(request('mode')))
                    <flux:button :href="route('schedules.index')">Reset</flux:button>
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
                <flux:table.column>Aksi</flux:table.column>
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
                            <div class="flex items-center gap-2">
                                <flux:button size="sm" :href="route('schedules.show', $schedule)">Detail</flux:button>
                                <flux:button size="sm" :href="route('schedules.edit', $schedule)">Edit</flux:button>
                                <form action="{{ route('schedules.destroy', $schedule) }}" method="POST" onsubmit="return confirm('Hapus jadwal ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <flux:button type="submit" size="sm" variant="danger">Hapus</flux:button>
                                </form>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="8">
                            {{ filled(request('search')) || filled(request('mode')) ? 'Tidak ada jadwal yang cocok dengan filter.' : 'Belum ada jadwal.' }}
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </div>
</x-layouts.app>
