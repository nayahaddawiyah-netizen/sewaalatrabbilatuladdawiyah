@extends('layouts.apptamu')

@section('content')
<div class="container mt-4">

    @php
        $kategori = $kategori ?? [
            ['nama' => 'Elektronik', 'slug' => 'elektronik'],
            ['nama' => 'Outdoor', 'slug' => 'outdoor'],
            ['nama' => 'Konstruksi', 'slug' => 'konstruksi'],
            ['nama' => 'Event', 'slug' => 'event'],
        ];
    @endphp

    <div class="row">
        @foreach($kategori as $k)
        <div class="col-md-3 col-6">
            <div class="card text-center shadow-sm h-100">
                <div class="card-body d-flex flex-column justify-content-center">
                    
                    <h5 class="mb-3 font-weight-bold">
                        {{ $k['nama'] }}
                    </h5>

                    <a href="{{ url('/kategori/' . $k['slug']) }}" 
                       class="btn btn-outline-primary btn-sm">
                        Lihat
                    </a>

                </div>
            </div>
        </div>
        @endforeach
    </div>

</div>
@endsection