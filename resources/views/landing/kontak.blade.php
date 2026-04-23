@extends('layouts.apptamu')

@section('content')
<div class="container mt-4">

    <div class="card">
        <div class="card-body">

            <h4>Kontak Kami</h4>

            <form method="POST" action="/kontak">
                @csrf

                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control">
                </div>

                <div class="form-group">
                    <label>Pesan</label>
                    <textarea name="pesan" class="form-control"></textarea>
                </div>

                <button class="btn btn-primary">Kirim</button>
            </form>

        </div>
    </div>

</div>
@endsection