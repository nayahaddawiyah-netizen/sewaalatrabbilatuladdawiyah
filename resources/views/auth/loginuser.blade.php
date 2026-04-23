@extends('layouts.apptamu')

@section('title', 'Login User')

@section('content')

<div class="container d-flex justify-content-center align-items-center" style="min-height:80vh;">

    <div class="col-md-4 col-12">
        <div class="card shadow border-0">

            <div class="card-header text-center bg-primary text-white">
                <h5 class="mb-0">Login User</h5>
            </div>

            <div class="card-body">

                <form action="{{ route('auth.user.proses') }}" method="POST">
                    @csrf

                    <div class="form-group mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                    </div>

                    <div class="form-group mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block w-100">
                        Login
                    </button>

                </form>

            </div>

        </div>

        @if(session('error'))
        <div class="alert alert-danger mt-3">
            {{ session('error') }}
        </div>
        @endif
        
    </div>

</div>

@endsection