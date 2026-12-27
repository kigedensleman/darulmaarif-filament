@extends('layouts.portal')
@section('content')
    <article class="card">
        <h1>{{ $page->title }}</h1>
        <div>{!! $page->content !!}</div>
    </article>
@endsection
