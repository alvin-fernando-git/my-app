@php $isEdit = $teacher !== null; @endphp

<form action="{{ $action }}" method="POST" class="flex max-w-xl flex-col gap-5">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <flux:input name="nama" label="Nama" autocomplete="name" placeholder="Nama lengkap dosen pengajar" :value="old('nama', $teacher?->user->name)" />
    <flux:input name="email" type="email" label="Email (untuk login)" autocomplete="email" spellcheck="false" placeholder="dosen@les.test" :value="old('email', $teacher?->user->email)" />
    <flux:input
        name="password"
        type="password"
        label="Password"
        viewable
        autocomplete="new-password"
        :description="$isEdit ? 'Kosongkan jika tidak ingin mengubah password.' : 'Minimal 8 karakter.'"
    />
    <flux:input name="nidn" label="NIDN" placeholder="Contoh: 0711018801" :value="old('nidn', $teacher?->nidn)" />
    <flux:input name="nomor_telepon" type="tel" label="Nomor Telepon" autocomplete="tel" placeholder="0812xxxxxxxx" :value="old('nomor_telepon', $teacher?->nomor_telepon)" />
    <flux:textarea name="alamat" label="Alamat" rows="3" autocomplete="street-address" placeholder="Alamat lengkap">{{ old('alamat', $teacher?->alamat) }}</flux:textarea>

    <flux:select name="status" label="Status">
        <option value="aktif" @selected(old('status', $teacher?->status ?? 'aktif') === 'aktif')>Aktif</option>
        <option value="nonaktif" @selected(old('status', $teacher?->status ?? 'aktif') === 'nonaktif')>Nonaktif</option>
    </flux:select>

    <div class="flex gap-2">
        <flux:button type="submit" variant="primary">Simpan</flux:button>
        <flux:button :href="route('teachers.index')">Batal</flux:button>
    </div>
</form>
