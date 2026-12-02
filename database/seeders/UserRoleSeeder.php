<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserRoleSeeder extends Seeder
{
    // membuat 2 akun contoh: 1 admin, 1 peserta (password keduanya: password)
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@tiket.test'],
            ['name' => 'Admin', 'password' => bcrypt('password'), 'role' => 'admin']
        );

        User::updateOrCreate(
            ['email' => 'peserta@tiket.test'],
            ['name' => 'Peserta', 'password' => bcrypt('password'), 'role' => 'peserta']
        );
    }
}
