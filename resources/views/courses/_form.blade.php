@php
    $isEdit = $course !== null;
    $selectedStudents = collect(old('student_ids', $course?->students->pluck('id')->all() ?? []))->map(fn ($id) => (int) $id);
@endphp

<form action="{{ $action }}" method="POST" class="flex max-w-xl flex-col gap-5">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    @if ($teachers->isEmpty())
        <flux:callout variant="warning" icon="exclamation-triangle" heading="Belum ada dosen aktif. Tambahkan dosen terlebih dahulu sebelum membuat kelas.">
            <x-slot name="actions">
                <flux:button size="sm" variant="primary" :href="route('teachers.create')">Tambah Dosen</flux:button>
            </x-slot>
        </flux:callout>
    @endif

    <flux:input name="nama" label="Nama Kelas" placeholder="Contoh: Les Pemrograman Web (PHP)" :value="old('nama', $course?->nama)" />

    <flux:select name="teacher_id" label="Dosen Pengampu">
        <option value="">-- Pilih Dosen --</option>
        @foreach ($teachers as $teacher)
            <option value="{{ $teacher->id }}" @selected((int) old('teacher_id', $course?->teacher_id) === $teacher->id)>
                {{ $teacher->user->name }} ({{ $teacher->nidn }}){{ $teacher->status !== 'aktif' ? ' (Nonaktif)' : '' }}
            </option>
        @endforeach
    </flux:select>

    <flux:textarea name="deskripsi" label="Deskripsi" rows="3" placeholder="Materi atau ringkasan kelas les...">{{ old('deskripsi', $course?->deskripsi) }}</flux:textarea>

    <flux:select name="status" label="Status">
        <option value="aktif" @selected(old('status', $course?->status ?? 'aktif') === 'aktif')>Aktif</option>
        <option value="nonaktif" @selected(old('status', $course?->status ?? 'aktif') === 'nonaktif')>Nonaktif</option>
    </flux:select>

    <div
        class="flex flex-col gap-2"
        x-data="{
            count: {{ $selectedStudents->count() }},
            updateCount() {
                this.count = this.$refs.studentList ? this.$refs.studentList.querySelectorAll('input[type=checkbox]:checked').length : 0;
            },
            toggleAll(state) {
                if (!this.$refs.studentList) return;
                this.$refs.studentList.querySelectorAll('input[type=checkbox]').forEach((el) => { el.checked = state; });
                this.updateCount();
            }
        }"
    >
        <div class="flex flex-wrap items-center justify-between gap-2">
            <flux:label>Mahasiswa Peserta (<span x-text="count">{{ $selectedStudents->count() }}</span> dipilih)</flux:label>
            @if ($students->isNotEmpty())
                <div class="flex items-center gap-2 text-xs">
                    <button type="button" x-on:click="toggleAll(true)" class="underline text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-zinc-200">Pilih semua</button>
                    <span class="text-zinc-400">&middot;</span>
                    <button type="button" x-on:click="toggleAll(false)" class="underline text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-zinc-200">Kosongkan</button>
                </div>
            @endif
        </div>
        <div x-ref="studentList" class="grid gap-2 rounded-lg border border-zinc-200 p-3 sm:grid-cols-2 dark:border-zinc-700">
            @forelse ($students as $student)
                <label class="flex cursor-pointer items-center gap-2 rounded px-1 py-0.5 text-sm hover:bg-zinc-50 dark:hover:bg-zinc-800/60">
                    <input
                        type="checkbox"
                        name="student_ids[]"
                        value="{{ $student->id }}"
                        @checked($selectedStudents->contains($student->id))
                        x-on:change="updateCount()"
                        class="size-4 rounded border-zinc-300 text-zinc-900 dark:border-zinc-600 dark:bg-zinc-800"
                    >
                    <span>
                        {{ $student->user->name }} ({{ $student->nim }})
                        @if ($student->status !== 'aktif')
                            <span class="text-xs text-zinc-500">(Nonaktif)</span>
                        @endif
                    </span>
                </label>
            @empty
                <p class="text-sm text-zinc-500 sm:col-span-2">
                    Belum ada mahasiswa aktif.
                    <a href="{{ route('students.create') }}" class="underline">Tambahkan mahasiswa terlebih dahulu.</a>
                </p>
            @endforelse
        </div>
        <flux:error name="student_ids" />
    </div>

    <div class="flex gap-2">
        <flux:button type="submit" variant="primary">Simpan</flux:button>
        <flux:button :href="route('courses.index')">Batal</flux:button>
    </div>
</form>
