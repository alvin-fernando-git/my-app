@php $isEdit = $schedule !== null; @endphp

<form action="{{ $action }}" method="POST" class="flex max-w-xl flex-col gap-5">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <flux:select name="course_id" label="Kelas">
        <option value="">-- Pilih Kelas --</option>
        @foreach ($courses as $course)
            <option value="{{ $course->id }}" @selected((int) old('course_id', $schedule?->course_id ?? request('course_id')) === $course->id)>
                {{ $course->nama }} - {{ $course->teacher->user->name }}
            </option>
        @endforeach
    </flux:select>

    <flux:input name="topik" label="Topik Pertemuan" :value="old('topik', $schedule?->topik)" />
    <flux:input name="tanggal" type="date" label="Tanggal" :value="old('tanggal', $schedule?->tanggal?->format('Y-m-d'))" />

    <div class="grid gap-5 sm:grid-cols-2">
        <flux:input name="jam_mulai" type="time" label="Jam Mulai" :value="old('jam_mulai', $schedule ? substr($schedule->jam_mulai, 0, 5) : '')" />
        <flux:input name="jam_selesai" type="time" label="Jam Selesai" :value="old('jam_selesai', $schedule ? substr($schedule->jam_selesai, 0, 5) : '')" />
    </div>

    <flux:select name="mode" label="Mode Kelas">
        <option value="">-- Pilih Mode --</option>
        <option value="online" @selected(old('mode', $schedule?->mode) === 'online')>Online</option>
        <option value="tatap_muka" @selected(old('mode', $schedule?->mode) === 'tatap_muka')>Tatap muka</option>
    </flux:select>

    <flux:input
        name="link_meeting"
        type="url"
        label="Link Meeting"
        description="Wajib diisi jika mode online (Zoom, Google Meet, dan sebagainya)."
        placeholder="https://meet.google.com/..."
        :value="old('link_meeting', $schedule?->link_meeting)"
    />

    <flux:input
        name="lokasi"
        label="Lokasi"
        description="Wajib diisi jika mode tatap muka (gedung dan ruangan)."
        :value="old('lokasi', $schedule?->lokasi)"
    />

    <div class="flex gap-2">
        <flux:button type="submit" variant="primary">Simpan</flux:button>
        <flux:button :href="route('schedules.index')">Batal</flux:button>
    </div>
</form>
