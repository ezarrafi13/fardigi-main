@extends('layouts.app')

@section('title', 'Katalog Komponen Elektronika & IoT — RoboCore')

@section('extra-css')
<style>
    /* ── Ticker ── */
    .ticker-wrap { overflow: hidden; background: #0d1e3a; }
    .ticker-inner { display: inline-flex; white-space: nowrap; animation: ticker 34s linear infinite; }
    .ticker-inner span { padding: 0 48px; }
    @keyframes ticker { 0%{transform:translateX(0)} 100%{transform:translateX(-50%)} }

    /* ── Navbar ── */
    .navbar {
        background: rgba(255,255,255,0.97);
        backdrop-filter: blur(20px);
        border-bottom: 1px solid var(--border);
        position: sticky; top: 0; z-index: 40;
    }

    /* Hero */
    .hero { background: var(--primary); position: relative; overflow: hidden; min-height: 460px; }
    .hero-blob-tl { position: absolute; width: 360px; height: 360px; border-radius: 50%; background: #1a65e8; top: -100px; left: -80px; pointer-events: none; }
    .hero-blob-br { position: absolute; width: 500px; height: 500px; border-radius: 50%; background: #1c6af5; bottom: -180px; right: -100px; pointer-events: none; }
    .hero-blob-mid { position: absolute; width: 240px; height: 240px; border-radius: 50%; background: #2d84ff; top: 60px; right: 38%; pointer-events: none; }
    .hero-ring1 { position: absolute; width: 300px; height: 300px; border-radius: 50%; border: 60px solid rgba(255,255,255,0.06); top: -80px; right: 30%; pointer-events: none; }
    .hero-ring2 { position: absolute; width: 200px; height: 200px; border-radius: 50%; border: 40px solid rgba(255,255,255,0.05); bottom: -60px; left: 30%; pointer-events: none; }
    .hero-photo { position: absolute; right: 0; top: 0; bottom: 0; width: 50%; display: flex; align-items: center; justify-content: center; overflow: hidden; }
    .hero-photo img { width: 100%; height: 100%; object-fit: contain; object-position: center center; display: block; }
    .hero-floats { position: absolute; inset: 0; z-index: 5; pointer-events: none; }
    .float-pill { position: absolute; display: flex; align-items: center; gap: 8px; background: rgba(255,255,255,0.18); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.28); border-radius: 100px; padding: 8px 16px; white-space: nowrap; }
    .float-pill .fp-icon { width: 28px; height: 28px; border-radius: 50%; background: rgba(255,255,255,0.22); display: flex; align-items: center; justify-content: center; font-size: 14px; flex-shrink: 0; }
    .float-pill .fp-text { font-size: 11px; font-weight: 700; color: #fff; font-family: 'DM Sans', sans-serif; line-height: 1.3; }
    .float-pill .fp-sub { font-size: 9px; font-weight: 500; color: rgba(255,255,255,0.65); font-family: 'DM Sans', sans-serif; }
    .float-card { position: absolute; background: rgba(255,255,255,0.18); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.28); border-radius: 16px; padding: 12px 16px; text-align: center; }
    .float-card .fc-val { font-family: 'Garet', 'DM Sans', sans-serif; font-weight: 800; font-size: 20px; color: #fff; line-height: 1; }
    .float-card .fc-lbl { font-size: 9px; font-weight: 600; color: rgba(255,255,255,0.65); margin-top: 3px; font-family: 'DM Sans', sans-serif; text-transform: uppercase; letter-spacing: .06em; }
    @keyframes floatY { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-8px)} }
    @keyframes floatY2 { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-6px)} }
    @keyframes floatY3 { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-10px)} }
    .fa1 { animation: floatY  3.4s ease-in-out infinite; }
    .fa2 { animation: floatY2 2.8s ease-in-out infinite 0.6s; }
    .fa3 { animation: floatY3 3.8s ease-in-out infinite 1.2s; }
    .fa4 { animation: floatY  4.2s ease-in-out infinite 0.3s; }
    .hero-tag { display: inline-flex; align-items: center; gap: 8px; background: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.22); border-radius: 100px; padding: 6px 16px; font-size: 10px; font-weight: 600; letter-spacing: .07em; text-transform: uppercase; color: rgba(255,255,255,0.85); margin-bottom: 22px; font-family: 'DM Sans', sans-serif; }
    .hero-tag-dot { width: 7px; height: 7px; border-radius: 50%; background: #fbbf24; animation: pulse 1.8s ease infinite; }
    .btn-hero-main { display: inline-flex; align-items: center; gap: 8px; background: #fff; color: var(--primary); font-weight: 700; font-size: 13px; padding: 12px 24px; border-radius: 12px; text-decoration: none; transition: background .18s, transform .15s; font-family: 'DM Sans', sans-serif; box-shadow: 0 4px 20px rgba(0,0,0,0.12); }
    .btn-hero-main:hover { background: #e8f0fe; transform: translateY(-2px); }
    .btn-hero-ghost { display: inline-flex; align-items: center; gap: 8px; background: rgba(255,255,255,0.12); border: 1.5px solid rgba(255,255,255,0.3); color: rgba(255,255,255,0.9); font-weight: 600; font-size: 13px; padding: 11px 20px; border-radius: 12px; text-decoration: none; transition: background .18s; font-family: 'DM Sans', sans-serif; }
    .btn-hero-ghost:hover { background: rgba(255,255,255,0.2); }
    @media (min-width: 900px) { #hero-floats-desktop { display: block !important; } .hero-content-wrap{max-width:50% !important;} }

    /* Chips */
    .chip-scroll { display: flex; overflow-x: auto; gap: 8px; scrollbar-width: none; -ms-overflow-style: none; }
    .chip-scroll::-webkit-scrollbar { display: none; }
    .chip { flex-shrink: 0; padding: 7px 16px; border-radius: 100px; font-size: 12px; font-weight: 600; border: 1.5px solid var(--border); cursor: pointer; transition: all .18s; font-family: 'DM Sans', sans-serif; text-decoration: none; white-space: nowrap; }
    .chip-active { background: var(--primary); color: #fff; border-color: var(--primary); box-shadow: 0 3px 12px rgba(32,114,251,.25); }
    .chip-idle   { background: var(--white); color: var(--muted); }
    .chip-idle:hover { border-color: var(--primary); color: var(--primary); background: #eff6ff; }

    /* Search bar */
    .search-wrap { position: relative; }
    .search-inp { width: 100%; background: var(--white); border: 1.5px solid var(--border); border-radius: 14px; padding: 13px 48px; font-size: 14px; font-family: 'DM Sans', sans-serif; color: var(--text); transition: border-color .2s, box-shadow .2s; outline: none; }
    .search-inp:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(32,114,251,.12); }
    .search-inp::placeholder { color: #94a3b8; }
    .search-icon { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #94a3b8; pointer-events: none; }
    .search-clear { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; text-decoration: none; display: flex; align-items: center; justify-content: center; }
    .search-clear:hover { color: #ef4444; }

    /* Product cards */
    .p-card { background: var(--white); border: 1.5px solid var(--border); border-radius: 20px; overflow: hidden; transition: transform .22s ease, box-shadow .22s ease, border-color .22s; display: flex; flex-direction: column; }
    .p-card:hover { transform: translateY(-5px); border-color: #93c5fd; box-shadow: 0 16px 44px rgba(32,114,251,.1); }
    .p-card-img { position: relative; height: 200px; background: #f0f4f8; overflow: hidden; }
    .p-card-img img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s ease; }
    .p-card:hover .p-card-img img { transform: scale(1.05); }
    .p-card-img-placeholder { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; }
    .badge-sku { position: absolute; top: 12px; left: 12px; background: rgba(11,31,58,.78); backdrop-filter: blur(6px); color: #67e8f9; font-size: 9px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; padding: 3px 8px; border-radius: 6px; font-family: 'DM Mono', 'DM Sans', monospace; }
    .badge-stk { position: absolute; top: 12px; right: 12px; font-size: 9px; font-weight: 700; padding: 3px 8px; border-radius: 6px; }
    .stk-ok  { color:#059669; background:#d1fae5; border:1px solid #6ee7b7; }
    .stk-low { color:#b45309; background:#fef3c7; border:1px solid #fcd34d; }
    .stk-nil { color:#be123c; background:#ffe4e6; border:1px solid #fca5a5; }
    .p-card-body { padding: 18px; flex: 1; display: flex; flex-direction: column; gap: 14px; text-align: left; }
    .p-card-cat { font-size: 9px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: var(--primary); }
    .p-card-name { font-family: 'Garet', 'DM Sans', sans-serif; font-weight: 700; font-size: 14px; line-height: 1.35; color: var(--text); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .p-card-desc { font-size: 11px; color: var(--muted); line-height: 1.6; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .p-card-footer { border-top: 1.5px solid var(--border); padding-top: 14px; margin-top: auto; }
    .p-card-price-lbl { font-size: 9px; text-transform: uppercase; letter-spacing: .08em; color: var(--muted); }
    .p-card-price { font-family: 'Garet', 'DM Sans', sans-serif; font-weight: 800; font-size: 20px; color: var(--navy); line-height: 1; margin-top: 3px; }

    /* Buttons */
    .btn-primary { background: var(--primary); color: #fff; font-weight: 700; font-size: 12px; border: none; border-radius: 12px; cursor: pointer; padding: 10px 14px; display: flex; align-items: center; justify-content: center; gap: 6px; transition: filter .2s, box-shadow .2s; box-shadow: 0 4px 16px rgba(32,114,251,.25); font-family: 'DM Sans', sans-serif; text-decoration: none; }
    .btn-primary:hover { filter: brightness(1.1); box-shadow: 0 6px 24px rgba(32,114,251,.38); }
    .btn-ghost { background: var(--surface); border: 1.5px solid var(--border); color: var(--muted); font-weight: 600; font-size: 12px; border-radius: 12px; cursor: pointer; padding: 10px 14px; display: flex; align-items: center; justify-content: center; gap: 6px; transition: all .18s; font-family: 'DM Sans', sans-serif; }
    .btn-ghost:hover { border-color: var(--primary); color: var(--primary); background: #eff6ff; }

    /* Drawer */
    #cart-drawer { box-shadow: -8px 0 48px rgba(0,0,0,.12); }
    .drawer-inp { width: 100%; background: var(--surface); border: 1.5px solid var(--border); border-radius: 12px; padding: 10px 14px; font-size: 12px; font-family: 'DM Sans', sans-serif; color: var(--text); outline: none; transition: border-color .2s; }
    .drawer-inp:focus { border-color: var(--primary); }

    /* Modal */
    .modal-box { animation: fadeUp .3s ease both; }
    .pinrow { background: var(--surface); border: 1px solid var(--border); border-radius: 10px; }

    @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.45} }
    @keyframes cardIn { 0%{opacity:0;transform:translateY(18px)} 100%{opacity:1;transform:translateY(0)} }
</style>
@endsection

@section('content')
<!-- Ticker -->
<div class="ticker-wrap py-2">
    @php
        $ticks = ["⚡ Kode AYOBELAJAR! berlaku untuk semua komponen", "🔧 Stok baru: ESP32 · Arduino Mega · Raspberry Pi 5", "📦 Bayar tunai saat ambil di counter RoboCore", "🎓 Komponen robotika, IoT & elektronika terlengkap", "🔩 200+ jenis komponen siap pakai"];
        $str = implode("  ·  ", array_merge($ticks, $ticks));
    @endphp
    <div class="ticker-inner" style="font-size:11px; font-weight:500; color:rgba(255,255,255,.55); font-family:'DM Sans',sans-serif; letter-spacing:.03em;">
        <span>{{ $str }}</span>
        <span>{{ $str }}</span>
    </div>
</div>

<!-- Navbar -->
<header class="navbar">
    <div style="max-width:1280px; margin:0 auto; padding:0 20px; height:62px; display:flex; align-items:center; gap:16px;">
        <a href="{{ route('catalog.index') }}" style="flex-shrink:0; margin-right:4px;" class="flex items-center gap-2">
            <img src="{{ asset('assets/logo.png') }}" alt="RoboCore Logo" class="h-8 object-contain">
        </a>
        <div style="flex:1;"></div>
        <nav style="display:flex; align-items:center; gap:8px;">
            <a href="{{ route('akun.index') }}" style="display:inline-flex; align-items:center; gap:6px; height:38px; padding:0 14px; border-radius:12px; border:1.5px solid var(--border); font-size:12px; font-weight:600; color:#475569; text-decoration:none; transition:all .18s; background:#fff; font-family:'DM Sans',sans-serif;" onmouseover="this.style.borderColor='var(--primary)';this.style.color='var(--primary)'" onmouseout="this.style.borderColor='var(--border)';this.style.color='#475569'">
                <svg style="width:14px;height:14px;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                @auth {{ Auth::user()->username }} @else Akun @endauth
            </a>

            @auth
                <button onclick="toggleCart()" style="display:inline-flex; align-items:center; gap:6px; height:38px; padding:0 14px; border-radius:12px; background:var(--primary); color:#fff; font-size:12px; font-weight:700; border:none; cursor:pointer; position:relative; font-family:'DM Sans',sans-serif; box-shadow:0 2px 12px rgba(32,114,251,.3);">
                    <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span>Keranjang</span>
                    @if($cartCount > 0)
                        <span style="background:var(--accent);color:#fff;font-size:9px;font-weight:800;padding:2px 6px;border-radius:6px;font-family:'DM Sans',sans-serif;">{{ $cartCount }}</span>
                    @endif
                </button>
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('admin.index') }}" style="display:inline-flex; align-items:center; gap:6px; height:38px; padding:0 14px; border-radius:12px; background:#1e293b; color:#fff; font-size:12px; font-weight:700; text-decoration:none; font-family:'DM Sans',sans-serif;">
                        ⚙️ Admin
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}" style="display:inline-flex; align-items:center; gap:6px; height:38px; padding:0 14px; border-radius:12px; background:var(--primary); color:#fff; font-size:12px; font-weight:700; text-decoration:none; font-family:'DM Sans',sans-serif;">
                    <svg style="width:14px;height:14px;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14"/></svg> Login
                </a>
            @endauth
        </nav>
    </div>
</header>

<!-- Hero -->
<section class="hero">
    <div class="hero-blob-tl"></div><div class="hero-blob-br"></div><div class="hero-blob-mid"></div>
    <div class="hero-ring1"></div><div class="hero-ring2"></div>
    <div class="hero-photo" id="hero-photo-panel">
        <img src="{{ asset('assets/fany.png') }}" alt="RoboCore engineer">
    </div>
    <div class="hero-floats" id="hero-floats-desktop" style="display:none;">
        <div class="float-pill fa1" style="top:14%; right:36%;">
            <div class="fp-icon">📡</div><div><div class="fp-text">ESP32 DevKit</div><div class="fp-sub">Mulai Rp 45.000</div></div>
        </div>
        <div class="float-pill fa2" style="top:38%; right:6%;">
            <div class="fp-icon">🔩</div><div><div class="fp-text">Arduino Mega</div><div class="fp-sub">Stok Tersedia</div></div>
        </div>
        <div class="float-card fa4" style="top:12%; right:8%;">
            <div class="fc-val">{{ count($products) }}+</div><div class="fc-lbl">Produk</div>
        </div>
    </div>
    <div style="position:relative; z-index:10; max-width:1280px; margin:0 auto; padding:56px 36px 72px; display:flex; flex-direction:column; justify-content:center; min-height:460px;">
        <div class="hero-content-wrap" style="max-width:100%; width:100%;">
            <div class="hero-tag">
                <span class="hero-tag-dot"></span> Pameran Elektronika 2025 &nbsp;·&nbsp; Surabaya &nbsp;·&nbsp; Kode: <strong style="color:#fbbf24; margin-left:4px;">AYOBELAJAR!</strong>
            </div>
            <h1 style="font-family:'Garet','DM Sans',sans-serif; font-weight:800; font-size:clamp(30px,4.5vw,56px); line-height:1.06; color:#fff; margin:0 0 18px; letter-spacing:-.02em;">
                Komponen IoT &amp;<br><span style="color:#fbbf24;">Robotika</span><br>Terlengkap
            </h1>
            <p style="font-size:clamp(13px,1.35vw,15px); color:rgba(255,255,255,.65); line-height:1.8; margin:0 0 32px; font-family:'DM Sans',sans-serif; max-width:420px;">
                ESP32, Arduino, Raspberry Pi, sensor, dan ratusan komponen premium. Pesan online, ambil di counter — bayar tunai saat pengambilan.
            </p>
            <div style="display:flex; flex-wrap:wrap; gap:12px; align-items:center;">
                <a href="#katalog" class="btn-hero-main">
                    <svg style="width:14px;height:14px;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h7"/></svg> Lihat Katalog
                </a>
                <a href="{{ route('akun.index') }}" class="btn-hero-ghost">
                    <svg style="width:14px;height:14px;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg> @auth Akun Saya @else Login / Daftar @endauth
                </a>
            </div>
        </div>
    </div>
    <div style="position:absolute; bottom:0; left:0; right:0; line-height:0;">
        <svg viewBox="0 0 1440 40" preserveAspectRatio="none" style="display:block;width:100%;height:40px;" fill="none"><path d="M0,40 C480,0 960,0 1440,40 L1440,40 L0,40 Z" fill="#f4f7fb"/></svg>
    </div>
</section>

<!-- Main Catalog -->
<div id="katalog" style="max-width:1280px; margin:0 auto; padding:32px 20px 16px;">
    <section>
        <div style="margin-bottom:24px; display:flex; flex-direction:column; gap:14px;">
            <form method="GET" action="{{ route('catalog.index') }}">
                @if($categoryFilter) <input type="hidden" name="cat" value="{{ $categoryFilter }}"> @endif
                <div class="search-wrap">
                    <span class="search-icon"><svg style="width:17px;height:17px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg></span>
                    <input type="text" name="q" value="{{ $searchQuery }}" placeholder="Cari mikrokontroler, sensor, modul IoT…" class="search-inp">
                    @if($searchQuery)
                        <a href="{{ route('catalog.index', $categoryFilter ? ['cat'=>$categoryFilter] : []) }}" class="search-clear"><svg style="width:14px;height:14px;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></a>
                    @endif
                </div>
            </form>

            <div class="chip-scroll" style="align-items:center; padding-bottom:2px;">
                <a href="{{ route('catalog.index', $searchQuery ? ['q'=>$searchQuery] : []) }}" class="chip {{ empty($categoryFilter) ? 'chip-active' : 'chip-idle' }}">Semua</a>
                @foreach($categories as $cat)
                    <a href="{{ route('catalog.index', array_filter(['cat'=>$cat->slug, 'q'=>$searchQuery])) }}" class="chip {{ $categoryFilter === $cat->slug ? 'chip-active' : 'chip-idle' }}">{{ $cat->name }}</a>
                @endforeach
                @if($searchQuery || $categoryFilter)
                    <a href="{{ route('catalog.index') }}" class="chip" style="background:#fff1f2; border-color:#fca5a5; color:#ef4444; margin-left:4px; display:inline-flex; align-items:center; gap:5px;"><svg style="width:10px;height:10px;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg> Reset</a>
                @endif
            </div>
        </div>

        <div style="display:flex; align-items:flex-end; justify-content:space-between; margin-bottom:20px; gap:12px; flex-wrap:wrap;">
            <div>
                <h2 style="font-family:'Garet','DM Sans',sans-serif; font-weight:800; font-size:22px; color:var(--navy); margin:0 0 4px;">
                    @if($categoryFilter)
                        {{ $categories->firstWhere('slug', $categoryFilter)->name ?? 'Katalog' }}
                    @else Semua Komponen @endif
                </h2>
                <p style="font-size:12px; color:var(--muted); margin:0; font-family:'DM Sans',sans-serif;">
                    <strong style="color:var(--primary); font-family:'DM Sans',sans-serif;">{{ count($products) }}</strong> item tersedia
                    @if($searchQuery) &nbsp;·&nbsp; pencarian: <em style="font-style:normal;font-weight:700;color:var(--primary);">"{{ $searchQuery }}"</em> @endif
                </p>
            </div>
        </div>

        @if($products->isEmpty())
            <div style="background:#fff; border:1.5px solid var(--border); border-radius:20px; padding:64px 32px; text-align:center;">
                <div style="font-size:48px; margin-bottom:16px;">🔍</div>
                <h3 style="font-family:'Garet','DM Sans',sans-serif; font-weight:700; font-size:18px; color:var(--text); margin:0 0 8px;">Tidak Ada Hasil</h3>
                <p style="font-size:12px; color:var(--muted); max-width:280px; margin:0 auto 20px; line-height:1.6; font-family:'DM Sans',sans-serif;">Komponen "<strong style="color:var(--text);">{{ $searchQuery }}</strong>" tidak ditemukan.</p>
                <a href="{{ route('catalog.index') }}" class="btn-primary" style="display:inline-flex; width:auto; padding:10px 20px;">Tampilkan Semua</a>
            </div>
        @else
            <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(240px,1fr)); gap:18px;">
                @foreach($products as $i => $prod)
                    @php
                        $s=$prod->stock; $sk=$s>5?'stk-ok':($s>0?'stk-low':'stk-nil'); $sl=$s>0?"Stok $s":'Habis';
                    @endphp
                    <div class="p-card" style="animation:cardIn .4s ease {{ $i*.04 }}s both;">
                        <div class="p-card-img">
                            @if($prod->image_url)
                                <img src="{{ $prod->image_url }}" alt="{{ $prod->name }}" referrerpolicy="no-referrer">
                            @else
                                <div class="p-card-img-placeholder"><span style="font-family:'Garet','DM Sans',sans-serif; font-weight:800; font-size:44px; color:#c7d8ed; letter-spacing:-.02em;">{{ substr($prod->sku,0,3) }}</span></div>
                            @endif
                            <span class="badge-sku">{{ $prod->sku }}</span>
                            <span class="badge-stk {{ $sk }}">{{ $sl }}</span>
                        </div>
                        <div class="p-card-body">
                            <div>
                                <span class="p-card-cat">{{ $prod->category->name }}</span>
                                <h3 class="p-card-name" style="margin:6px 0 4px;">{{ $prod->name }}</h3>
                                <p class="p-card-desc">{{ $prod->description }}</p>
                            </div>
                            <div class="p-card-footer">
                                <span class="p-card-price-lbl">Harga satuan</span>
                                <div class="p-card-price">Rp {{ number_format($prod->price,0,',','.') }}</div>
                                <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-top:14px;">
                                    <button onclick='openModal(@json($prod))' class="btn-ghost">
                                        <svg style="width:13px;height:13px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg> Pinout
                                    </button>
                                    @auth
                                        <form method="POST" action="{{ route('cart.add') }}" style="display:contents;">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $prod->id }}">
                                            <button type="submit" class="btn-primary" {{ $s<=0?'disabled style=opacity:.4;cursor:not-allowed':'' }}>
                                                @if($s>0) <svg style="width:13px;height:13px;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg> Tambah @else Habis @endif
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('login') }}" class="btn-primary" style="text-decoration:none;"><svg style="width:13px;height:13px;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg> Tambah</a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</div>

<!-- Modal Pinout -->
<div id="pinout-modal" style="display:none; position:fixed; inset:0; z-index:999; align-items:center; justify-content:center; padding:16px;">
    <div style="position:absolute; inset:0; background:rgba(11,31,58,.6); backdrop-filter:blur(4px);" onclick="closeModal()"></div>
    <div class="modal-box" style="position:relative; width:100%; max-width:480px; background:#fff; border-radius:24px; overflow:hidden; box-shadow:0 24px 64px rgba(0,0,0,.2);">
        <div style="background:var(--surface); padding:20px 24px; border-bottom:1.5px solid var(--border); display:flex; justify-content:space-between; align-items:center;">
            <div>
                <span id="m-sku" style="font-family:'DM Mono','DM Sans',monospace; font-size:10px; font-weight:700; color:var(--primary); letter-spacing:.05em;"></span>
                <h3 id="m-name" style="font-family:'Garet','DM Sans',sans-serif; font-size:16px; font-weight:800; color:var(--navy); margin:2px 0 0;"></h3>
            </div>
            <button onclick="closeModal()" style="background:none; border:none; width:32px; height:32px; border-radius:50%; background:#e2e8f0; display:flex; align-items:center; justify-content:center; cursor:pointer; color:#64748b;">
                <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div style="padding:24px; max-height:65vh; overflow-y:auto;">
            <div style="background:#fffbeb; border:1px solid #fde68a; padding:12px 16px; border-radius:12px; margin-bottom:20px; display:flex; gap:12px;">
                <div style="font-size:20px;">💡</div>
                <div><h4 style="font-size:11px; font-weight:700; color:#b45309; margin:0 0 4px; text-transform:uppercase; letter-spacing:.05em;">Datasheet Tips</h4><p id="m-tips" style="font-size:12px; color:#92400e; margin:0; line-height:1.5;"></p></div>
            </div>
            <h4 style="font-size:11px; font-weight:700; color:var(--muted); text-transform:uppercase; letter-spacing:.05em; margin:0 0 12px; display:flex; align-items:center; gap:8px;">
                <svg style="width:14px;height:14px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg> Konfigurasi Pinout
            </h4>
            <div id="m-pin-wrap" style="display:flex; flex-direction:column; gap:8px;"></div>
        </div>
    </div>
</div>

<!-- Drawer Keranjang -->
@auth
@php
    $cart = session('cart_user_'.Auth::id(), []);
@endphp
<div id="cart-drawer" style="position:fixed; top:0; right:0; bottom:0; width:380px; max-width:100%; background:#fff; z-index:9999; transform:translateX(100%); transition:transform .3s cubic-bezier(0.4, 0, 0.2, 1); display:flex; flex-direction:column;">
    <div style="padding:20px 24px; border-bottom:1.5px solid var(--border); display:flex; align-items:center; justify-content:space-between; background:var(--surface);">
        <h3 style="font-family:'Garet','DM Sans',sans-serif; font-size:18px; font-weight:800; color:var(--navy); margin:0; display:flex; align-items:center; gap:10px;">
            <svg style="width:20px;height:20px;color:var(--primary);" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg> Keranjang
        </h3>
        <button onclick="toggleCart()" style="background:none; border:none; width:32px; height:32px; border-radius:50%; background:#e2e8f0; display:flex; align-items:center; justify-content:center; cursor:pointer; color:#64748b;">
            <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <div style="flex:1; overflow-y:auto; padding:20px 24px;">
        @if(empty($cart))
            <div style="text-align:center; padding:60px 0;">
                <div style="font-size:48px; margin-bottom:16px;">🛒</div>
                <h4 style="font-family:'Garet','DM Sans',sans-serif; font-size:16px; font-weight:700; color:var(--text); margin:0 0 8px;">Keranjang Kosong</h4>
                <p style="font-size:12px; color:var(--muted); margin:0;">Silakan pilih komponen terlebih dahulu.</p>
                <button onclick="toggleCart()" class="btn-ghost" style="margin:20px auto 0; padding:10px 24px;">Mulai Belanja</button>
            </div>
        @else
            <div style="display:flex; flex-direction:column; gap:16px;">
                @php $gtotal = 0; @endphp
                @foreach($cart as $pid => $qty)
                    @php
                        $p = \App\Models\Product::find($pid);
                        if(!$p) continue;
                        $sub = $p->price * $qty; $gtotal += $sub;
                    @endphp
                    <div style="display:flex; gap:14px; padding-bottom:16px; border-bottom:1px solid var(--border);">
                        <div style="width:64px; height:64px; background:#f0f4f8; border-radius:12px; overflow:hidden; flex-shrink:0;">
                            @if($p->image_url) <img src="{{ $p->image_url }}" alt="" style="width:100%; height:100%; object-fit:cover;"> @else <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; font-size:20px; color:#cbd5e1; font-weight:800; font-family:'Garet',sans-serif;">{{ substr($p->sku,0,1) }}</div> @endif
                        </div>
                        <div style="flex:1;">
                            <div style="font-size:9px; font-weight:700; color:var(--primary); font-family:'DM Mono',monospace; margin-bottom:2px;">{{ $p->sku }}</div>
                            <h4 style="font-size:13px; font-weight:700; color:var(--text); margin:0 0 6px; line-height:1.3; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">{{ $p->name }}</h4>
                            <div style="font-family:'Garet','DM Sans',sans-serif; font-size:14px; font-weight:800; color:var(--navy);">Rp {{ number_format($p->price,0,',','.') }}</div>
                            <div style="display:flex; align-items:center; justify-content:space-between; margin-top:10px;">
                                <form method="POST" action="{{ route('cart.update') }}" style="display:flex; align-items:center; gap:6px; background:var(--surface); padding:4px; border-radius:8px;">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $p->id }}">
                                    <button type="submit" name="qty" value="{{ $qty - 1 }}" style="width:24px; height:24px; border:none; background:#fff; border-radius:6px; font-weight:700; cursor:pointer; box-shadow:0 2px 4px rgba(0,0,0,.05);">-</button>
                                    <span style="font-size:12px; font-weight:700; width:20px; text-align:center; font-family:'DM Mono',monospace;">{{ $qty }}</span>
                                    <button type="submit" name="qty" value="{{ $qty + 1 }}" style="width:24px; height:24px; border:none; background:#fff; border-radius:6px; font-weight:700; cursor:pointer; box-shadow:0 2px 4px rgba(0,0,0,.05);">+</button>
                                </form>
                                <form method="POST" action="{{ route('cart.remove') }}">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $p->id }}">
                                    <button type="submit" style="background:none; border:none; color:#ef4444; font-size:12px; font-weight:600; cursor:pointer; text-decoration:underline;">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <form method="POST" action="{{ route('cart.clear') }}" style="margin-top:16px; text-align:center;">
                @csrf
                <button type="submit" style="background:none; border:none; color:var(--muted); font-size:11px; font-weight:600; cursor:pointer; text-decoration:underline;">Kosongkan Keranjang</button>
            </form>
        @endif
    </div>

    @if(!empty($cart))
        <div style="background:var(--surface); border-top:1.5px solid var(--border); padding:24px;">
            <div style="display:flex; justify-content:space-between; margin-bottom:16px; align-items:flex-end;">
                <span style="font-size:12px; font-weight:600; color:var(--muted);">Total Transaksi:</span>
                <span style="font-family:'Garet','DM Sans',sans-serif; font-size:24px; font-weight:800; color:var(--navy); line-height:1;">Rp {{ number_format($gtotal,0,',','.') }}</span>
            </div>
            
            <form method="POST" action="{{ route('cart.checkout') }}" style="display:flex; flex-direction:column; gap:12px;">
                @csrf
                <div>
                    <label style="font-size:10px; font-weight:700; color:var(--muted); text-transform:uppercase; letter-spacing:.05em; display:block; margin-bottom:6px;">Nama Pengambil</label>
                    <input type="text" name="customer_name" required value="{{ Auth::user()->fullname }}" class="drawer-inp" placeholder="Nama sesuai identitas">
                </div>
                <div>
                    <label style="font-size:10px; font-weight:700; color:var(--muted); text-transform:uppercase; letter-spacing:.05em; display:block; margin-bottom:6px;">No. WhatsApp / HP</label>
                    <input type="text" name="customer_phone" required value="{{ Auth::user()->phone }}" class="drawer-inp" placeholder="0812...">
                </div>
                <button type="submit" class="btn-primary" style="width:100%; padding:14px; font-size:14px; margin-top:8px;">
                    <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    Checkout & Ambil di Counter
                </button>
            </form>
        </div>
    @endif
</div>
<div id="drawer-backdrop" onclick="toggleCart()" style="display:none; position:fixed; inset:0; background:rgba(11,31,58,.4); backdrop-filter:blur(2px); z-index:9998; opacity:0; transition:opacity .3s;"></div>
@endauth

@endsection

@section('extra-js')
<script>
    function openModal(prod) {
        document.getElementById('m-sku').innerText = prod.sku;
        document.getElementById('m-name').innerText = prod.name;
        document.getElementById('m-tips').innerText = prod.datasheet_tips || 'Tidak ada catatan khusus.';
        
        let pData = prod.pinout_array || {};
        let wrap = document.getElementById('m-pin-wrap');
        wrap.innerHTML = '';
        
        if(Object.keys(pData).length === 0) {
            wrap.innerHTML = '<div style="font-size:12px; color:var(--muted); font-style:italic;">Data pinout tidak tersedia untuk komponen ini.</div>';
        } else {
            for(let pin in pData) {
                let d = document.createElement('div');
                d.className = 'pinrow';
                d.style.display = 'flex';
                d.innerHTML = `
                    <div style="width:90px; flex-shrink:0; background:#f8fafc; padding:10px 14px; border-right:1px solid var(--border); font-family:'DM Mono',monospace; font-weight:700; font-size:11px; color:var(--navy); border-radius:10px 0 0 10px;">${pin}</div>
                    <div style="padding:10px 14px; font-size:12px; color:var(--text);">${pData[pin]}</div>
                `;
                wrap.appendChild(d);
            }
        }
        document.getElementById('pinout-modal').style.display = 'flex';
    }
    
    function closeModal() {
        document.getElementById('pinout-modal').style.display = 'none';
    }

    function toggleCart() {
        let drw = document.getElementById('cart-drawer');
        let bg = document.getElementById('drawer-backdrop');
        if(!drw) return;
        
        if (drw.style.transform === 'translateX(0%)') {
            drw.style.transform = 'translateX(100%)';
            bg.style.opacity = '0';
            setTimeout(() => { bg.style.display = 'none'; }, 300);
            document.body.style.overflow = '';
        } else {
            bg.style.display = 'block';
            setTimeout(() => { bg.style.opacity = '1'; drw.style.transform = 'translateX(0%)'; }, 10);
            document.body.style.overflow = 'hidden';
        }
    }
</script>
@endsection
