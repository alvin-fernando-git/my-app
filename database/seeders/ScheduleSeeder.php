<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Course;
use App\Models\Schedule;
use Illuminate\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $today = now();

        foreach (Course::with('students')->orderBy('id')->get() as $i => $course) {
            // Kemarin (tatap muka, presensi sudah ditutup), hari ini (online, presensi belum dibuka),
            // dan minggu depan (tatap muka). Presensi hari ini sengaja belum dibuka agar alur
            // dosen membuka presensi, lalu mahasiswa absen, bisa dicoba langsung.
            $rows = [
                ['Pertemuan 1: Pengenalan', $today->copy()->subDay(), '08:00', '09:30', 'tatap_muka'],
                ['Pertemuan 2: Latihan Dasar', $today->copy(), '10:00', '11:30', 'online'],
                ['Pertemuan 3: Studi Kasus', $today->copy()->addWeek(), '13:00', '14:30', 'tatap_muka'],
            ];

            foreach ($rows as $n => [$topik, $tanggal, $mulai, $selesai, $mode]) {
                $schedule = Schedule::updateOrCreate(
                    ['course_id' => $course->id, 'topik' => $topik],
                    [
                        'tanggal' => $tanggal->toDateString(),
                        'jam_mulai' => $mulai,
                        'jam_selesai' => $selesai,
                        'mode' => $mode,
                        'lokasi' => $mode === 'tatap_muka' ? 'Gedung D4 Ruang '.(301 + $i) : null,
                        'link_meeting' => $mode === 'online' ? 'https://meet.google.com/les-'.($i + 1).'-demo' : null,
                    ]
                );

                if ($n === 0) {
                    $this->closePresence($schedule, $course);
                }
            }
        }
    }

    /** Contoh rekap kehadiran untuk pertemuan yang sudah lewat. */
    private function closePresence(Schedule $schedule, Course $course): void
    {
        $schedule->update([
            'presensi_status' => 'ditutup',
            'presensi_dibuka_pada' => $schedule->tanggal->copy()->setTime(8, 0),
            'presensi_ditutup_pada' => $schedule->tanggal->copy()->setTime(9, 30),
        ]);

        $status = ['hadir', 'hadir', 'izin', 'hadir', 'alpa', 'sakit'];

        foreach ($course->students->values() as $k => $student) {
            $s = $status[$k % count($status)];

            Attendance::updateOrCreate(
                ['schedule_id' => $schedule->id, 'student_id' => $student->id],
                [
                    'status' => $s,
                    'waktu_absen' => $s === 'hadir' ? $schedule->tanggal->copy()->setTime(8, 5 + $k) : null,
                ]
            );
        }
    }
}
