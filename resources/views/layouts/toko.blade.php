<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') · {{ pengaturan('nama_bengkel') }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/electro.css') }}">
    @stack('styles')
</head>
<body>
<header>
    {{-- TOP HEADER --}}
    <div id="top-header">
        <div class="container d-flex flex-wrap justify-content-between gap-2">
            <ul class="header-links">
                <li><a href="tel:{{ pengaturan('telepon') }}"><i class="fa-solid fa-phone"></i>{{ pengaturan('telepon') }}</a></li>
                <li><a href="mailto:{{ pengaturan('email') }}"><i class="fa-solid fa-envelope"></i>{{ pengaturan('email') }}</a></li>
                <li class="d-none d-md-block"><span><i class="fa-solid fa-location-dot"></i>{{ pengaturan('alamat') }}</span></li>
            </ul>
            <ul class="header-links">
                <li><span><i class="fa-solid fa-clock"></i>Buka {{ pengaturan('jam_buka') }}–{{ pengaturan('jam_tutup') }} WIB</span></li>
                @auth
                    @if(auth()->user()->isStaf())
                        <li><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-gauge"></i>Panel {{ ucfirst(auth()->user()->peran) }}</a></li>
                    @else
                        <li><a href="{{ route('akun.index') }}"><i class="fa-solid fa-user"></i>{{ auth()->user()->name }}</a></li>
                    @endif
                @else
                    <li><a href="{{ route('login') }}"><i class="fa-solid fa-user"></i>Masuk / Daftar</a></li>
                @endauth
            </ul>
        </div>
    </div>

    {{-- MAIN HEADER --}}
    <div id="header">
        <div class="container">
            <div class="row align-items-center g-3">
                <div class="col-lg-3 col-8">
                    <div class="header-logo">
                        <a href="{{ route('beranda') }}" class="logo">Rifki<span>Variasi</span>.<small>Variasi &amp; Aksesoris</small></a>
                    </div>
                </div>
                <div class="col-4 d-lg-none text-end">
                    <button class="nav-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#navCollapse" aria-label="Menu"><i class="fa-solid fa-bars"></i></button>
                </div>
                <div class="col-lg-5">
                    <div class="header-search">
                        <form action="{{ route('produk.index') }}" method="GET">
                            <select class="input-select d-none d-sm-block" name="kategori" aria-label="Kategori">
                                <option value="">Semua Kategori</option>
                                @foreach($menuKategori as $k)
                                    <option value="{{ $k->slug }}" @selected(request('kategori') === $k->slug)>{{ $k->nama }}</option>
                                @endforeach
                            </select>
                            <input class="input" name="q" value="{{ request('q') }}" placeholder="Cari lampu, audio, velg, cover jok...">
                            <button class="search-btn"><i class="fa-solid fa-magnifying-glass d-sm-none"></i><span class="d-none d-sm-inline">Cari</span></button>
                        </form>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="header-ctn">
                        <div>
                            <a href="{{ route('bandingkan.index') }}">
                                <i class="fa-solid fa-code-compare"></i><span>Bandingkan</span>
                                @if($jumlahBandingkan)<div class="qty">{{ $jumlahBandingkan }}</div>@endif
                            </a>
                        </div>
                        <div>
                            <a href="{{ route('booking.create') }}">
                                <i class="fa-solid fa-calendar-check"></i><span>Booking</span>
                            </a>
                        </div>
                        <div>
                            <a href="{{ route('keranjang.index') }}">
                                <i class="fa-solid fa-cart-shopping"></i><span>Keranjang</span>
                                @if($jumlahKeranjang)<div class="qty">{{ $jumlahKeranjang }}</div>@endif
                            </a>
                        </div>
                        @auth
                            @unless(auth()->user()->isStaf())
                            <div class="dropdown">
                                <a href="#" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fa-solid fa-circle-user"></i><span>Akun</span>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item" href="{{ route('akun.index') }}"><i class="fa-solid fa-user"></i> Profil Saya</a></li>
                                    <li><a class="dropdown-item" href="{{ route('akun.pesanan.index') }}"><i class="fa-solid fa-box"></i> Pesanan Saya</a></li>
                                    <li><a class="dropdown-item" href="{{ route('akun.booking.index') }}"><i class="fa-solid fa-screwdriver-wrench"></i> Booking Pemasangan</a></li>
                                    <li><a class="dropdown-item" href="{{ route('akun.kendaraan.index') }}"><i class="fa-solid fa-car-side"></i> Kendaraan Saya</a></li>
                                    <li><a class="dropdown-item" href="{{ route('akun.notifikasi') }}"><i class="fa-solid fa-bell"></i> Notifikasi</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">@csrf
                                            <button class="dropdown-item"><i class="fa-solid fa-right-from-bracket"></i> Keluar</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                            @endunless
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

{{-- NAVIGATION --}}
<nav id="navigation">
    <div class="container">
        <div class="collapse d-lg-block" id="navCollapse">
            <ul class="main-nav">
                <li class="{{ request()->routeIs('beranda') ? 'active' : '' }}"><a href="{{ route('beranda') }}">Beranda</a></li>
                <li class="{{ request()->routeIs('produk.*') && ! request('kategori') ? 'active' : '' }}"><a href="{{ route('produk.index') }}">Semua Produk</a></li>
                @foreach($menuKategori->take(4) as $k)
                    <li class="{{ request('kategori') === $k->slug ? 'active' : '' }}"><a href="{{ route('produk.index', ['kategori' => $k->slug]) }}">{{ $k->nama }}</a></li>
                @endforeach
                <li class="{{ request()->routeIs('layanan') ? 'active' : '' }}"><a href="{{ route('layanan') }}">Layanan &amp; Montir</a></li>
                <li class="{{ request()->routeIs('cek-status') ? 'active' : '' }}"><a href="{{ route('cek-status') }}">Lacak Status</a></li>
            </ul>
        </div>
    </div>
</nav>

@hasSection('breadcrumb')
    <div id="breadcrumb">
        <div class="container">
            <h3 class="breadcrumb-header">@yield('breadcrumb')</h3>
            <ul class="breadcrumb-tree">
                <li><a href="{{ route('beranda') }}">Beranda</a></li>
                @yield('breadcrumb-items')
            </ul>
        </div>
    </div>
@endif

<div class="container">
    @include('partials.flash-toko')
</div>

<main>
    @yield('content')
</main>

{{-- NEWSLETTER / INFO --}}
<div id="newsletter">
    <div class="container">
        <div class="newsletter">
            <p>Lacak <strong>pesanan atau booking</strong> Anda</p>
            <form action="{{ route('cek-status') }}" method="GET">
                <input class="input" name="nomor" placeholder="Masukkan nomor pesanan / booking (mis. RV-2611-0001)">
                <button class="newsletter-btn"><i class="fa-solid fa-magnifying-glass-location"></i> Lacak</button>
            </form>
            <ul class="newsletter-follow">
                <li><a href="https://wa.me/{{ pengaturan('whatsapp') }}" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a></li>
                <li><a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a></li>
                <li><a href="#" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a></li>
                <li><a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a></li>
            </ul>
        </div>
    </div>
</div>

<footer id="footer">
    <div class="section">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-6">
                    <div class="footer">
                        <h3 class="footer-title">Tentang Kami</h3>
                        <p class="small">{{ pengaturan('nama_bengkel') }} — {{ pengaturan('tagline') }}. Belanja aksesoris, cek stok real-time, dan booking jadwal pemasangan dengan montir pilihan Anda.</p>
                        <ul class="footer-links">
                            <li><span><i class="fa-solid fa-location-dot"></i>{{ pengaturan('alamat') }}</span></li>
                            <li><a href="tel:{{ pengaturan('telepon') }}"><i class="fa-solid fa-phone"></i>{{ pengaturan('telepon') }}</a></li>
                            <li><a href="mailto:{{ pengaturan('email') }}"><i class="fa-solid fa-envelope"></i>{{ pengaturan('email') }}</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="footer">
                        <h3 class="footer-title">Kategori</h3>
                        <ul class="footer-links">
                            @foreach($menuKategori->take(6) as $k)
                                <li><a href="{{ route('produk.index', ['kategori' => $k->slug]) }}">{{ $k->nama }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="footer">
                        <h3 class="footer-title">Layanan</h3>
                        <ul class="footer-links">
                            <li><a href="{{ route('booking.create') }}">Booking Pemasangan</a></li>
                            <li><a href="{{ route('layanan') }}">Daftar Jasa &amp; Montir</a></li>
                            <li><a href="{{ route('bandingkan.index') }}">Bandingkan Produk</a></li>
                            <li><a href="{{ route('cek-status') }}">Lacak Pesanan</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="footer">
                        <h3 class="footer-title">Akun</h3>
                        <ul class="footer-links">
                            <li><a href="{{ route('akun.index') }}">Akun Saya</a></li>
                            <li><a href="{{ route('keranjang.index') }}">Keranjang</a></li>
                            <li><a href="{{ route('akun.pesanan.index') }}">Pesanan Saya</a></li>
                            <li><a href="{{ route('akun.kendaraan.index') }}">Kendaraan Saya</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="bottom-footer">
        <div class="container">
            <ul class="footer-payments">
                <li><i class="fa-solid fa-money-bill-wave"></i></li>
                <li><i class="fa-solid fa-building-columns"></i></li>
                <li><i class="fa-solid fa-qrcode"></i></li>
                <li><i class="fa-solid fa-truck-fast"></i></li>
            </ul>
            <span class="copyright">&copy; {{ date('Y') }} {{ pengaturan('nama_bengkel') }} · Kelompok 5 · 2 TI A Politeknik Caltex Riau · Template dasar: Electro by Colorlib</span>
        </div>
    </div>
</footer>

@if($jumlahBandingkan > 0 && ! request()->routeIs('bandingkan.*'))
    <div class="compare-bar">
        <span><i class="fa-solid fa-code-compare text-red me-1"></i> {{ $jumlahBandingkan }} produk dipilih untuk dibandingkan</span>
        <a href="{{ route('bandingkan.index') }}" class="primary-btn btn-sm-el">Bandingkan</a>
    </div>
@else
    <a class="wa-float" href="https://wa.me/{{ pengaturan('whatsapp') }}" target="_blank" rel="noopener" aria-label="Chat WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
@endif

<script src="{{ asset('assets/vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
<script>
    // tombol +/- jumlah
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('[data-qty]');
        if (!btn) return;
        const input = btn.parentElement.querySelector('input');
        const max = parseInt(input.max || 999), min = parseInt(input.min || 1);
        let v = parseInt(input.value || 1) + parseInt(btn.dataset.qty);
        input.value = Math.max(min, Math.min(max, v));
        input.dispatchEvent(new Event('change'));
    });
    document.querySelectorAll('[data-autosubmit]').forEach(el => el.addEventListener('change', () => el.form.submit()));
</script>
@stack('scripts')
</body>
</html>
