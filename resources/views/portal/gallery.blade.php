@extends('layouts.portal')
@section('content')
    <h1>Galeri</h1>
    @foreach ($albums as $album)
        <div class="card">
            <h3>{{ $album->title }}</h3>
            <p>{{ $album->description }}</p>
        </div>
    @endforeach
@endsection
