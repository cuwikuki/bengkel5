@extends('layouts.toko')
@section('title', 'Beranda')

@section('content')
{{-- HERO --}}
<section class="hero">
    <video class="hero-video" src="{{ asset('assets/video/hero.mp4') }}" autoplay muted playsinline preload="auto" aria-hidden="true"></video>
    <div class="container py-5">
        <div class="row align-items-center g-5 py-lg-4">
            <div class="col-lg-6">
                <span class="badge rounded-pill bg-red px-3 py-2 mb-3 text-uppercase" style="font-size:11px;letter-spacing:1px">Bengkel Variasi Otomotif · Jl. Paus</span>
                <h1>Variasi Impian,<br><span>Stok Pasti</span>,<br>Jadwal Pasang Jelas.</h1>
                <p class="lead my-4">Cek ketersediaan barang secara real-time, bandingkan produk yang cocok untuk kendaraanmu, lalu booking jadwal pemasangan dengan montir pilihan — tanpa perlu antre atau menunggu balasan chat.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('produk.index') }}" class="primary-btn"><i class="fa-solid fa-store"></i> Belanja Sekarang</a>
                    <a href="{{ route('booking.create') }}" class="outline-btn" style="background:transparent;color:#fff;border-color:rgba(255,255,255,.3)"><i class="fa-solid fa-calendar-check"></i> Booking Pemasangan</a>
                </div>
                <div class="d-flex gap-4 mt-5 flex-wrap">
                    <div class="hero-stat"><b>{{ $statistik['produk'] }}+</b><span>Produk variasi</span></div>
                    <div class="hero-stat"><b>{{ $statistik['montir'] }}</b><span>Montir berpengalaman</span></div>
                    <div class="hero-stat"><b>{{ pengaturan('jam_buka') }}–{{ pengaturan('jam_tutup') }}</b><span>Jam operasional</span></div>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block">
                <div class="hero-visual">
                    <ul class="hero-pita">
                        <li><i class="fa-solid fa-circle-check"></i> Stok real-time</li>
                        <li><i class="fa-solid fa-user-gear"></i> Pilih montir</li>
                        <li><i class="fa-solid fa-location-crosshairs"></i> Lacak progres</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- KEUNGGULAN --}}
<div class="section pb-0">
    <div class="container">
        <div class="row g-3">
            @foreach([
                ['fa-solid fa-boxes-stacked', 'Stok Real-Time', 'Status Ready / Terbatas / Pre-Order diperbarui setiap ada transaksi.'],
                ['fa-solid fa-car-on', 'Cocok untuk Kendaraanmu', 'Filter produk berdasarkan merek & tipe motor atau mobil.'],
                ['fa-solid fa-calendar-check', 'Booking & Pilih Montir', 'Lihat slot kosong dan antrean montir sebelum datang.'],
                ['fa-solid fa-truck-fast', 'Lacak Pesanan', 'Pantau status dikemas, dikirim, hingga nomor resi.'],
            ] as [$ikon, $judul, $teks])
                <div class="col-lg-3 col-sm-6">
                    <div class="feature-box">
                        <div class="fb-icon"><i class="{{ $ikon }}"></i></div>
                        <div><h6>{{ $judul }}</h6><p>{{ $teks }}</p></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

{{-- KATEGORI (shop boxes) --}}
<div class="section">
    <div class="container">
        <div class="row">
            @foreach($kategori->take(3) as $k)
                <div class="col-md-4">
                    <a href="{{ route('produk.index', ['kategori' => $k->slug]) }}" class="shop d-block">
                        <div class="shop-img"><i class="{{ $k->ikon_kelas }}"></i></div>
                        <div class="shop-body">
                            <h3>{{ $k->nama }}<br>Collection</h3>
                            <span class="cta-btn">Lihat {{ $k->produk_count }} produk <i class="fa-solid fa-arrow-right"></i></span>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</div>

{{-- REKOMENDASI KENDARAAN --}}
@if($kendaraan && $rekomendasi->isNotEmpty())
<div class="section section-grey">
    <div class="container">
        <div class="section-title">
            <h3 class="title">Cocok untuk {{ $kendaraan->merek }} {{ $kendaraan->model }}</h3>
            <a href="{{ route('produk.index', ['cocok' => $kendaraan->model]) }}" class="outline-btn">Lihat semua yang cocok</a>
        </div>
        <div class="row product-wrap">
            @foreach($rekomendasi as $p)
                <div class="col-lg-3 col-6">@include('partials.kartu-produk', ['produk' => $p, 'cocok' => true])</div>
            @endforeach
        </div>
    </div>
</div>
@endif

{{-- PRODUK TERBARU: etalase dengan animasi saat di-scroll --}}
<div class="section showcase" id="showcase">
    <span class="showcase-cahaya" aria-hidden="true"></span>
    <span class="showcase-tulisan" aria-hidden="true">New Arrival</span>
    <div class="container">
        <div class="section-title">
            <div>
                <span class="showcase-eyebrow">Koleksi Pilihan</span>
                <h3 class="title">Produk Terbaru</h3>
            </div>
            <ul class="section-nav">
                <li><a class="active" href="{{ route('produk.index') }}">Semua</a></li>
                @foreach($kategori->take(4) as $k)
                    <li><a href="{{ route('produk.index', ['kategori' => $k->slug]) }}">{{ $k->nama }}</a></li>
                @endforeach
            </ul>
        </div>
        <div class="showcase-lintasan" tabindex="0" role="region" aria-label="Produk terbaru, geser ke samping">
            @foreach($terbaru as $p)
                <div class="showcase-item">@include('partials.kartu-produk', ['produk' => $p])</div>
            @endforeach
        </div>
        <div class="showcase-kendali">
            <div class="showcase-progres" aria-hidden="true"><span></span></div>
            <button type="button" data-geser="-1" aria-label="Produk sebelumnya"><i class="fa-solid fa-arrow-left"></i></button>
            <button type="button" data-geser="1" aria-label="Produk berikutnya"><i class="fa-solid fa-arrow-right"></i></button>
        </div>
    </div>
</div>

@push('scripts')
<script src="{{ asset('assets/js/showcase.js') }}?v={{ filemtime(public_path('assets/js/showcase.js')) }}"></script>
@endpush

{{-- HOT DEAL: CTA BOOKING --}}
<div id="hot-deal">
    <div class="container">
        <div class="hot-deal">
            <ul class="hot-deal-countdown">
                <li><div><h3>{{ pengaturan('jam_buka') }}</h3><span>Buka</span></div></li>
                <li><div><h3>{{ $statistik['montir'] }}</h3><span>Montir</span></div></li>
                <li><div><h3><i class="fa-solid fa-bolt"></i></h3><span>Tanpa Antre</span></div></li>
                <li><div><h3>{{ pengaturan('jam_tutup') }}</h3><span>Tutup</span></div></li>
            </ul>
            <h2>Booking Jadwal Pemasangan</h2>
            <p class="mb-4">Pilih jasa, tanggal, dan montir favoritmu. Pantau progres pengerjaan langsung dari HP.</p>
            <a class="primary-btn" href="{{ route('booking.create') }}"><i class="fa-solid fa-calendar-plus"></i> Booking Sekarang</a>
        </div>
    </div>
</div>

{{-- TERLARIS --}}
<div class="section">
    <div class="container">
        <div class="section-title">
            <h3 class="title">Paket Variasi Terlaris</h3>
            <a href="{{ route('produk.index', ['urut' => 'stok']) }}" class="outline-btn">Lihat Katalog</a>
        </div>
        <div class="row product-wrap">
            @foreach($terlaris as $p)
                <div class="col-lg-3 col-6">@include('partials.kartu-produk', ['produk' => $p])</div>
            @endforeach
        </div>
    </div>
</div>

{{-- LAYANAN JASA --}}
<div class="section section-grey">
    <div class="container">
        <div class="section-title">
            <h3 class="title">Layanan Pemasangan</h3>
            <a href="{{ route('layanan') }}" class="outline-btn">Semua Layanan &amp; Montir</a>
        </div>
        <div class="row g-3">
            @foreach($jasaPopuler as $j)
                <div class="col-lg-3 col-sm-6">
                    <div class="el-card h-100 mb-0">
                        <p class="text-muted-el text-uppercase small mb-1">{{ $j->kategori?->nama }}</p>
                        <h5 class="text-uppercase" style="font-size:15px">{{ $j->nama }}</h5>
                        <p class="small text-muted-el">{{ \Illuminate\Support\Str::limit($j->deskripsi, 80) }}</p>
                        <div class="d-flex justify-content-between align-items-end mt-auto">
                            <div>
                                <div class="text-red fw-bold">{{ $j->harga ? rupiah($j->harga) : 'Harga dikonfirmasi' }}</div>
                                <small class="text-muted-el"><i class="fa-regular fa-clock"></i> ± {{ $j->durasi_menit }} menit</small>
                            </div>
                            <a href="{{ route('booking.create', ['jasa' => $j->id]) }}" class="primary-btn btn-sm-el">Booking</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
