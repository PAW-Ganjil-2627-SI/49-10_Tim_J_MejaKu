<?php

namespace Database\Seeders;

use App\Models\Pegawai;
use Illuminate\Database\Seeder;

class PegawaiSeeder extends Seeder
{
    public function run(): void
    {
        // [nama, posisi, jabatan, kontak]
        $data = [
            ['Budi Santoso',   'Chef',   'Kepala Dapur',   '081234567801'],
            ['Sari Lestari',   'Waiter', 'Pelayan Senior', '081234567802'],
            ['Dewi Anggraini', 'Waiter', 'Pelayan',        '081234567803'],
            ['Rudi Hartono',   'Kasir',  'Kasir Utama',    '081234567804'],
        ];

        foreach ($data as $d) {
            Pegawai::updateOrCreate(
                ['nama' => $d[0]],
                ['posisi' => $d[1], 'jabatan' => $d[2], 'kontak' => $d[3]]
            );
        }
    }
}