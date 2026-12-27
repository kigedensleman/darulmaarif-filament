@extends('layouts.portal')
@section('content')
    <div class="card">
        <h1>{{ $currentUnit->name }}</h1>
        <p>{{ $currentUnit->address }}</p>
        <a class="btn" href="/ppdb">Daftar PPDB</a>
        <a class="btn" href="{{ $smartPortalUrl }}" target="_blank" rel="noopener">Portal SMART</a>
    </div>
    <h2>Berita Terbaru</h2>
    <div class="grid">
        @foreach ($posts as $post)
            <div class="card">
                <h3><a href="/berita/{{ $post->slug }}">{{ $post->title }}</a></h3>
                <p>{{ $post->excerpt }}</p>
            </div>
        @endforeach
    </div>
@endsection
