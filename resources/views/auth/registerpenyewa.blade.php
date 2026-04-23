@extends('layouts.apptamu')

@section('title', 'Register Penyewa')

@section('content')

<div class="container d-flex justify-content-center align-items-center" style="min-height:90vh;">

    <div class="col-md-5 col-12">
        <div class="card shadow border-0">

            <div class="card-header text-center bg-success text-white">
                <h5 class="mb-0">Daftar Penyewa</h5>
            </div>

            <div class="card-body">

                <form action="#" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama" required>
                    </div>

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                    </div>

                    <div class="form-group">
                        <label>No HP</label>
                        <input type="text" name="no_hp" class="form-control" placeholder="Masukkan nomor HP">
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>

                    <button class="btn btn-success btn-block">
                        Daftar
                    </button>

                    <div class="text-center mt-3">
                        <a href="/loginpenyewa">Sudah punya akun? Login</a>
                    </div>

                </form>

            </div>

        </div>
    </div>

</div>

@endsection