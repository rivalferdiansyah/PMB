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
        Schema::create('pasiens', function (Blueprint $table) {
            $table->id();
            $table->string('nik', 20)->nullable();
            $table->string('nama');
            $table->integer('umur')->nullable(); // Wajib ada biar nggak error 'column not found'
            $table->text('alamat')->nullable();
            $table->string('kategori')->nullable();
            
            // Tambahkan semua medical details di sini sekalian
            $table->string('suhu_tensi')->nullable();
            $table->string('obat')->nullable();
            $table->integer('harga')->nullable();
            $table->string('no_reg')->nullable();
            $table->string('nama_suami')->nullable();
            $table->date('tgl_partus')->nullable();
            $table->string('jam_partus')->nullable();
            $table->enum('jk', ['L', 'P'])->nullable();
            $table->string('bb_pb_lk')->nullable();
            $table->string('as_score')->nullable();
            $table->date('tgl_keluar')->nullable();
            $table->text('diagnosa')->nullable();
            $table->string('pembayaran')->nullable();
            $table->integer('kunjungan_ke')->nullable();
            $table->date('tgl_kunjungan_ulang')->nullable();
            $table->date('tgl_lahir')->nullable();
            $table->string('nama_ayah')->nullable();
            $table->string('bb')->nullable();
            $table->string('tb')->nullable();
            $table->string('jenis_imunisasi')->nullable();
            $table->text('pengobatan')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pasiens');
    }
};
