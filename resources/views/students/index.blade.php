<x-layouts.app>
    <div class="flex flex-col gap-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <flux:heading size="xl">Daftar Mahasiswa</flux:heading>
                <flux:subheading>Kelola data mahasiswa peserta les.</flux:subheading>
            </div>
            <flux:button variant="primary" icon="plus" :href="route('students.create')">Tambah Mahasiswa</flux:button>
        </div>

        @include('partials.alert')

        <form action="{{ route('students.index') }}" method="GET" class="flex max-w-md gap-2">
            <flux:input name="search" :value="request('search')" placeholder="Cari nama atau NIM..." class="flex-1" />
            <flux:button type="submit">Cari</flux:button>
        </form>

        <flux:table :paginate="$students">
            <flux:table.columns>
                <flux:table.column>Nama</flux:table.column>
                <flux:table.column>NIM</flux:table.column>
                <flux:table.column>Email</flux:table.column>
                <flux:table.column>Telepon</flux:table.column>
                <flux:table.column>Status</flux:table.column>
                <flux:table.column>Aksi</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @forelse ($students as $student)
                    <flux:table.row :key="$student->id">
                        <flux:table.cell>{{ $student->user->name }}</flux:table.cell>
                        <flux:table.cell>{{ $student->nim }}</flux:table.cell>
                        <flux:table.cell>{{ $student->user->email }}</flux:table.cell>
                        <flux:table.cell>{{ $student->nomor_telepon }}</flux:table.cell>
                        <flux:table.cell>
                            <flux:badge size="sm" :color="$student->status === 'aktif' ? 'green' : 'zinc'">{{ ucfirst($student->status) }}</flux:badge>
                        </flux:table.cell>
                        <flux:table.cell>
                            <div class="flex items-center gap-2">
                                <flux:button size="sm" :href="route('students.show', $student)">Detail</flux:button>
                                <flux:button size="sm" :href="route('students.edit', $student)">Edit</flux:button>
                                <form action="{{ route('students.destroy', $student) }}" method="POST" onsubmit="return confirm('Hapus mahasiswa ini beserta akun loginnya?')">
                                    @csrf
                                    @method('DELETE')
                                    <flux:button type="submit" size="sm" variant="danger">Hapus</flux:button>
                                </form>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="6">Belum ada data mahasiswa.</flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </div>
</x-layouts.app>
