<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="{{ $currentUnit->theme_color ?? '#166534' }}">
    <title>{{ $title ?? $currentUnit->name }} — Darul Ma'arif</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <style>
        :root { --brand: {{ $currentUnit->theme_color ?? '#166534' }}; --brand-rgb: 22,101,52; --ink:#10291d; --cream:#f7f5ed; --gold:#dcae62; }
        * { box-sizing:border-box; }
        html { scroll-behavior:smooth; }
        body { margin:0; font-family:'Manrope',sans-serif; color:var(--ink); background:var(--cream); }
        a { color:inherit; text-decoration:none; }
        img { max-width:100%; }
        .site-header { position:fixed; z-index:50; left:0; right:0; top:0; height:82px; display:flex; align-items:center; transition:.3s; }
        .site-header.scrolled { background:rgba(255,255,255,.94); backdrop-filter:blur(16px); box-shadow:0 8px 30px rgba(16,41,29,.08); }
        .nav-wrap { width:min(1180px,calc(100% - 40px)); margin:auto; display:flex; align-items:center; justify-content:space-between; }
        .brand { display:flex; align-items:center; gap:12px; }
        .brand-mark { width:48px; height:48px; border-radius:50%; background:linear-gradient(135deg,var(--brand),#2c8f62); border:2px solid rgba(255,255,255,.8); display:grid; place-items:center; color:#fff; font-family:'Playfair Display',serif; font-weight:800; box-shadow:0 8px 24px rgba(16,41,29,.18); }
        .brand-name { color:#fff; font-family:'Playfair Display',serif; font-size:19px; line-height:1.05; }
        .brand-name small { display:block; margin-top:4px; font-family:'Manrope',sans-serif; font-size:9px; letter-spacing:.18em; text-transform:uppercase; opacity:.75; }
        .scrolled .brand-name { color:var(--ink); }
        .nav-links { display:flex; align-items:center; gap:28px; }
        .nav-links a { color:#fff; font-size:13px; font-weight:700; }
        .scrolled .nav-links a { color:var(--ink); }
        .nav-links .nav-cta { padding:12px 18px; border-radius:999px; background:var(--gold); color:#173b29!important; }
        .menu-button { display:none; border:0; background:transparent; width:42px; height:42px; color:#fff; font-size:26px; }
        .scrolled .menu-button { color:var(--ink); }
        .hero { position:relative; min-height:680px; overflow:hidden; background:radial-gradient(circle at 78% 30%,rgba(220,174,98,.28),transparent 23%),linear-gradient(125deg,#10291d 0%,var(--brand) 58%,#183f2e 100%); color:#fff; }
        .hero::after { content:''; position:absolute; width:420px; height:420px; right:-180px; bottom:-230px; border:1px solid rgba(255,255,255,.12); border-radius:50%; box-shadow:0 0 0 55px rgba(255,255,255,.025),0 0 0 110px rgba(255,255,255,.018); }
        #three-canvas { position:absolute; inset:0 0 0 auto; width:48%!important; height:100%!important; z-index:1; }
        .hero-inner { position:relative; z-index:3; width:min(1180px,calc(100% - 40px)); min-height:680px; margin:auto; display:flex; align-items:center; }
        .hero-copy { max-width:650px; padding-top:50px; }
        .eyebrow { display:inline-flex; align-items:center; gap:10px; text-transform:uppercase; letter-spacing:.16em; font-size:11px; font-weight:800; color:#efd69f; }
        .eyebrow::before { content:''; width:38px; height:1px; background:var(--gold); }
        .hero h1 { margin:18px 0 18px; max-width:620px; font-family:'Playfair Display',serif; font-size:clamp(48px,7vw,78px); line-height:.98; letter-spacing:-.035em; }
        .hero h1 em { color:#efd69f; font-style:italic; }
        .hero-copy p { max-width:560px; color:rgba(255,255,255,.82); font-size:17px; line-height:1.75; }
        .hero-actions { display:flex; flex-wrap:wrap; gap:12px; margin-top:28px; }
        .button { display:inline-flex; min-height:52px; align-items:center; justify-content:center; gap:9px; border-radius:999px; padding:0 22px; font-size:13px; font-weight:800; transition:.25s; }
        .button-primary { background:var(--gold); color:#183b29!important; box-shadow:0 14px 34px rgba(0,0,0,.16); }
        .button-primary:hover { transform:translateY(-3px); background:#eccd91; }
        .button-ghost { border:1px solid rgba(255,255,255,.28); color:#fff!important; backdrop-filter:blur(8px); }
        main.portal-main { width:min(1180px,calc(100% - 40px)); margin:0 auto; padding:80px 0; }
        .interior main.portal-main { padding-top:140px; }
        .section-heading { display:flex; align-items:end; justify-content:space-between; gap:20px; margin-bottom:28px; }
        .section-heading h2 { margin:8px 0 0; font-family:'Playfair Display',serif; font-size:clamp(32px,5vw,48px); line-height:1.05; }
        .grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:22px; }
        .card { background:#fff; border:1px solid rgba(16,41,29,.07); border-radius:22px; padding:24px; box-shadow:0 18px 50px rgba(16,41,29,.07); }
        .card h3 { font-family:'Playfair Display',serif; }
        .card-link { display:inline-flex; margin-top:12px; color:var(--brand); font-size:13px; font-weight:800; }
        .alert { border-radius:16px; padding:14px 18px; margin-bottom:20px; background:#eaf7ef; color:#17603b; }
        .error { border-radius:16px; padding:14px 18px; margin-bottom:20px; background:#fff1f1; color:#991b1b; }
        footer { background:#10291d; color:#fff; padding:48px 0; }
        .footer-inner { width:min(1180px,calc(100% - 40px)); margin:auto; display:flex; justify-content:space-between; gap:20px; }
        .footer-inner p { margin:6px 0 0; color:rgba(255,255,255,.62); font-size:13px; }
        @media (max-width:900px) {
            .site-header { height:70px; }
            .nav-wrap { width:calc(100% - 28px); }
            .brand-mark { width:42px; height:42px; }
            .menu-button { display:block; }
            .nav-links { position:absolute; left:14px; right:14px; top:64px; display:none; flex-direction:column; align-items:stretch; gap:0; border-radius:18px; background:#fff; padding:8px; box-shadow:0 18px 50px rgba(16,41,29,.16); }
            .nav-links.open { display:flex; }
            .nav-links a, .scrolled .nav-links a { color:var(--ink); padding:13px 14px; }
            .nav-links .nav-cta { text-align:center; margin-top:4px; }
            .brand-name { color:#fff; font-size:16px; }
            .hero, .hero-inner { min-height:720px; }
            #three-canvas { width:100%!important; height:50%!important; top:auto!important; bottom:0!important; opacity:.75; }
            .hero-inner { align-items:flex-start; }
            .hero-copy { max-width:100%; padding-top:130px; }
            .hero h1 { font-size:clamp(42px,13vw,58px); }
            .hero-copy p { max-width:520px; font-size:15px; }
            main.portal-main { width:calc(100% - 28px); padding:56px 0; }
            .grid { grid-template-columns:1fr; }
            .section-heading { align-items:start; flex-direction:column; }
            .footer-inner { width:calc(100% - 28px); flex-direction:column; }
        }
        @media (prefers-reduced-motion:reduce) { html { scroll-behavior:auto; } * { transition:none!important; } }
    </style>
</head>
<body>
<header class="site-header" id="site-header">
    <div class="nav-wrap">
        <a class="brand" href="/" aria-label="Beranda {{ $currentUnit->name }}">
            <span class="brand-mark">DM</span>
            <span class="brand-name">{{ $currentUnit->short_name ?: $currentUnit->name }}<small>Darul Ma'arif</small></span>
        </a>
        <button class="menu-button" id="menu-button" type="button" aria-label="Buka menu" aria-expanded="false">☰</button>
        <nav class="nav-links" id="nav-links">
            <a href="/">Beranda</a>
            @if($currentUnit->scope === 'foundation')
                <a href="/unit">Jenjang</a>
            @endif
            <a href="/berita">Berita</a>
            <a href="/galeri">Galeri</a>
            <a href="/kontak">Kontak</a>
            <a class="nav-cta" href="/ppdb">Daftar PPDB</a>
        </nav>
    </div>
</header>
@yield('content')
<footer>
    <div class="footer-inner">
        <div><strong>{{ $currentUnit->name }}</strong><p>{{ $currentUnit->domain }}</p></div>
        <p>{{ $currentUnit->address ?? 'Desa Sleman Lor, Kecamatan Sliyeg, Kabupaten Indramayu' }}</p>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.min.js"></script>
<script>
const header=document.getElementById('site-header');
const menu=document.getElementById('menu-button');
const links=document.getElementById('nav-links');
const hasHero = Boolean(document.querySelector('.hero'));
document.body.classList.toggle('interior', !hasHero);
header.classList.toggle('scrolled', !hasHero);
addEventListener('scroll',()=>header.classList.toggle('scrolled',!hasHero || scrollY>20));
menu?.addEventListener('click',()=>{const open=links.classList.toggle('open');menu.setAttribute('aria-expanded',open?'true':'false');});
if(window.THREE&&hasHero&&!matchMedia('(prefers-reduced-motion: reduce)').matches){
    const canvas=document.createElement('canvas'); canvas.id='three-canvas';
    const hero=document.querySelector('.hero'); hero?.appendChild(canvas);
    const renderer=new THREE.WebGLRenderer({canvas,alpha:true,antialias:true}); renderer.setPixelRatio(Math.min(devicePixelRatio,2));
    const scene=new THREE.Scene();
    const camera=new THREE.PerspectiveCamera(38,1,.1,100); camera.position.set(0,0,7);
    const group=new THREE.Group(); scene.add(group);
    const knot=new THREE.Mesh(new THREE.TorusKnotGeometry(1.55,.38,180,24),new THREE.MeshPhysicalMaterial({color:0xdcae62,metalness:.7,roughness:.22,clearcoat:1})); group.add(knot);
    const core=new THREE.Mesh(new THREE.IcosahedronGeometry(.75,2),new THREE.MeshPhysicalMaterial({color:0xf8f1dc,metalness:.15,roughness:.35,transmission:.15})); group.add(core);
    const starsGeo=new THREE.BufferGeometry(); const positions=[];
    for(let i=0;i<450;i++){positions.push((Math.random()-0.5)*12,(Math.random()-0.5)*8,(Math.random()-0.5)*5)}
    starsGeo.setAttribute('position',new THREE.Float32BufferAttribute(positions,3));
    scene.add(new THREE.Points(starsGeo,new THREE.PointsMaterial({color:0xffffff,size:.018,transparent:true,opacity:.7})));
    scene.add(new THREE.AmbientLight(0xffffff,.8));
    const light=new THREE.DirectionalLight(0xffe7ad,3); light.position.set(4,5,6); scene.add(light);
    function resize(){const r=canvas.getBoundingClientRect();renderer.setSize(r.width,r.height,false);camera.aspect=r.width/r.height;camera.updateProjectionMatrix()} addEventListener('resize',resize); resize();
    let pointerX=0,pointerY=0; addEventListener('pointermove',e=>{pointerX=(e.clientX/innerWidth-.5)*.35;pointerY=(e.clientY/innerHeight-.5)*.25});
    function animate(){group.rotation.y+=.003;group.rotation.x+=(pointerY-group.rotation.x)*.025;group.rotation.z+=(pointerX-group.rotation.z)*.025;knot.rotation.z-=.0015;renderer.render(scene,camera);requestAnimationFrame(animate)} animate();
}
</script>
</body>
</html>
