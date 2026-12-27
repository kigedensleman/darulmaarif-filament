@extends('layouts.portal')
@section('content')
<section class="hero">
    <div class="hero-inner">
        <div class="hero-copy">
            <span class="eyebrow">Yayasan Darul Ma'arif</span>
            <h1>Mendidik <em>berilmu</em>, membangun berakhlak.</h1>
            <p>Mendampingi tumbuh-kembang peserta didik melalui pendidikan PAUD, MDTU, dan MTs dalam satu ekosistem yayasan yang modern dan terhubung.</p>
            <div class="hero-actions">
                <a class="button button-primary" href="/unit">Lihat Jenjang Pendidikan →</a>
                <a class="button button-ghost" href="{{ $smartLoginUrl }}">Masuk Portal SMART</a>
            </div>
        </div>
    </div>
</section>
<main class="portal-main">
    <div class="section-heading">
        <div><span class="eyebrow" style="color:var(--brand)">Ringkasan SMART</span><h2>Satu data, banyak layanan</h2></div>
    </div>
    <div class="grid">
        <div class="card"><small style="color:#64748b">TOTAL SISWA</small><h3 style="font-size:44px;margin:10px 0">{{ $smartSummary['students_total'] ?? '—' }}</h3><p>Data siswa terpusat pada SMART.</p></div>
        <div class="card"><small style="color:#64748b">PENDAFTAR PPDB</small><h3 style="font-size:44px;margin:10px 0">{{ $smartSummary['applicants_total'] ?? '—' }}</h3><p>Penerimaan siswa final dikelola SMART.</p></div>
        <div class="card"><small style="color:#64748b">JENJANG AKTIF</small><h3 style="font-size:44px;margin:10px 0">{{ $units->where('scope','unit')->count() }}</h3><p>PAUD, MDTU, dan MTs terhubung.</p></div>
    </div>

    <div class="section-heading" style="margin-top:72px"><div><span class="eyebrow" style="color:var(--brand)">Satuan Pendidikan</span><h2>Temukan jenjang terbaik</h2></div></div>
    <div class="grid">
        @foreach ($units->where('scope','unit') as $unit)
            <article class="card" style="position:relative;overflow:hidden;padding:0">
                <div style="height:150px;background:linear-gradient(135deg,{{ $unit->theme_color }},#10291d);position:relative">
                    <span style="position:absolute;right:18px;bottom:-24px;width:70px;height:70px;border:8px solid #fff;border-radius:50%;background:{{ $unit->theme_color }};display:grid;place-items:center;color:#fff;font-family:'Playfair Display',serif;font-size:24px">{{ strtoupper(substr($unit->short_name ?: $unit->name,0,1)) }}</span>
                </div>
                <div style="padding:24px"><h3 style="margin:8px 0 6px">{{ $unit->name }}</h3><p style="color:#64748b;line-height:1.7">Profil, program unggulan, berita, galeri, dan pintu PPDB jenjang.</p><a class="card-link" href="https://{{ $unit->domain }}">Kunjungi situs →</a></div>
            </article>
        @endforeach
    </div>

    @if($posts->isNotEmpty())
    <div class="section-heading" style="margin-top:72px"><div><span class="eyebrow" style="color:var(--brand)">Informasi</span><h2>Berita terbaru</h2></div><a class="card-link" href="/berita">Lihat semua →</a></div>
    <div class="grid">
        @foreach($posts as $post)
            <article class="card"><small style="color:var(--brand)">{{ $post->category->name ?? 'Yayasan' }}</small><h3 style="margin:12px 0">{{ $post->title }}</h3><p style="color:#64748b;line-height:1.7">{{ $post->excerpt }}</p><a class="card-link" href="/berita/{{ $post->slug }}">Baca berita →</a></article>
        @endforeach
    </div>
    @endif
</main>
@endsection
