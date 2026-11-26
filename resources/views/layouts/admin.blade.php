<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · Panel {{ pengaturan('nama_bengkel') }}</title>
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/horizon.css') }}">
    @stack('styles')
</head>
<body>
@php($u = auth()->user())
<aside class="hz-sidebar">
    <div class="hz-brand"><a href="{{ route('admin.dashboard') }}">Rifki <span>Variasi</span></a></div>
    <nav class="hz-menu">
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fa-solid fa-house"></i> Dashboard</a>

        <div class="hz-label">Transaksi</div>
        @if($u->isAdmin())
            <a href="{{ route('admin.kasir.index') }}" class="{{ request()->routeIs('admin.kasir.*') ? 'active' : '' }}"><i class="fa-solid fa-cash-register"></i> Kasir</a>
        @endif
        <a href="{{ route('admin.pesanan.index') }}" class="{{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}"><i class="fa-solid fa-bag-shopping"></i> Pesanan
            @if($notifPesananBaru)<span class="hz-count">{{ $notifPesananBaru }}</span>@endif</a>
        <a href="{{ route('admin.pembayaran.index') }}" class="{{ request()->routeIs('admin.pembayaran.*') ? 'active' : '' }}"><i class="fa-solid fa-money-check-dollar"></i> Pembayaran
            @if($notifPembayaran)<span class="hz-count">{{ $notifPembayaran }}</span>@endif</a>

        <div class="hz-label">Layanan Bengkel</div>
        <a href="{{ route('admin.booking.index') }}" class="{{ request()->routeIs('admin.booking.*') ? 'active' : '' }}"><i class="fa-solid fa-calendar-check"></i> Booking
            @if($notifBookingBaru)<span class="hz-count">{{ $notifBookingBaru }}</span>@endif</a>
        <a href="{{ route('admin.antrean') }}" class="{{ request()->routeIs('admin.antrean') ? 'active' : '' }}"><i class="fa-solid fa-list-check"></i> Antrean Montir</a>
        <a href="{{ route('admin.jasa.index') }}" class="{{ request()->routeIs('admin.jasa.*', 'admin.kategori-jasa.*') ? 'active' : '' }}"><i class="fa-solid fa-screwdriver-wrench"></i> Jasa</a>
        <a href="{{ route('admin.montir.index') }}" class="{{ request()->routeIs('admin.montir.*') ? 'active' : '' }}"><i class="fa-solid fa-user-gear"></i> Montir</a>

        <div class="hz-label">Persediaan</div>
        <a href="{{ route('admin.produk.index') }}" class="{{ request()->routeIs('admin.produk.*') ? 'active' : '' }}"><i class="fa-solid fa-box"></i> Produk
            @if($notifJumlahStokMenipis)<span class="hz-count">{{ $notifJumlahStokMenipis }}</span>@endif</a>
        <a href="{{ route('admin.kategori.index') }}" class="{{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}"><i class="fa-solid fa-tags"></i> Kategori</a>
        <a href="{{ route('admin.penerimaan.index') }}" class="{{ request()->routeIs('admin.penerimaan.*') ? 'active' : '' }}"><i class="fa-solid fa-truck-ramp-box"></i> Barang Masuk</a>
        <a href="{{ route('admin.stok.index') }}" class="{{ request()->routeIs('admin.stok.*') ? 'active' : '' }}"><i class="fa-solid fa-right-left"></i> Mutasi Stok</a>
        <a href="{{ route('admin.pemasok.index') }}" class="{{ request()->routeIs('admin.pemasok.*') ? 'active' : '' }}"><i class="fa-solid fa-industry"></i> Pemasok</a>

        <div class="hz-label">Laporan & Sistem</div>
        <a href="{{ route('admin.laporan') }}" class="{{ request()->routeIs('admin.laporan') ? 'active' : '' }}"><i class="fa-solid fa-chart-column"></i> Laporan</a>
        <a href="{{ route('admin.pengguna.index') }}" class="{{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}"><i class="fa-solid fa-users"></i> Pengguna</a>
        <a href="{{ route('admin.pengaturan') }}" class="{{ request()->routeIs('admin.pengaturan*') ? 'active' : '' }}"><i class="fa-solid fa-gear"></i> Pengaturan</a>
        <a href="{{ route('admin.log') }}" class="{{ request()->routeIs('admin.log') ? 'active' : '' }}"><i class="fa-solid fa-clock-rotate-left"></i> Log Aktivitas</a>
    </nav>
    <div class="hz-sidebar-card">
        <i class="fa-solid fa-store fa-lg"></i>
        <h6>Lihat Toko Online</h6>
        <p>Cek tampilan katalog seperti yang dilihat pelanggan.</p>
        <a href="{{ route('beranda') }}" target="_blank">Buka Toko</a>
    </div>
</aside>
<div class="hz-backdrop" onclick="document.body.classList.remove('hz-open')"></div>

<main class="hz-main">
    <div class="hz-navbar">
        <div class="d-flex align-items-center gap-2">
            <button class="hz-icon-btn hz-toggle" onclick="document.body.classList.toggle('hz-open')" aria-label="Menu"><i class="fa-solid fa-bars"></i></button>
            <div>
                <div class="hz-breadcrumb"><a href="{{ route('admin.dashboard') }}">Halaman</a> / @yield('title', 'Dashboard')</div>
                <h1 class="hz-title">@yield('title', 'Dashboard')</h1>
            </div>
        </div>
        <div class="hz-nav-pill">
            <form class="hz-search" action="{{ route('admin.produk.index') }}">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input name="q" placeholder="Cari produk..." value="{{ request()->routeIs('admin.produk.index') ? request('q') : '' }}">
            </form>
            <div class="dropdown">
                <button class="hz-icon-btn" data-bs-toggle="dropdown" aria-label="Notifikasi">
                    <i class="fa-solid fa-bell"></i>
                    @php($totalNotif = $notifJumlahStokMenipis + $notifBookingBaru + $notifPembayaran)
                    @if($totalNotif)<span class="dot">{{ $totalNotif }}</span>@endif
                </button>
                <div class="dropdown-menu dropdown-menu-end hz-dropdown">
                    <div class="dropdown-header px-2">Notifikasi</div>
                    @if($notifBookingBaru)
                        <a class="dropdown-item" href="{{ route('admin.booking.index', ['status' => 'baru']) }}"><i class="fa-solid fa-calendar-plus text-brand me-2"></i> {{ $notifBookingBaru }} booking menunggu konfirmasi</a>
                    @endif
                    @if($notifPembayaran)
                        <a class="dropdown-item" href="{{ route('admin.pembayaran.index') }}"><i class="fa-solid fa-money-check-dollar text-hz-green me-2"></i> {{ $notifPembayaran }} pembayaran perlu diverifikasi</a>
                    @endif
                    @if($notifStokMenipis->isNotEmpty())
                        <div class="px-2 pt-2 small fw-bold text-hz-red"><i class="fa-solid fa-triangle-exclamation"></i> Stok menipis ({{ $notifJumlahStokMenipis }})</div>
                        @foreach($notifStokMenipis as $p)
                            <a class="dropdown-item d-flex justify-content-between" href="{{ route('admin.produk.show', $p) }}">
                                <span class="text-truncate me-2">{{ $p->nama }}</span><b class="{{ $p->stok == 0 ? 'text-hz-red' : 'text-warning' }}">{{ $p->stok }}</b>
                            </a>
                        @endforeach
                    @endif
                    @unless($totalNotif)<div class="px-2 py-3 text-hz-gray small">Tidak ada notifikasi baru.</div>@endunless
                </div>
            </div>
            <a class="hz-icon-btn" href="{{ route('beranda') }}" target="_blank" title="Lihat toko"><i class="fa-solid fa-store"></i></a>
            <div class="dropdown">
                <button class="hz-avatar {{ $u->isOwner() ? '' : 'brand' }}" data-bs-toggle="dropdown">{{ $u->inisial }}</button>
                <div class="dropdown-menu dropdown-menu-end hz-dropdown" style="min-width:220px">
                    <div class="dropdown-header px-2">👋 Hai, {{ $u->name }}<div class="small fw-normal text-hz-gray">{{ \App\Models\User::PERAN[$u->peran] }} · {{ $u->email }}</div></div>
                    <hr class="my-1">
                    <a class="dropdown-item" href="{{ route('admin.pengaturan') }}"><i class="fa-solid fa-gear me-2"></i> Pengaturan</a>
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button class="dropdown-item text-hz-red"><i class="fa-solid fa-right-from-bracket me-2"></i> Keluar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if(session('sukses'))<div class="alert alert-success hz-alert alert-dismissible fade show"><i class="fa-solid fa-circle-check me-1"></i> {!! session('sukses') !!}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
    @if(session('error'))<div class="alert alert-danger hz-alert alert-dismissible fade show"><i class="fa-solid fa-triangle-exclamation me-1"></i> {{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
    @if($errors->any())
        <div class="alert alert-danger hz-alert"><b>Periksa kembali isian:</b><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    @yield('content')

    <footer class="text-center text-hz-gray small mt-4">&copy; {{ date('Y') }} {{ pengaturan('nama_bengkel') }} · Panel {{ \App\Models\User::PERAN[$u->peran] }} · Desain dasar: Horizon UI</footer>
</main>

<script src="{{ asset('assets/vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
<script>
    document.querySelectorAll('[data-autosubmit]').forEach(el => el.addEventListener('change', () => el.form.submit()));
    document.querySelectorAll('form[data-confirm]').forEach(f => f.addEventListener('submit', e => { if (!confirm(f.dataset.confirm)) e.preventDefault(); }));
</script>
@stack('scripts')
</body>
</html>
