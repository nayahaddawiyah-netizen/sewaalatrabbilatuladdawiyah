@extends('layouts.appuser')

@section('title', 'Dashboard Admin')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->
    <div class="mb-4">
        <h3 class="font-weight-bold text-dark">Dashboard Admin</h3>
        <small class="text-muted">Ringkasan sistem sewa alat</small>
    </div>

    <!-- CARD STAT -->
    <div class="row">

        <div class="col-md-3">
            <div class="card text-white bg-primary shadow-lg border-0">
                <div class="card-body">
                    <h6>Total User</h6>
                    <h3>0</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-success shadow-lg border-0">
                <div class="card-body">
                    <h6>Total Penyewa</h6>
                    <h3>0</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-warning shadow-lg border-0">
                <div class="card-body">
                    <h6>Total Alat</h6>
                    <h3>0</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-danger shadow-lg border-0">
                <div class="card-body">
                    <h6>Total Transaksi</h6>
                    <h3>0</h3>
                </div>
            </div>
        </div>

    </div>

    <!-- CONTENT -->
    <div class="row mt-4">

        <!-- AKTIVITAS -->
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-header bg-dark text-white">
                    <h6 class="mb-0">Aktivitas Terbaru</h6>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">📌 Belum ada data aktivitas</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- RINGKASAN -->
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0">Ringkasan Sistem</h6>
                </div>
                <div class="card-body">
                    <p class="mb-2">✔ Sistem berjalan normal</p>
                    <p class="mb-2">✔ Database terhubung</p>
                    <p class="mb-0">✔ Semua fitur aktif</p>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection