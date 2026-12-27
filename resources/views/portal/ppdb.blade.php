@extends('layouts.portal')
@section('content')
    <div class="card">
        <h1>PPDB {{ $currentUnit->name }}</h1>
        <p>Pendaftaran final dan pengelolaan calon siswa dilakukan oleh SMART. Anda akan diarahkan ke formulir resmi PPDB SMART.</p>
        <a class="btn" href="{{ $smartPortalUrl }}" target="_self">Buka Formulir PPDB SMART</a>
    </div>
@endsection
