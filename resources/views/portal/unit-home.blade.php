@extends('layouts.portal')
@section('content')
<section class="hero">
    <div class="hero-inner">
        <div class="hero-copy">
            <span class="eyebrow">Satuan Pendidikan {{ $currentUnit->short_name ?: $currentUnit->name }}</span>
            <h1>{{ $currentUnit->short_name ?: $currentUnit->name }} <em>masa depan</em> cerah.</h1>
            <p>Membangun karakter, wawasan, dan keterampilan peserta didik melalui pembelajaran yang hangat, disiplin, dan berorientasi masa depan.</p>
            <div class="hero-actions">
                <a class="button button-primary" href="/ppdb">Daftar PPDB Sekarang →</a>
                @if($currentUnit->whatsapp)
                    <a class="button button-ghost" href="https://wa.me/{{ preg_replace('/[^0-9]/','',$currentUnit->whatsapp) }}" target="_blank" rel="noopener">Hubungi via WhatsApp</a>
                @else
                    <a class="button button-ghost" href="/kontak">Hubungi Sekolah</a>
                @endif
            </div>
        </div>
    </div>
</section>
<main class="portal-main">
    @if($pages->isNotEmpty())
    <div class="section-heading"><div><span class="eyebrow" style="color:var(--brand)">Profil Jenjang</span><h2>Tentang {{ $currentUnit->name }}</h2></div></div>
    <div class="grid">
        @foreach($pages as $page)
            <article class="card"><h3 style="margin:4px 0 12px">{{ $page->title }}</h3><p style="color:#64748b;line-height:1.7">{{ Str::limit(strip_tags($page->content),120) }}</p><a class="card-link" href="/profil/{{ $page->slug }}">Selengkapnya →</a></article>
        @endforeach
    </div>
    @endif

    <div class="section-heading" style="margin-top:72px"><div><span class="eyebrow" style="color:var(--brand)">Informasi Terbaru</span><h2>Berita & kegiatan</h2></div><a class="card-link" href="/berita">Lihat semua →</a></div>
    <div class="grid">
        @forelse($posts as $post)
            <article class="card"><small style="color:var(--brand)">{{ $post->category->name ?? 'Jenjang' }}</small><h3 style="margin:12px 0">{{ $post->title }}</h3><p style="color:#64748b;line-height:1.7">{{ $post->excerpt }}</p><a class="card-link" href="/berita/{{ $post->slug }}">Baca berita →</a></article>
        @empty
            <div class="card"><h3>Informasi segera hadir</h3><p style="color:#64748b">Berita khusus jenjang akan ditampilkan di sini.</p></div>
        @endforelse
    </div>

    @if($albums->isNotEmpty())
    <div class="section-heading" style="margin-top:72px"><div><span class="eyebrow" style="color:var(--brand)">Dokumentasi</span><h2>Galeri kegiatan</h2></div><a class="card-link" href="/galeri">Lihat galeri →</a></div>
    <div class="grid">
        @foreach($albums as $album)
            <article class="card" style="min-height:180px;background:linear-gradient(135deg,{{ $currentUnit->theme_color }},#10291d);color:#fff"><h3 style="margin:8px 0">{{ $album->title }}</h3><p style="opacity:.75">{{ $album->items_count }} dokumentasi</p></article>
        @endforeach
    </div>
    @endif
</main>
@endsection
