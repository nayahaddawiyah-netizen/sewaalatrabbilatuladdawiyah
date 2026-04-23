@extends('layouts.apptamu')

@section('content')
<div class="container mt-4">

    <h4>Tag: {{ $tag ?? '' }}</h4>

    <div class="row">
        @foreach($artikel ?? [] as $item)
        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-body">
                    <h5>{{ $item->judul }}</h5>
                    <a href="/artikel/{{ $item->slug }}" class="btn btn-primary btn-sm">Detail</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

</div>
@endsection