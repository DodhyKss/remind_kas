<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::create([
            'nama_lengkap' => 'Bendahara Tester',
            'nis' => '1234567891',
            'kelas_id' => 1,
            'email' => 'bendahara@gmail.com',
            'role' => 1,
            'password' => 'bendahara123'
        ]);

        User::create([
            'nama_lengkap' => 'Siswa Tester',
            'nis' => '1234567890',
            'kelas_id' => 1,
            'email' => 'siswa@gmail.com',
            'role' => 2,
            'password' => 'siswa123'
        ]);
    }
}
