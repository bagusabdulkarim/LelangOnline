<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // 1. Tabel Level
        Schema::create('tb_level', function (Blueprint $table) {
            $table->id('id_level');
            $table->enum('level', ['administrator', 'petugas']);
            $table->timestamps();
        });

        // 2. Tabel Petugas
        Schema::create('tb_petugas', function (Blueprint $table) {
            $table->id('id_petugas');
            $table->string('nama_petugas', 25);
            $table->string('username', 25)->unique();
            $table->string('password');
            $table->foreignId('id_level')->constrained('tb_level', 'id_level');
            $table->timestamps();
        });

        // 3. Tabel Masyarakat
        Schema::create('tb_masyarakat', function (Blueprint $table) {
            $table->id('id_user');
            $table->string('nama_lengkap', 25);
            $table->string('username', 25)->unique();
            $table->string('password');
            $table->string('telp', 25);
            $table->timestamps();
        });

        // 4. Tabel Barang
        Schema::create('tb_barang', function (Blueprint $table) {
            $table->id('id_barang');
            $table->string('nama_barang', 25);
            $table->date('tgl');
            $table->integer('harga_awal');
            $table->string('deskripsi_barang', 100);
            $table->timestamps();
        });

        // 5. Tabel Lelang
        Schema::create('tb_lelang', function (Blueprint $table) {
            $table->id('id_lelang');
            $table->foreignId('id_barang')->constrained('tb_barang', 'id_barang');
            $table->date('tgl_lelang');
            $table->integer('harga_akhir')->nullable();
            $table->foreignId('id_user')->nullable()->constrained('tb_masyarakat', 'id_user'); // Pemenang
            $table->foreignId('id_petugas')->constrained('tb_petugas', 'id_petugas'); // Petugas pembuka
            $table->enum('status', ['dibuka', 'ditutup'])->default('dibuka');
            $table->timestamps();
        });

        // 6. Tabel History Lelang (Penawaran)
        Schema::create('history_lelang', function (Blueprint $table) {
            $table->id('id_history');
            $table->foreignId('id_lelang')->constrained('tb_lelang', 'id_lelang');
            $table->foreignId('id_barang')->constrained('tb_barang', 'id_barang');
            $table->foreignId('id_user')->constrained('tb_masyarakat', 'id_user');
            $table->integer('penawaran_harga');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('history_lelang');
        Schema::dropIfExists('tb_lelang');
        Schema::dropIfExists('tb_barang');
        Schema::dropIfExists('tb_masyarakat');
        Schema::dropIfExists('tb_petugas');
        Schema::dropIfExists('tb_level');
    }
};
