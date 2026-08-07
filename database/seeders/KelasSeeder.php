<?php

namespace Database\Seeders;

use App\Models\Kelas;
use Illuminate\Database\Seeder;


class KelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $daftarKelas = [
            // Kelas VII
            'VII.1', 'VII.2', 'VII.3', 'VII.4', 'VII.5', 'VII.6', 'VII.7', 'VII.8', 'VII.9',
            'VII.SAINS', 'VII.TAHFIDZ', 'VII.Bilingual', 'VII.Informatika',
            // Kelas VIII
            'VIII.1', 'VIII.2', 'VIII.3', 'VIII.4', 'VIII.5', 'VIII.6', 'VIII.7', 'VIII.8',
            'VIII.Sains', 'VIII.Bilingual', 'VIII.INFORMATIKA', 'VIII.TAHFIDZ',
            // Kelas IX
            'IX.1', 'IX.2', 'IX.3', 'IX.4', 'IX.5', 'IX.6',
            'IX.Sains 1', 'IX.Sains 2', 'IX.Tahfidz 1', 'IX.Informatika', 'IX.Bilingual',
        ];

        foreach ($daftarKelas as $namaKelas) {
            Kelas::firstOrCreate([
                'nama_kelas' => $namaKelas
            ]);
        }
    }
}
