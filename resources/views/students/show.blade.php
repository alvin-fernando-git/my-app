<x-layouts.app :title="'Detail Mahasiswa: '.$student->user->name">
    <div class="flex flex-col gap-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <flux:heading size="xl">Detail Mahasiswa</flux:heading>
                <flux:subheading>{{ $student->user->name }}</flux:subheading>
            </div>
            <div class="flex gap-2">
                <flux:button icon="arrow-left" :href="route('students.index')">Kembali</flux:button>
                <flux:button variant="primary" :href="route('students.edit', $student)">Edit</flux:button>
            </div>
        </div>

        @include('partials.alert')

        <dl class="grid max-w-xl grid-cols-[10rem_1fr] gap-x-4 gap-y-3 text-sm">
            <dt class="text-zinc-500">Nama</dt><dd>{{ $student->user->name }}</dd>
            <dt class="text-zinc-500">NIM</dt><dd>{{ $student->nim }}</dd>
            <dt class="text-zinc-500">Email</dt><dd>{{ $student->user->email }}</dd>
            <dt class="text-zinc-500">Nomor Telepon</dt><dd>{{ $student->nomor_telepon }}</dd>
            <dt class="text-zinc-500">Alamat</dt><dd>{{ $student->alamat }}</dd>
            <dt class="text-zinc-500">Status</dt>
            <dd><flux:badge size="sm" :color="$student->status === 'aktif' ? 'green' : 'zinc'">{{ ucfirst($student->status) }}</flux:badge></dd>
        </dl>

        <div class="flex flex-col gap-3">
            <flux:heading size="lg">Kelas yang diikuti ({{ $student->courses->count() }})</flux:heading>

            <flux:table>
                <flux:table.columns>
                    <flux:table.column>Kelas</flux:table.column>
                    <flux:table.column>Dosen</flux:table.column>
                    <flux:table.column>Status</flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @forelse ($student->courses as $course)
                        <flux:table.row :key="$course->id">
                            <flux:table.cell><a href="{{ route('courses.show', $course) }}" class="underline">{{ $course->nama }}</a></flux:table.cell>
                            <flux:table.cell>{{ $course->teacher->user->name }}</flux:table.cell>
                            <flux:table.cell>
                                <flux:badge size="sm" :color="$course->status === 'aktif' ? 'green' : 'zinc'">{{ ucfirst($course->status) }}</flux:badge>
                            </flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row>
                            <flux:table.cell colspan="3">Mahasiswa ini belum terdaftar di kelas mana pun.</flux:table.cell>
                        </flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table>
        </div>
    </div>
</x-layouts.app>
