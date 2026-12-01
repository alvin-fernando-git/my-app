<x-layouts.app>
    <div class="flex flex-col gap-6">
        <div>
            <flux:heading size="xl">Ubah Jadwal</flux:heading>
            <flux:subheading>{{ $schedule->topik }}</flux:subheading>
        </div>

        @include('schedules._form', [
            'schedule' => $schedule,
            'action' => route('schedules.update', $schedule),
        ])
    </div>
</x-layouts.app>
