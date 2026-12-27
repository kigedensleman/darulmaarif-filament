@extends('layouts.portal')
@section('content')
    <h1>Daftar Unit Pendidikan</h1>
    <div class="grid">
        @foreach ($units as $unit)
            <div class="card">
                <h3>{{ $unit->name }}</h3>
                <p>{{ $unit->domain }}</p>
                <a class="btn" href="https://{{ $unit->domain }}" target="_blank" rel="noopener">Kunjungi</a>
            </div>
        @endforeach
    </div>
@endsection
