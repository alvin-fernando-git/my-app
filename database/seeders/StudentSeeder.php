<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        // 5 akun mahasiswa tetap untuk demo (mahasiswa1@les.test ... mahasiswa5@les.test)
        $nama = ['Alvin Fernando', 'Rina Putri', 'Dimas Prasetyo', 'Nadia Safitri', 'Rizky Maulana'];

        foreach ($nama as $i => $n) {
            $no = $i + 1;

            $user = User::updateOrCreate(
                ['email' => "mahasiswa{$no}@les.test"],
                ['name' => $n, 'password' => 'password', 'role' => 'mahasiswa', 'email_verified_at' => now()]
            );

            Student::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nim' => '3125600'.str_pad((string) $no, 3, '0', STR_PAD_LEFT),
                    'nomor_telepon' => '08123456'.str_pad((string) $no, 4, '0', STR_PAD_LEFT),
                    'alamat' => 'Surabaya, Jawa Timur',
                    'status' => 'aktif',
                ]
            );
        }

        // Tambahan 5 mahasiswa acak
        if (Student::count() < 10) {
            Student::factory()->count(5)->aktif()->create();
        }
    }
}
