<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(UserSeeder::class);
        $this->call(MejaSeeder::class);
        $this->call(MenuSeeder::class);
        $this->call(PegawaiSeeder::class);
        $this->call(SupplierSeeder::class);
    }
}