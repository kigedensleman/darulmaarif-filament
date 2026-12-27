@extends('layouts.portal')
@section('content')
    <div class="card">
        <h1>{{ $currentUnit->name }}</h1>
        <p>Portal resmi yayasan &amp; pintu masuk seluruh jenjang pendidikan.</p>
        <a class="btn" href="{{ $smartPortalUrl }}" target="_blank" rel="noopener">Masuk Portal SMART (Wali Murid &amp; Keuangan)</a>
    </div>
    <div class="grid">
        <div class="card"><h3>Total Siswa (SMART)</h3><p style="font-size:1.5rem;font-weight:700;">{{ $smartSummary['students_total'] ?? '—' }}</p></div>
        <div class="card"><h3>Pendaftar PPDB (SMART)</h3><p style="font-size:1.5rem;font-weight:700;">{{ $smartSummary['applicants_total'] ?? '—' }}</p></div>
    </div>
    <h2>Satuan Pendidikan</h2>
    <div class="grid">
        @foreach ($units as $u)
            <div class="card">
                <h3>{{ $u->name }}</h3>
                <p><code>https://{{ $u->domain }}</code></p>
                <a class="btn" href="https://{{ $u->domain }}" target="_blank" rel="noopener">Buka Situs</a>
            </div>
        @endforeach
    </div>
@endsection
