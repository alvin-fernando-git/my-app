<?php

namespace Database\Seeders;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;

class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        $dosen = [
            ['dosen1@les.test', 'Budi Santoso', '0711018801', '081234567801'],
            ['dosen2@les.test', 'Siti Rahmawati', '0722028502', '081234567802'],
            ['dosen3@les.test', 'Ahmad Fauzi', '0733038003', '081234567803'],
        ];

        foreach ($dosen as [$email, $nama, $nidn, $telepon]) {
            $user = User::updateOrCreate(
                ['email' => $email],
                ['name' => $nama, 'password' => 'password', 'role' => 'dosen', 'email_verified_at' => now()]
            );

            Teacher::updateOrCreate(
                ['user_id' => $user->id],
                ['nidn' => $nidn, 'nomor_telepon' => $telepon, 'alamat' => 'Surabaya, Jawa Timur', 'status' => 'aktif']
            );
        }
    }
}
