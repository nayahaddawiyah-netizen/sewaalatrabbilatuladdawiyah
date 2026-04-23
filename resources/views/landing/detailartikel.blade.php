@extends('layouts.apptamu')

@section('content')

<div class="container mt-4">

    <!-- CARD DETAIL -->
    <div class="card shadow-sm border-0">

        <!-- IMAGE -->
        <div style="max-height:400px; overflow:hidden;">
            <img 
                src="{{ asset('uploads/artikel/' . ($artikel->gambar ?? 'default.jpg')) }}" 
                class="w-100"
                style="object-fit:cover;"
            >
        </div>

        <!-- BODY -->
        <div class="card-body">

            <!-- JUDUL -->
            <h3 class="font-weight-bold mb-2">
                {{ $artikel->judul ?? 'Judul Artikel' }}
            </h3>

            <!-- META -->
            <p class="text-muted small mb-3">
                {{ $artikel->created_at ?? now() }}
            </p>

            <hr>

            <!-- ISI -->
            <p style="line-height:1.8;">
                {{ $artikel->isi ?? 'Isi artikel belum tersedia.' }}
            </p>

            <hr>

            <!-- BACK -->
            <a href="/" class="btn btn-outline-primary btn-sm">
                ← Kembali
            </a>

        </div>

    </div>

</div>

@endsection