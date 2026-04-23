@extends('layouts.apptamu')

@section('content')
<div class="container mt-4">

    <div class="card">
        <img src="/uploads/artikel/{{ $artikel->gambar }}" class="card-img-top">
        <div class="card-body">
            <h3>{{ $artikel->judul }}</h3>
            <p class="text-muted">
                Kategori: {{ $artikel->kategori->nama ?? '-' }}
            </p>

            <div>{!! $artikel->isi !!}</div>
        </div>
    </div>

</div>
@endsection