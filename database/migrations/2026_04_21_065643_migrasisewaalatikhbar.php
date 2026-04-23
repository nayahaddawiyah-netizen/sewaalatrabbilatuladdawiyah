<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // USER
        Schema::create('user', function (Blueprint $table) {
            $table->id();
            $table->string('username')->unique();
            $table->string('password');
            $table->enum('role', ['admin','petugas'])->default('petugas');
            $table->timestamps();
        });

        // PENYEWA
        Schema::create('penyewa', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('username')->unique();
            $table->string('no_hp')->nullable();
            $table->string('password');
            $table->timestamps();
        });

        // MERK
        Schema::create('merk', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->timestamps();
        });

        // KONDISI
        Schema::create('kondisi', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->timestamps();
        });

        // KATEGORI
        Schema::create('kategori', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->timestamps();
        });

        // DENDA
        Schema::create('denda', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->decimal('jumlah', 12, 2);
            $table->timestamps();
        });

        // ALAT
        Schema::create('alat', function (Blueprint $table) {
            $table->id();
            $table->string('nama');

            $table->foreignId('merk_id')->constrained('merk')->cascadeOnDelete();
            $table->foreignId('kondisi_id')->constrained('kondisi')->cascadeOnDelete();
            $table->foreignId('kategori_id')->constrained('kategori')->cascadeOnDelete();

            $table->integer('stok')->default(0);
            $table->decimal('harga_sewa', 12, 2);
            $table->string('gambar')->nullable();
            $table->text('deskripsi')->nullable();

            $table->timestamps();
        });

        // ARTIKEL
        Schema::create('artikel', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained('user')->cascadeOnDelete();

            $table->string('judul');
            $table->string('slug')->unique();
            $table->string('gambar')->nullable();
            $table->text('isi');

            $table->timestamps();
        });

        // PEMESANAN
        Schema::create('pemesanan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained('user')->cascadeOnDelete();
            $table->foreignId('penyewa_id')->constrained('penyewa')->cascadeOnDelete();

            $table->date('tanggal_sewa');
            $table->date('tanggal_kembali');

            $table->decimal('total', 12, 2)->default(0);
            $table->enum('status', ['pending','disetujui','selesai','dibatalkan'])->default('pending');

            $table->timestamps();
        });

        // DETAIL PEMESANAN (TANPA UNDERSCORE)
        Schema::create('detailpemesanan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pemesanan_id')->constrained('pemesanan')->cascadeOnDelete();
            $table->foreignId('alat_id')->constrained('alat')->cascadeOnDelete();
            $table->foreignId('denda_id')->nullable()->constrained('denda')->nullOnDelete();

            $table->integer('qty');
            $table->decimal('harga', 12, 2);
            $table->decimal('subtotal', 12, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detailpemesanan');
        Schema::dropIfExists('pemesanan');
        Schema::dropIfExists('artikel');
        Schema::dropIfExists('alat');
        Schema::dropIfExists('denda');
        Schema::dropIfExists('kategori');
        Schema::dropIfExists('kondisi');
        Schema::dropIfExists('merk');
        Schema::dropIfExists('penyewa');
        Schema::dropIfExists('user');
    }
};