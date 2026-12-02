@php
    $isEdit = $schedule !== null;
    $initialMode = old('mode', $schedule?->mode ?? '');
@endphp

<form
    action="{{ $action }}"
    method="POST"
    x-data="{ mode: @js($initialMode) }"
    class="flex max-w-xl flex-col gap-5"
>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    @if ($courses->isEmpty())
        <flux:callout variant="warning" icon="exclamation-triangle" heading="Belum ada kelas aktif. Tambahkan kelas les terlebih dahulu sebelum membuat jadwal.">
            <x-slot name="actions">
                <flux:button size="sm" variant="primary" :href="route('courses.create')">Tambah Kelas</flux:button>
            </x-slot>
        </flux:callout>
    @endif

    <flux:select name="course_id" label="Kelas">
        <option value="">-- Pilih Kelas --</option>
        @foreach ($courses as $course)
            <option value="{{ $course->id }}" @selected((int) old('course_id', $schedule?->course_id ?? request('course_id')) === $course->id)>
                {{ $course->nama }} - {{ $course->teacher->user->name }}{{ $course->status !== 'aktif' ? ' (Nonaktif)' : '' }}
            </option>
        @endforeach
    </flux:select>

    <flux:input name="topik" label="Topik Pertemuan" placeholder="Contoh: Pertemuan 1: Pengenalan" :value="old('topik', $schedule?->topik)" />
    <flux:input name="tanggal" type="date" label="Tanggal" :value="old('tanggal', $schedule?->tanggal?->format('Y-m-d'))" />

    <div class="grid gap-5 sm:grid-cols-2">
        <flux:input name="jam_mulai" type="time" label="Jam Mulai" :value="old('jam_mulai', $schedule ? substr($schedule->jam_mulai, 0, 5) : '')" />
        <flux:input name="jam_selesai" type="time" label="Jam Selesai" :value="old('jam_selesai', $schedule ? substr($schedule->jam_selesai, 0, 5) : '')" />
    </div>

    <flux:select name="mode" label="Mode Kelas" x-model="mode">
        <option value="">-- Pilih Mode --</option>
        <option value="online" @selected($initialMode === 'online')>Online</option>
        <option value="tatap_muka" @selected($initialMode === 'tatap_muka')>Tatap muka</option>
    </flux:select>

    <p x-show="mode === ''" class="text-xs text-zinc-500 dark:text-zinc-400">
        Pilih mode kelas untuk mengisi link meeting (Online) atau ruangan/lokasi (Tatap muka).
    </p>

    <div x-show="mode === 'online' || @js($errors->has('link_meeting'))" x-cloak>
        <flux:input
            name="link_meeting"
            type="url"
            label="Link Meeting"
            description="Wajib diisi jika mode online (Zoom, Google Meet, dan sebagainya)."
            placeholder="https://meet.google.com/..."
            spellcheck="false"
            input:x-bind:disabled="mode !== 'online'"
            :value="old('link_meeting', $schedule?->link_meeting)"
        />
    </div>

    <div x-show="mode === 'tatap_muka' || @js($errors->has('lokasi'))" x-cloak>
        <flux:input
            name="lokasi"
            label="Lokasi"
            description="Wajib diisi jika mode tatap muka (gedung dan ruangan)."
            placeholder="Contoh: Ruang 301"
            input:x-bind:disabled="mode !== 'tatap_muka'"
            :value="old('lokasi', $schedule?->lokasi)"
        />
    </div>

    <div class="flex gap-2">
        <flux:button type="submit" variant="primary">Simpan</flux:button>
        <flux:button :href="route('schedules.index')">Batal</flux:button>
    </div>
</form>
