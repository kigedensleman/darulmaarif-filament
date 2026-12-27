@extends('layouts.portal')
@section('content')
    <h1>Berita &amp; Artikel</h1>
    <div class="grid">
        @foreach ($posts as $post)
            <div class="card">
                <h3><a href="/berita/{{ $post->slug }}">{{ $post->title }}</a></h3>
                <p>{{ $post->excerpt }}</p>
            </div>
        @endforeach
    </div>
    {{ $posts->links() }}
@endsection
