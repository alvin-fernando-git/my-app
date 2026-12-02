<x-layouts.app title="Daftar Dosen">
    <div class="flex flex-col gap-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <flux:heading size="xl">Daftar Dosen</flux:heading>
                <flux:subheading>Kelola data pengajar (dosen) pengampu kelas les.</flux:subheading>
            </div>
            <flux:button variant="primary" icon="plus" :href="route('teachers.create')">Tambah Dosen</flux:button>
        </div>

        @include('partials.alert')

        <search>
            <form action="{{ route('teachers.index') }}" method="GET" class="flex max-w-lg gap-2">
                <flux:input name="search" :value="request('search')" placeholder="Cari nama atau NIDN..." class="flex-1" />
                <flux:button type="submit">Cari</flux:button>
                @if (filled(request('search')))
                    <flux:button :href="route('teachers.index')">Reset</flux:button>
                @endif
            </form>
        </search>

        <flux:table :paginate="$teachers">
            <flux:table.columns>
                <flux:table.column>Nama</flux:table.column>
                <flux:table.column>NIDN</flux:table.column>
                <flux:table.column>Email</flux:table.column>
                <flux:table.column>Kelas</flux:table.column>
                <flux:table.column>Status</flux:table.column>
                <flux:table.column>Aksi</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @forelse ($teachers as $teacher)
                    <flux:table.row :key="$teacher->id">
                        <flux:table.cell>{{ $teacher->user->name }}</flux:table.cell>
                        <flux:table.cell>{{ $teacher->nidn }}</flux:table.cell>
                        <flux:table.cell>{{ $teacher->user->email }}</flux:table.cell>
                        <flux:table.cell>{{ $teacher->courses_count }}</flux:table.cell>
                        <flux:table.cell>
                            <flux:badge size="sm" :color="$teacher->status === 'aktif' ? 'green' : 'zinc'">{{ ucfirst($teacher->status) }}</flux:badge>
                        </flux:table.cell>
                        <flux:table.cell>
                            <div class="flex items-center gap-2">
                                <flux:button size="sm" :href="route('teachers.show', $teacher)">Detail</flux:button>
                                <flux:button size="sm" :href="route('teachers.edit', $teacher)">Edit</flux:button>
                                <form action="{{ route('teachers.destroy', $teacher) }}" method="POST" onsubmit="return confirm('Hapus dosen ini beserta akun loginnya?')">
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
                            {{ filled(request('search')) ? 'Tidak ada dosen yang cocok dengan pencarian.' : 'Belum ada data dosen.' }}
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </div>
</x-layouts.app>
