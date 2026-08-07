<?php

namespace Database\Seeders;

use App\Models\Kelas;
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
        // ================= Admin =================
        User::firstOrCreate(
            ['nis' => '1234567892'],
            [
                'nama_lengkap' => 'Admin Sistem',
                'kelas_id' => null,
                'email' => 'admin@gmail.com',
                'role' => 0,
                'password' => 'admin123'
            ]
        );

        // ================= Siswa & Bendahara per kelas =================
        // Format: ['kelas' => 'NAMA_KELAS', 'nama' => 'Nama Lengkap', 'nis' => 'NIS']
        // Password setiap user = NIS-nya masing-masing.
        $data = [
            // ---- Kelas VII ----
            ['kelas' => 'VII.1', 'nama' => 'Azzahra ayunindya saffana', 'nis' => '26.0177'],
            ['kelas' => 'VII.2', 'nama' => 'alifa fahrani ikbal', 'nis' => '26.0206'],
            ['kelas' => 'VII.3', 'nama' => 'Anisah Nur Arsy', 'nis' => '26.0249'],
            ['kelas' => 'VII.4', 'nama' => 'Khayla Almira Maritza', 'nis' => '26.0300'],
            ['kelas' => 'VII.5', 'nama' => 'ainun jariah', 'nis' => '26.0328'],
            ['kelas' => 'VII.6', 'nama' => 'siti adiba atmarini', 'nis' => '26.0395'],
            ['kelas' => 'VII.7', 'nama' => 'mirza Aqila Rifhan', 'nis' => '26.0423'],
            ['kelas' => 'VII.8', 'nama' => 'mutia rezky', 'nis' => '26.0473'],
            ['kelas' => 'VII.9', 'nama' => 'khaira lubna al insyirah', 'nis' => '26.0492'],
            ['kelas' => 'VII.SAINS', 'nama' => 'Siti Nuriyah Akil Musi', 'nis' => '26.0037'],
            ['kelas' => 'VII.TAHFIDZ', 'nama' => 'Aura dewi kusman', 'nis' => '26.0059'],
            ['kelas' => 'VII.Bilingual', 'nama' => 'Afiqah nayla', 'nis' => '26.0083'],
            ['kelas' => 'VII.Informatika', 'nama' => 'Haura Nazifah Hamzah', 'nis' => '25.0138'],

            // ---- Kelas VIII ----
            ['kelas' => 'VIII.1', 'nama' => 'ariqa fatina Amiruddin', 'nis' => '25.0170'],
            ['kelas' => 'VIII.2', 'nama' => 'Aryuka Fahira Yamin', 'nis' => '25.0209'],
            ['kelas' => 'VIII.3', 'nama' => 'Raiya Haura Insiyah', 'nis' => '25.0272'],
            ['kelas' => 'VIII.4', 'nama' => 'Abelian Putri Alesha', 'nis' => '25.0282'],
            ['kelas' => 'VIII.5', 'nama' => 'Deandera Fariza', 'nis' => '25.0334'],
            ['kelas' => 'VIII.6', 'nama' => 'Syaurah Afiqah', 'nis' => '25.0399'],
            ['kelas' => 'VIII.7', 'nama' => 'A. Venna Irwan Paturusi', 'nis' => '25.0401'],
            ['kelas' => 'VIII.8', 'nama' => 'Andi Aliyah Ainun Istihara', 'nis' => '25.0446'],
            ['kelas' => 'VIII.Sains', 'nama' => 'Khansa Azahra Setiawan', 'nis' => '25.0018'],
            ['kelas' => 'VIII.Bilingual', 'nama' => 'Audrey Ziva Ramadhani', 'nis' => '25.0094'],
            ['kelas' => 'VIII.INFORMATIKA', 'nama' => 'raaniyah danesh asri', 'nis' => '25.0154'],
            ['kelas' => 'VIII.TAHFIDZ', 'nama' => 'Alfatin khaerunnisa', 'nis' => '25.0046'],

            // ---- Kelas IX ----
            ['kelas' => 'IX.1', 'nama' => 'Indira Febriani Azka', 'nis' => '24.0259'],
            ['kelas' => 'IX.2', 'nama' => 'Nur Zahira Ghaisani', 'nis' => '24.0306'],
            ['kelas' => 'IX.3', 'nama' => 'Almira Shabrina A.', 'nis' => '24.0329'],
            ['kelas' => 'IX.4', 'nama' => 'Siti Fauziyah Anwar', 'nis' => '24.0397'],
            ['kelas' => 'IX.5', 'nama' => 'Filzah Nur Hadziqah Ahmad', 'nis' => '24.0407'],
            ['kelas' => 'IX.6', 'nama' => 'Andi Maura Aqifah M.', 'nis' => '24.0426'],
            ['kelas' => 'IX.Sains 1', 'nama' => 'Ainiya Nadiva', 'nis' => '24.0005'],
            ['kelas' => 'IX.Sains 2', 'nama' => 'aqilah deandra ramadhani', 'nis' => '24.0049'],
            ['kelas' => 'IX.Tahfidz 1', 'nama' => 'Nareswari Calya luwu Halide', 'nis' => '24.0110'],
            ['kelas' => 'IX.Informatika', 'nama' => 'Adreena Fajar', 'nis' => '24.0201'],
            ['kelas' => 'IX.Bilingual', 'nama' => 'Adeva Alviena Ayudia', 'nis' => '24.0164'],
        ];

        $nomorBendahara = 1;
        foreach ($data as $item) {
            $kelas = Kelas::firstOrCreate([
                'nama_kelas' => $item['kelas']
            ]);

            // ===== Siswa =====
            User::firstOrCreate(
                ['nis' => $item['nis']],
                [
                    'nama_lengkap' => $item['nama'],
                    'kelas_id' => $kelas->kelas_id,
                    'email' => $item['nis'] . '@gmail.com',
                    'role' => 2,
                    'password' => $item['nis']
                ]
            );

            // ===== Bendahara per kelas =====
            $nisBendahara = '77.' . str_pad($nomorBendahara, 4, '0', STR_PAD_LEFT);
            User::firstOrCreate(
                ['nis' => $nisBendahara],
                [
                    'nama_lengkap' => 'Bendahara ' . $item['kelas'],
                    'kelas_id' => $kelas->kelas_id,
                    'email' => 'bendahara' . str_pad($nomorBendahara, 3, '0', STR_PAD_LEFT) . '@gmail.com',
                    'role' => 1,
                    'password' => $nisBendahara
                ]
            );

            $nomorBendahara++;
        }
    }
}
