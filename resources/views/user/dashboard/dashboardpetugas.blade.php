@extends('layouts.appuser')

@section('title', 'Dashboard Petugas')

@section('content')

<div class="container-fluid">

    <!-- HEADER -->
    <div class="mb-4">
        <h3 class="font-weight-bold text-primary">Dashboard Petugas</h3>
        <small class="text-muted">Aktivitas operasional harian sistem sewa</small>
    </div>

    <!-- STAT CARD -->
    <div class="row">

        <div class="col-md-4">
            <div class="card bg-gradient-info text-white shadow border-0">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6>Pemesanan Hari Ini</h6>
                        <h3>0</h3>
                    </div>
                    <i class="fas fa-shopping-cart fa-3x opacity-50"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-gradient-success text-white shadow border-0">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6>Pembayaran Masuk</h6>
                        <h3>0</h3>
                    </div>
                    <i class="fas fa-money-bill-wave fa-3x opacity-50"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-gradient-warning text-white shadow border-0">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6>Alat Dipinjam</h6>
                        <h3>0</h3>
                    </div>
                    <i class="fas fa-tools fa-3x opacity-50"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- AKTIVITAS -->
    <div class="row mt-4">

        <div class="col-md-12">
            <div class="card shadow border-0">

                <div class="card-header bg-dark text-white">
                    <h6 class="mb-0">🔥 Aktivitas Operasional</h6>
                </div>

                <div class="card-body">

                    <div class="alert alert-info">
                        📌 Belum ada aktivitas hari ini
                    </div>

                    <div class="list-group">

                        <div class="list-group-item">
                            🕒 Menunggu data pemesanan baru...
                        </div>

                        <div class="list-group-item">
                            💳 Menunggu konfirmasi pembayaran...
                        </div>

                        <div class="list-group-item">
                            📦 Monitoring alat yang sedang dipinjam...
                        </div>

                    </div>

                </div>

            </div>
        </div>

    </div>

</div>

@endsection