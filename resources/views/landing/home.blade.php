@extends('layouts.apptamu')

@section('content')

<!-- HERO (HIJAU CERAH) -->
<div class="jumbotron mb-4" style="background: linear-gradient(135deg, #28a745, #a8e6cf);">
    <div class="container text-center text-white">
        <h2 class="font-weight-bold">Sewa Alat Jadi Lebih Mudah</h2>
        <p class="mb-0">Temukan berbagai alat terbaik untuk kebutuhan Anda</p>
    </div>
</div>

<div class="container">

    @php
        $artikel = $artikel ?? [
            [
                'judul' => 'Cara Menyewa Alat dengan Mudah',
                'isi' => 'Panduan lengkap cara menyewa alat dengan cepat dan aman.',
                'slug' => 'cara-menyewa',
                'gambar' => null
            ],
            [
                'judul' => 'Tips Merawat Alat Sewa',
                'isi' => 'Beberapa tips agar alat tetap awet dan tidak cepat rusak.',
                'slug' => 'tips-merawat',
                'gambar' => null
            ],
            [
                'judul' => 'Keuntungan Sewa Dibanding Beli',
                'isi' => 'Mengapa menyewa alat lebih hemat daripada membeli.',
                'slug' => 'keuntungan-sewa',
                'gambar' => null
            ]
        ];

        $kategori = ['Elektronik','Outdoor','Konstruksi','Event'];
    @endphp

    <div class="row">

        <!-- ================= KONTEN ================= -->
        <div class="col-lg-8">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 font-weight-bold">Artikel Terbaru</h5>
                    <a href="/kategori" class="btn btn-outline-success btn-sm">
                        Lihat Semua
                    </a>
                </div>

                <div class="card-body">

                    <div class="row">
                        @foreach($artikel as $item)
                        <div class="col-md-6 col-12">

                            <div class="card mb-4 border-0 shadow-sm h-100 hover-card">

                                <div style="height:180px; overflow:hidden;">
                                    <img 
                                        src="{{ $item['gambar'] 
                                            ? asset('uploads/artikel/' . $item['gambar']) 
                                            : 'https://picsum.photos/400/300?random=' . rand(1,100) }}" 
                                        class="w-100 h-100"
                                        style="object-fit:cover;">
                                </div>

                                <div class="card-body d-flex flex-column">
                                    <h6 class="font-weight-bold">
                                        {{ $item['judul'] }}
                                    </h6>

                                    <p class="text-muted small">
                                        {{ \Illuminate\Support\Str::limit($item['isi'], 80) }}
                                    </p>

                                    <div class="mt-auto">
                                        <a href="{{ url('/artikel/' . ($item['slug'] ?? 'slug')) }}" 
                                           class="btn btn-success btn-sm btn-block">
                                           Baca Selengkapnya
                                        </a>
                                    </div>
                                </div>

                            </div>

                        </div>
                        @endforeach
                    </div>

                </div>
            </div>

        </div>

        <!-- ================= SIDEBAR ================= -->
        <div class="col-lg-4">

            <!-- KATEGORI -->
            <div class="card shadow-sm mb-3 border-0">
                <div class="card-header bg-white font-weight-bold">
                    Kategori
                </div>
                <div class="list-group list-group-flush">
                    @foreach($kategori as $k)
                        <a href="#" class="list-group-item list-group-item-action">
                            {{ $k }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- INFO -->
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h6 class="font-weight-bold">Butuh Bantuan?</h6>
                    <p class="text-muted small">Hubungi kami kapan saja</p>
                    <a href="/kontak" class="btn btn-outline-success btn-sm btn-block">
                        Kontak Kami
                    </a>
                </div>
            </div>

        </div>

    </div>

</div>

<style>
.hover-card {
    transition: 0.3s;
}
.hover-card:hover {
    transform: translateY(-5px);
}
</style>

@endsection