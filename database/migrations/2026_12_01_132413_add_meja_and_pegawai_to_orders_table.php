<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // meja tidak boleh dihapus kalau masih punya pesanan
            $table->foreignId('meja_id')->nullable()->after('menu_id')
                  ->constrained('meja')->restrictOnDelete();

            // kalau pegawai dihapus, pesanan tetap ada (pelayan jadi kosong)
            $table->foreignId('pegawai_id')->nullable()->after('meja_id')
                  ->constrained('pegawai')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pegawai_id');
            $table->dropConstrainedForeignId('meja_id');
        });
    }
};