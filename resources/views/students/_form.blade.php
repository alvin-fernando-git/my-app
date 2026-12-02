@php $isEdit = $student !== null; @endphp

<form action="{{ $action }}" method="POST" class="flex max-w-xl flex-col gap-5">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <flux:input name="nama" label="Nama" autocomplete="name" placeholder="Nama lengkap mahasiswa" :value="old('nama', $student?->user->name)" />
    <flux:input name="email" type="email" label="Email (untuk login)" autocomplete="email" spellcheck="false" placeholder="nama@les.test" :value="old('email', $student?->user->email)" />
    <flux:input
        name="password"
        type="password"
        label="Password"
        viewable
        autocomplete="new-password"
        :description="$isEdit ? 'Kosongkan jika tidak ingin mengubah password.' : 'Minimal 8 karakter.'"
    />
    <flux:input name="nim" label="NIM" placeholder="Contoh: 3125600001" :value="old('nim', $student?->nim)" />
    <flux:input name="nomor_telepon" type="tel" label="Nomor Telepon" autocomplete="tel" placeholder="0812xxxxxxxx" :value="old('nomor_telepon', $student?->nomor_telepon)" />
    <flux:textarea name="alamat" label="Alamat" rows="3" autocomplete="street-address" placeholder="Alamat lengkap">{{ old('alamat', $student?->alamat) }}</flux:textarea>

    <flux:select name="status" label="Status">
        <option value="aktif" @selected(old('status', $student?->status ?? 'aktif') === 'aktif')>Aktif</option>
        <option value="nonaktif" @selected(old('status', $student?->status ?? 'aktif') === 'nonaktif')>Nonaktif</option>
    </flux:select>

    <div class="flex gap-2">
        <flux:button type="submit" variant="primary">Simpan</flux:button>
        <flux:button :href="route('students.index')">Batal</flux:button>
    </div>
</form>
