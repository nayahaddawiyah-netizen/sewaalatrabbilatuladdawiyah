<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class seedersewaalatikhbar extends Seeder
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
            ],
            [
                'username' => 'petugas',
                'password' => Hash::make('123'),
                'role' => 'petugas',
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
            ]
        ]);

        /*
        |========================
        | MASTER DATA
        |========================
        */
        DB::table('merk')->insert([
            ['nama' => 'Canon'],
            ['nama' => 'Sony']
        ]);

        DB::table('kondisi')->insert([
            ['nama' => 'Baik'],
            ['nama' => 'Rusak Ringan']
        ]);

        DB::table('kategori')->insert([
            ['nama' => 'Elektronik'],
            ['nama' => 'Outdoor']
        ]);

        DB::table('denda')->insert([
            [
                'nama' => 'Terlambat',
                'jumlah' => 50000
            ]
        ]);

        /*
        |========================
        | ALAT
        |========================
        */
        DB::table('alat')->insert([
            [
                'nama' => 'Kamera Canon',
                'merk_id' => 1,
                'kondisi_id' => 1,
                'kategori_id' => 1,
                'stok' => 5,
                'harga_sewa' => 150000,
                'deskripsi' => 'Kamera bagus'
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
                'judul' => 'Cara Sewa Alat',
                'slug' => 'cara-sewa-alat',
                'isi' => 'Panduan lengkap menyewa alat'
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
                'status' => 'pending'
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
                'subtotal' => 150000
            ]
        ]);
    }
}