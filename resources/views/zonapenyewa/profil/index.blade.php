@extends('layouts.apppenyewa')

@section('content')
<div class="container">
    <h3>Profil Penyewa</h3>

    <p><strong>Nama:</strong> {{ session('nama') }}</p>
    <p><strong>Username:</strong> {{ session('username') }}</p>
</div>
@endsection