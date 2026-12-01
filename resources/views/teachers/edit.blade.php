<x-layouts.app>
    <div class="flex flex-col gap-6">
        <div>
            <flux:heading size="xl">Ubah Dosen</flux:heading>
            <flux:subheading>{{ $teacher->user->name }} ({{ $teacher->nidn }})</flux:subheading>
        </div>

        @include('teachers._form', [
            'teacher' => $teacher,
            'action' => route('teachers.update', $teacher),
        ])
    </div>
</x-layouts.app>
