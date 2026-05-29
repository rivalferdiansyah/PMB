<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // LO WAJIB BUNGKUS PAKAI INI!
        Schema::table('pasiens', function (Blueprint $table) {
            // Baris ini baru bisa jalan karena ada variabel $table di atas
            $table->string('tgl_kunjungan_ulang')->nullable()->change();
            
            // Tambahkan sub_kategori juga di sini kalau belum ada
            if (!Schema::hasColumn('pasiens', 'sub_kategori')) {
                $table->string('sub_kategori')->nullable()->after('kategori');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pasiens', function (Blueprint $table) {
            // Balikin ke date kalau rollback
            $table->date('tgl_kunjungan_ulang')->nullable()->change();
            $table->dropColumn('sub_kategori');
        });
    }
};
