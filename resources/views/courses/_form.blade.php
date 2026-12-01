@php
    $isEdit = $course !== null;
    $selectedStudents = collect(old('student_ids', $course?->students->pluck('id')->all() ?? []))->map(fn ($id) => (int) $id);
@endphp

<form action="{{ $action }}" method="POST" class="flex max-w-xl flex-col gap-5">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <flux:input name="nama" label="Nama Kelas" :value="old('nama', $course?->nama)" />

    <flux:select name="teacher_id" label="Dosen Pengampu">
        <option value="">-- Pilih Dosen --</option>
        @foreach ($teachers as $teacher)
            <option value="{{ $teacher->id }}" @selected((int) old('teacher_id', $course?->teacher_id) === $teacher->id)>
                {{ $teacher->user->name }} ({{ $teacher->nidn }})
            </option>
        @endforeach
    </flux:select>

    <flux:textarea name="deskripsi" label="Deskripsi" rows="3">{{ old('deskripsi', $course?->deskripsi) }}</flux:textarea>

    <flux:select name="status" label="Status">
        <option value="aktif" @selected(old('status', $course?->status ?? 'aktif') === 'aktif')>Aktif</option>
        <option value="nonaktif" @selected(old('status', $course?->status ?? 'aktif') === 'nonaktif')>Nonaktif</option>
    </flux:select>

    <div class="flex flex-col gap-2">
        <flux:label>Mahasiswa Peserta</flux:label>
        <div class="grid gap-2 rounded-lg border border-zinc-200 p-3 sm:grid-cols-2 dark:border-zinc-700">
            @forelse ($students as $student)
                <label class="flex items-center gap-2 text-sm">
                    <input
                        type="checkbox"
                        name="student_ids[]"
                        value="{{ $student->id }}"
                        @checked($selectedStudents->contains($student->id))
                        class="size-4 rounded border-zinc-300 text-zinc-900 dark:border-zinc-600 dark:bg-zinc-800"
                    >
                    <span>{{ $student->user->name }} ({{ $student->nim }})</span>
                </label>
            @empty
                <p class="text-sm text-zinc-500">Belum ada mahasiswa aktif. Tambahkan mahasiswa terlebih dahulu.</p>
            @endforelse
        </div>
        <flux:error name="student_ids" />
    </div>

    <div class="flex gap-2">
        <flux:button type="submit" variant="primary">Simpan</flux:button>
        <flux:button :href="route('courses.index')">Batal</flux:button>
    </div>
</form>
