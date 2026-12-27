<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? $currentUnit->name }}</title>
    <style>
        :root { --brand: {{ $currentUnit->theme_color ?? '#0f766e' }}; }
        body { font-family: system-ui, -apple-system, sans-serif; margin: 0; color: #0f172a; background: #f8fafc; }
        header { background: var(--brand); color: #fff; padding: 1rem 1.5rem; display: flex; flex-wrap: wrap; gap: 1rem; justify-content: space-between; align-items: center; }
        nav a { color: #fff; text-decoration: none; margin-right: 1rem; font-weight: 500; }
        main { max-width: 1080px; margin: 2rem auto; padding: 0 1.25rem; }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 1.25rem; margin-bottom: 1rem; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1rem; }
        .btn { display: inline-block; background: var(--brand); color: #fff; padding: 0.6rem 1rem; border-radius: 8px; text-decoration: none; border: 0; cursor: pointer; }
        .alert { background: #ecfdf5; border: 1px solid #10b981; color: #065f46; padding: 0.9rem 1rem; border-radius: 8px; margin-bottom: 1rem; }
        .error { background: #fef2f2; border: 1px solid #ef4444; color: #991b1b; padding: 0.9rem 1rem; border-radius: 8px; margin-bottom: 1rem; }
        input, select, textarea { width: 100%; padding: 0.6rem; border: 1px solid #cbd5e1; border-radius: 8px; margin-top: 0.35rem; margin-bottom: 0.9rem; box-sizing: border-box; }
        footer { text-align: center; color: #64748b; padding: 2rem 1rem; font-size: 0.9rem; }
    </style>
</head>
<body>
<header>
    <div>
        <strong>{{ $currentUnit->name }}</strong>
        <div style="font-size:0.85rem;opacity:0.9;">{{ $currentUnit->domain }}</div>
    </div>
    <nav>
        <a href="/">Beranda</a>
        <a href="/berita">Berita</a>
        <a href="/galeri">Galeri</a>
        <a href="/ppdb">PPDB</a>
        <a href="/kontak">Kontak</a>
        <a href="{{ config('services.smart.portal_url', 'https://smart.darulmaarif.biz.id') }}" target="_blank" rel="noopener">Portal SMART</a>
    </nav>
</header>
<main>
    @if (session('status'))
        <div class="alert">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $err)
                <div>{{ $err }}</div>
            @endforeach
        </div>
    @endif
    @yield('content')
</main>
<footer>
    {{ $currentUnit->address ?? "Blok Ardisela RT. 03 RW. 02, Desa Sleman Lor, Kec. Sliyeg, Kab. Indramayu" }}
</footer>
</body>
</html>
