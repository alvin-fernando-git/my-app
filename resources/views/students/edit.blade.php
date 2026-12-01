<x-layouts.app>
    <div class="flex flex-col gap-6">
        <div>
            <flux:heading size="xl">Ubah Mahasiswa</flux:heading>
            <flux:subheading>{{ $student->user->name }} ({{ $student->nim }})</flux:subheading>
        </div>

        @include('students._form', [
            'student' => $student,
            'action' => route('students.update', $student),
        ])
    </div>
</x-layouts.app>
