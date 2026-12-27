@extends('layouts.portal')
@section('content')
    <article class="card">
        <h1>{{ $post->title }}</h1>
        <div>{!! $post->content !!}</div>
    </article>
@endsection
