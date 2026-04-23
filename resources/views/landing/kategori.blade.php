@extends('layouts.apptamu')

@section('content')
<div class="container mt-4">

    @php
        $namaKategori = $namaKategori ?? 'Kategori Demo';

        $artikel = $artikel ?? [
            [
                'judul' => 'Alat Kamera Terbaik',
                'slug' => 'alat-kamera'
            ],
            [
                'judul' => 'Sewa Sound System Murah',
                'slug' => 'sound-system'
            ],
            [
                'judul' => 'Lighting untuk Event',
                'slug' => 'lighting-event'
            ]
        ];
    @endphp

    <h4 class="mb-3">Kategori: {{ $namaKategori }}</h4>

    <div class="row">
        @foreach($artikel as $item)
        <div class="col-md-4 col-12">
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <h5>{{ $item['judul'] }}</h5>
                    <a href="{{ url('/artikel/' . $item['slug']) }}" class="btn btn-sm btn-primary">
                        Detail
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

</div>
@endsection