@extends('layout')

@section('tieudetrang')
    {{ $loaitin->ten }}
@endsection

@section('noidung')
    <h1>{{ $loaitin->ten }}</h1>

    @foreach ($listtin as $t)
        <div class="row">
            <h3>
                <a href="{{ url('/tin', [$t->id]) }}">
                    {{ $t->tieuDe }}
                </a>
            </h3>
            <p>{{ $t->tomTat }}</p>
        </div>
    @endforeach
@endsection
