<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        // [nama_supplier, kategori_bahan, jenis_pasokan, alamat_toko]
        $data = [
            ['Pasar Induk Segar',     'Segar',  'Sayur & buah',        'Jl. Pasar Induk No. 1'],
            ['Toko Daging Sejahtera', 'Segar',  'Daging & ayam',       'Jl. Raya Kemang No. 22'],
            ['UD Sembako Makmur',     'Kering', 'Beras, tepung, gula', 'Jl. Gudang Barat No. 5'],
        ];

        foreach ($data as [$nama, $kategori, $jenis, $alamat]) {
            Supplier::firstOrCreate(
                ['nama_supplier' => $nama],
                [
                    'kategori_bahan' => $kategori,
                    'jenis_pasokan'  => $jenis,
                    'alamat_toko'    => $alamat,
                ]
            );
        }
    }
}