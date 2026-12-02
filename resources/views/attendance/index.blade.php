<x-layouts.app title="Jadwal & Absensi">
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
                        <div class="flex flex-wrap items-center gap-2 text-sm text-zinc-600 dark:text-zinc-300">
                            <span>{{ $schedule->tanggal->format('d/m/Y') }}, {{ $schedule->waktu() }}</span>
                            <span>&middot; Pengajar: {{ $schedule->course->teacher->user->name }}</span>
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

        {{-- Ringkasan kelas & kehadiran pribadi --}}
        <div class="grid gap-4 lg:grid-cols-[2fr_1fr]">
            <div class="rounded-xl border border-zinc-200 p-4 dark:border-zinc-700">
                <div class="font-semibold">Kelas yang Diikuti ({{ $courses->count() }})</div>
                @if ($courses->isEmpty())
                    <p class="mt-2 text-sm text-zinc-500">Anda belum terdaftar di kelas les mana pun. Hubungi admin tempat les untuk dimasukkan ke kelas.</p>
                @else
                    <ul class="mt-2 grid gap-2 text-sm sm:grid-cols-2">
                        @foreach ($courses as $course)
                            <li class="rounded-lg border border-zinc-200 px-3 py-2 dark:border-zinc-700">
                                <div class="font-medium">{{ $course->nama }}</div>
                                <div class="text-xs text-zinc-500 dark:text-zinc-400">Pengajar: {{ $course->teacher->user->name }}</div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="rounded-xl border border-zinc-200 p-4 dark:border-zinc-700">
                <div class="font-semibold">Rekap Kehadiran Saya</div>
                <div class="mt-3 grid grid-cols-2 gap-2 text-sm">
                    <div class="rounded-lg bg-zinc-50 px-3 py-2 dark:bg-zinc-900">
                        <div class="text-xs text-zinc-500">Hadir</div>
                        <div class="text-lg font-semibold text-green-600 dark:text-green-400">{{ $summary->get('hadir', 0) }}</div>
                    </div>
                    <div class="rounded-lg bg-zinc-50 px-3 py-2 dark:bg-zinc-900">
                        <div class="text-xs text-zinc-500">Izin</div>
                        <div class="text-lg font-semibold text-blue-600 dark:text-blue-400">{{ $summary->get('izin', 0) }}</div>
                    </div>
                    <div class="rounded-lg bg-zinc-50 px-3 py-2 dark:bg-zinc-900">
                        <div class="text-xs text-zinc-500">Sakit</div>
                        <div class="text-lg font-semibold text-amber-600 dark:text-amber-400">{{ $summary->get('sakit', 0) }}</div>
                    </div>
                    <div class="rounded-lg bg-zinc-50 px-3 py-2 dark:bg-zinc-900">
                        <div class="text-xs text-zinc-500">Alpa</div>
                        <div class="text-lg font-semibold text-red-600 dark:text-red-400">{{ $summary->get('alpa', 0) }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Semua jadwal kelas yang diikuti --}}
        <div class="flex flex-col gap-3">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <flux:heading size="lg">Semua jadwal</flux:heading>
                <search>
                    <form action="{{ route('attendance.index') }}" method="GET" class="flex flex-wrap gap-2">
                        <flux:input name="search" :value="request('search')" placeholder="Cari topik atau kelas..." class="min-w-44" />
                        <flux:select name="mode" class="w-36" aria-label="Filter mode">
                            <option value="">Semua mode</option>
                            <option value="online" @selected(request('mode') === 'online')>Online</option>
                            <option value="tatap_muka" @selected(request('mode') === 'tatap_muka')>Tatap muka</option>
                        </flux:select>
                        <flux:button type="submit" size="sm">Cari</flux:button>
                        @if (filled(request('search')) || filled(request('mode')))
                            <flux:button size="sm" :href="route('attendance.index')">Reset</flux:button>
                        @endif
                    </form>
                </search>
            </div>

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
                            <flux:table.cell colspan="8">
                                {{ filled(request('search')) || filled(request('mode')) ? 'Tidak ada jadwal yang cocok dengan filter.' : 'Anda belum terdaftar di kelas mana pun.' }}
                            </flux:table.cell>
                        </flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table>
        </div>
    </div>
</x-layouts.app>
