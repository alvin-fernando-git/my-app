<x-layouts.app>
    <div class="flex flex-col gap-6">
        <div>
            <flux:heading size="xl">Ubah Kelas</flux:heading>
            <flux:subheading>{{ $course->nama }}</flux:subheading>
        </div>

        @include('courses._form', [
            'course' => $course,
            'action' => route('courses.update', $course),
        ])
    </div>
</x-layouts.app>
