<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |========================
        | USER
        |========================
        */
        DB::table('user')->insert([
            [
                'username' => 'admin',
                'password' => Hash::make('123'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => 'petugas',
                'password' => Hash::make('123'),
                'role' => 'petugas',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        /*
        |========================
        | PENYEWA
        |========================
        */
        DB::table('penyewa')->insert([
            [
                'nama' => 'Ikhbar',
                'username' => 'ikhbar',
                'no_hp' => '08123456789',
                'password' => Hash::make('123'),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        /*
        |========================
        | MASTER DATA
        |========================
        */
        DB::table('merk')->insert([
            ['nama' => 'Canon', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Sony', 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('kondisi')->insert([
            ['nama' => 'Baik', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Rusak Ringan', 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('kategori')->insert([
            ['nama' => 'Elektronik', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Outdoor', 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('denda')->insert([
            [
                'nama' => 'Telat',
                'jumlah' => 50000,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        /*
        |========================
        | ALAT
        |========================
        */
        DB::table('alat')->insert([
            [
                'nama' => 'Kamera Canon 700D',
                'merk_id' => 1,
                'kondisi_id' => 1,
                'kategori_id' => 1,
                'stok' => 5,
                'harga_sewa' => 150000,
                'gambar' => null,
                'deskripsi' => 'Kamera DSLR',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        /*
        |========================
        | ARTIKEL
        |========================
        */
        DB::table('artikel')->insert([
            [
                'user_id' => 1,
                'judul' => 'Cara Menyewa Alat',
                'slug' => 'cara-menyewa-alat',
                'gambar' => null,
                'isi' => 'Panduan menyewa alat...',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        /*
        |========================
        | PEMESANAN
        |========================
        */
        DB::table('pemesanan')->insert([
            [
                'user_id' => 1,
                'penyewa_id' => 1,
                'tanggal_sewa' => now(),
                'tanggal_kembali' => now(),
                'total' => 150000,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        /*
        |========================
        | DETAIL PEMESANAN
        |========================
        */
        DB::table('detailpemesanan')->insert([
            [
                'pemesanan_id' => 1,
                'alat_id' => 1,
                'denda_id' => null,
                'qty' => 1,
                'harga' => 150000,
                'subtotal' => 150000,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}