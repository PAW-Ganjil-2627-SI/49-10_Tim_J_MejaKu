<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pegawai', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->enum('posisi', ['Chef', 'Waiter', 'Kasir']);
            $table->string('jabatan', 100);
            $table->string('kontak', 20);
            // tanpa timestamps, karena model Pegawai memakai $timestamps = false
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pegawai');
    }
};