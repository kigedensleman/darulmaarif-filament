@extends('layouts.portal')
@section('content')
    <div class="card">
        <h1>Kontak — {{ $currentUnit->name }}</h1>
        <form method="POST" action="/kontak">
            @csrf
            <label>Nama <input type="text" name="name" value="{{ old('name') }}" required></label>
            <label>Email <input type="email" name="email" value="{{ old('email') }}"></label>
            <label>No. HP <input type="text" name="phone" value="{{ old('phone') }}"></label>
            <label>Subjek <input type="text" name="subject" value="{{ old('subject') }}"></label>
            <label>Pesan <textarea name="message" rows="4" required>{{ old('message') }}</textarea></label>
            <button class="btn" type="submit">Kirim Pesan</button>
        </form>
    </div>
@endsection
