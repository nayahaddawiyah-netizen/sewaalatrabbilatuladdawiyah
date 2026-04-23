<?php

namespace App\Http\Controllers\landing; 

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    // DATA DUMMY
    private function getArtikel()
    {
        return [
            [
                'judul' => 'Sewa Kamera Murah',
                'slug' => 'sewa-kamera-murah',
                'isi' => 'Kami menyediakan kamera terbaik dengan harga terjangkau.',
                'gambar' => 'default.jpg',
                'kategori' => 'kamera',
                'tag' => 'kamera'
            ],
            [
                'judul' => 'Sewa Drone Profesional',
                'slug' => 'sewa-drone',
                'isi' => 'Drone untuk kebutuhan fotografi dan videografi.',
                'gambar' => 'default.jpg',
                'kategori' => 'drone',
                'tag' => 'drone'
            ],
        ];
    }

    private function getKategori()
    {
        return [
            ['nama' => 'Kamera', 'slug' => 'kamera'],
            ['nama' => 'Drone', 'slug' => 'drone'],
        ];
    }

    public function home()
    {
        $artikel = $this->getArtikel();
        return view('landing.home', compact('artikel'));
    }

    // Method ini disamakan dengan web.php
    public function daftarKategori()
    {
        $kategori = $this->getKategori();
        return view('landing.daftarkategori', compact('kategori'));
    }

    public function detailArtikel($id) // Sesuaikan parameter {id} dari web.php
    {
        $artikel = collect($this->getArtikel())->first(); // Contoh sederhana
        return view('landing.detailartikel', compact('artikel'));
    }

    public function kategori($id)
    {
        $artikel = collect($this->getArtikel())->where('kategori', $id);
        $namaKategori = ucfirst($id);
        return view('landing.kategori', compact('artikel', 'namaKategori'));
    }

    public function tag($tag)
    {
        $artikel = collect($this->getArtikel())->filter(fn($item) => str_contains($item['tag'], $tag));
        return view('landing.tag', compact('artikel', 'tag'));
    }

    public function tentang()
    {
        return view('landing.tentang');
    }

    public function kontak()
    {
        return view('landing.kontak');
    }

    public function daftarIsi()
    {
        return view('landing.daftarisi');
    }
}