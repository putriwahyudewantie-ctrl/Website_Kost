<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('kamar')) {
            Schema::create('kamar', function (Blueprint $table) {
                $table->id();
                $table->string('nomor_kamar')->unique();
                $table->string('tipe_kamar');
                $table->decimal('harga', 12, 2);
                $table->string('status', 30)->default('tersedia');
                $table->text('keterangan')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('penghuni')) {
            Schema::create('penghuni', function (Blueprint $table) {
                $table->id();
                $table->foreignId('id_kamar')->constrained('kamar')->restrictOnDelete();
                $table->string('nama');
                $table->string('no_hp', 30)->nullable();
                $table->text('alamat')->nullable();
                $table->date('tanggal_masuk')->nullable();
                $table->date('tanggal_keluar')->nullable();
                $table->string('status', 30)->default('aktif');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('pembayaran')) {
            Schema::create('pembayaran', function (Blueprint $table) {
                $table->id();
                $table->foreignId('id_penghuni')->constrained('penghuni')->restrictOnDelete();
                $table->decimal('jumlah', 12, 2);
                $table->date('tanggal_bayar')->nullable();
                $table->date('tanggal_jatuh_tempo')->nullable();
                $table->string('status', 30)->default('belum_bayar');
                $table->string('metode_pembayaran')->nullable();
                $table->text('keterangan')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('pengaduan')) {
            Schema::create('pengaduan', function (Blueprint $table) {
                $table->id();
                $table->foreignId('id_penghuni')->constrained('penghuni')->restrictOnDelete();
                $table->string('judul', 150);
                $table->text('isi_pengaduan');
                $table->string('status', 30)->default('menunggu');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('foto_kamar')) {
            Schema::create('foto_kamar', function (Blueprint $table) {
                $table->id();
                $table->foreignId('id_kamar')->constrained('kamar')->cascadeOnDelete();
                $table->string('foto');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Existing installations may already contain these tables and their data.
    }
};
