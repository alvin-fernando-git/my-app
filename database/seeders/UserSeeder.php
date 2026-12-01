<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@les.test'],
            ['name' => 'Admin Les', 'password' => 'password', 'role' => 'admin', 'email_verified_at' => now()]
        );
    }
}
