<x-layouts.app title="Daftar Kelas Les">
    <div class="flex flex-col gap-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <flux:heading size="xl">Daftar Kelas Les</flux:heading>
                <flux:subheading>Kelola kelas, dosen pengampu, dan peserta.</flux:subheading>
            </div>
            <flux:button variant="primary" icon="plus" :href="route('courses.create')">Tambah Kelas</flux:button>
        </div>

        @include('partials.alert')

        <search>
            <form action="{{ route('courses.index') }}" method="GET" class="flex max-w-lg gap-2">
                <flux:input name="search" :value="request('search')" placeholder="Cari nama kelas..." class="flex-1" />
                <flux:button type="submit">Cari</flux:button>
                @if (filled(request('search')))
                    <flux:button :href="route('courses.index')">Reset</flux:button>
                @endif
            </form>
        </search>

        <flux:table :paginate="$courses">
            <flux:table.columns>
                <flux:table.column>Kelas</flux:table.column>
                <flux:table.column>Dosen</flux:table.column>
                <flux:table.column>Peserta</flux:table.column>
                <flux:table.column>Jadwal</flux:table.column>
                <flux:table.column>Status</flux:table.column>
                <flux:table.column>Aksi</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @forelse ($courses as $course)
                    <flux:table.row :key="$course->id">
                        <flux:table.cell>{{ $course->nama }}</flux:table.cell>
                        <flux:table.cell>{{ $course->teacher->user->name }}</flux:table.cell>
                        <flux:table.cell>{{ $course->students_count }}</flux:table.cell>
                        <flux:table.cell>{{ $course->schedules_count }}</flux:table.cell>
                        <flux:table.cell>
                            <flux:badge size="sm" :color="$course->status === 'aktif' ? 'green' : 'zinc'">{{ ucfirst($course->status) }}</flux:badge>
                        </flux:table.cell>
                        <flux:table.cell>
                            <div class="flex items-center gap-2">
                                <flux:button size="sm" :href="route('courses.show', $course)">Detail</flux:button>
                                <flux:button size="sm" :href="route('courses.edit', $course)">Edit</flux:button>
                                <form action="{{ route('courses.destroy', $course) }}" method="POST" onsubmit="return confirm('Hapus kelas ini beserta seluruh jadwalnya?')">
                                    @csrf
                                    @method('DELETE')
                                    <flux:button type="submit" size="sm" variant="danger">Hapus</flux:button>
                                </form>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="6">
                            {{ filled(request('search')) ? 'Tidak ada kelas yang cocok dengan pencarian.' : 'Belum ada kelas.' }}
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </div>
</x-layouts.app>
