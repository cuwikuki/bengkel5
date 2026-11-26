@extends('layouts.toko')
@section('title', $produk->nama)
@section('breadcrumb', 'Detail Produk')
@section('breadcrumb-items')
    <li><a href="{{ route('produk.index') }}">Produk</a></li>
    <li><a href="{{ route('produk.index', ['kategori' => $produk->kategori->slug]) }}">{{ $produk->kategori->nama }}</a></li>
    <li class="active">{{ \Illuminate\Support\Str::limit($produk->nama, 30) }}</li>
@endsection

@section('content')
<div class="section pt-4">
    <div class="container">
        <div class="row g-5">
            {{-- Gambar --}}
            <div class="col-lg-5">
                <div style="border:1px solid var(--el-border)" id="mainImg">
                    @if($produk->gambar->isNotEmpty())
                        <img src="{{ $produk->gambar->first()->url }}" class="img-cover" alt="{{ $produk->nama }}" id="mainImgEl">
                    @else
                        @include('partials.gambar-produk', ['produk' => $produk, 'kelas' => 'ph-lg'])
                    @endif
                </div>
                @if($produk->gambar->count() > 1)
                    <div class="thumb-list">
                        @foreach($produk->gambar as $g)
                            <img src="{{ $g->url }}" class="thumb img-cover {{ $loop->first ? 'active' : '' }}" alt="" onclick="document.getElementById('mainImgEl').src=this.src;document.querySelectorAll('.thumb').forEach(t=>t.classList.remove('active'));this.classList.add('active')">
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Detail --}}
            <div class="col-lg-7">
                <div class="product-details">
                    <p class="text-muted-el text-uppercase small mb-1">{{ $produk->merek }} · {{ $produk->kategori->nama }}</p>
                    <h2 class="product-name">{{ $produk->nama }}</h2>
                    <div class="small text-muted-el mb-2"><i class="fa-solid fa-fire text-red"></i> {{ $terjual }} terjual · Untuk {{ $produk->label_jenis }}</div>
                    <div class="d-flex align-items-center flex-wrap">
                        <h3 class="product-price mb-0">{{ rupiah($produk->harga) }}</h3>
                        <span class="product-available stok-badge stok-{{ $produk->status_stok }}">{{ $produk->label_stok }}</span>
                    </div>

                    {{-- F-04: stok real-time + waktu update --}}
                    <div class="el-card mt-3 mb-3 py-3" style="background:var(--el-soft)">
                        <div class="row text-center g-2">
                            <div class="col-4"><div class="fw-bold fs-5">{{ $produk->stok }}</div><small class="text-muted-el">Unit tersedia</small></div>
                            <div class="col-4"><div class="fw-bold fs-5">{{ $produk->garansi ?: '-' }}</div><small class="text-muted-el">Garansi</small></div>
                            <div class="col-4"><div class="fw-bold fs-6">{{ $produk->stok_diperbarui_pada?->diffForHumans() ?? '-' }}</div><small class="text-muted-el">Stok diperbarui</small></div>
                        </div>
                        @if($produk->status_stok === 'preorder')
                            <div class="small mt-2 text-center"><i class="fa-solid fa-circle-info text-primary"></i> Stok kosong, namun dapat <b>Pre-Order</b>. Admin akan menghubungi estimasi kedatangan barang.</div>
                        @elseif($produk->status_stok === 'menipis')
                            <div class="small mt-2 text-center text-warning-emphasis"><i class="fa-solid fa-triangle-exclamation"></i> Stok terbatas — segera amankan barangnya.</div>
                        @endif
                    </div>

                    <p>{{ $produk->deskripsi }}</p>

                    {{-- Kompatibilitas --}}
                    <div class="mb-3">
                        <div class="fw-bold text-uppercase small mb-2"><i class="fa-solid fa-car-on text-red"></i> Cocok untuk</div>
                        @foreach($produk->daftar_kompatibilitas as $c)
                            @php($cocok = $kendaraanSaya->contains(fn ($k) => str_contains(strtolower($c), strtolower($k->model)) || strtolower($c) === 'universal'))
                            <span class="compat-tag {{ $cocok ? 'match' : '' }}">@if($cocok)<i class="fa-solid fa-check"></i> @endif{{ $c }}</span>
                        @endforeach
                        @foreach($kendaraanSaya as $k)
                            @if($produk->cocokDengan($k))
                                <div class="small text-success fw-bold mt-1"><i class="fa-solid fa-circle-check"></i> Cocok dengan kendaraan Anda: {{ $k->merek }} {{ $k->model }}</div>
                            @endif
                        @endforeach
                    </div>

                    <form method="POST" action="{{ route('keranjang.store') }}" class="product-options">
                        @csrf
                        <input type="hidden" name="produk_id" value="{{ $produk->id }}">
                        <div class="d-flex flex-wrap gap-3 align-items-center">
                            <div class="qty-label">Jumlah
                                <div class="input-number">
                                    <button type="button" data-qty="-1">−</button>
                                    <input type="number" name="jumlah" value="1" min="1" max="{{ $produk->bisa_preorder ? 99 : max(1, $produk->stok) }}">
                                    <button type="button" data-qty="1">+</button>
                                </div>
                            </div>
                            <button class="primary-btn" @disabled($produk->status_stok === 'habis')><i class="fa-solid fa-cart-shopping"></i> {{ $produk->status_stok === 'preorder' ? 'Pre-Order' : 'Tambah ke Keranjang' }}</button>
                            <button class="outline-btn" name="lanjut" value="checkout" @disabled($produk->status_stok === 'habis')>Beli Sekarang</button>
                        </div>
                    </form>

                    <div class="d-flex flex-wrap gap-2">
                        <form method="POST" action="{{ route('bandingkan.tambah', $produk) }}">@csrf
                            <button class="outline-btn btn-sm"><i class="fa-solid fa-code-compare"></i> Bandingkan</button>
                        </form>
                        <a href="{{ route('booking.create', ['produk' => $produk->id]) }}" class="outline-btn"><i class="fa-solid fa-screwdriver-wrench"></i> Booking Pemasangan</a>
                        <a href="https://wa.me/{{ pengaturan('whatsapp') }}?text={{ urlencode('Halo, saya ingin bertanya tentang '.$produk->nama) }}" target="_blank" rel="noopener" class="outline-btn"><i class="fa-brands fa-whatsapp"></i> Tanya</a>
                    </div>

                    <ul class="product-links">
                        <li>Kategori:</li>
                        <li><a href="{{ route('produk.index', ['kategori' => $produk->kategori->slug]) }}">{{ $produk->kategori->nama }}</a></li>
                    </ul>
                </div>
            </div>

            {{-- TAB --}}
            <div class="col-12">
                <div id="product-tab">
                    <ul class="tab-nav" role="tablist">
                        <li><button class="active" data-bs-toggle="tab" data-bs-target="#tab-spek" type="button">Spesifikasi</button></li>
                        <li><button data-bs-toggle="tab" data-bs-target="#tab-unggul" type="button">Fungsi &amp; Keunggulan</button></li>
                        <li><button data-bs-toggle="tab" data-bs-target="#tab-pasang" type="button">Pemasangan</button></li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="tab-spek">
                            <div class="row justify-content-center"><div class="col-lg-8">
                                <table class="spec-table w-100">
                                    <tr><td>Merek</td><td>{{ $produk->merek ?: '-' }}</td></tr>
                                    <tr><td>Jenis kendaraan</td><td>{{ $produk->label_jenis }}</td></tr>
                                    @foreach($produk->daftar_spesifikasi as $s)
                                        <tr><td>{{ $s['label'] ?: 'Info' }}</td><td>{{ $s['nilai'] }}</td></tr>
                                    @endforeach
                                    <tr><td>Garansi</td><td>{{ $produk->garansi ?: '-' }}</td></tr>
                                </table>
                            </div></div>
                        </div>
                        <div class="tab-pane fade" id="tab-unggul">
                            <div class="row justify-content-center"><div class="col-lg-8">
                                <p>{{ $produk->deskripsi }}</p>
                                <ul class="check-list">
                                    @forelse($produk->daftar_keunggulan as $k)<li>{{ $k }}</li>@empty<li>Informasi keunggulan belum tersedia.</li>@endforelse
                                </ul>
                            </div></div>
                        </div>
                        <div class="tab-pane fade" id="tab-pasang">
                            <div class="row justify-content-center"><div class="col-lg-8 text-center">
                                <i class="fa-solid fa-screwdriver-wrench fa-3x text-red mb-3"></i>
                                <h5 class="text-uppercase">Pasang langsung di {{ pengaturan('nama_bengkel') }}</h5>
                                <p>Saat checkout, pilih <b>“Dipasang oleh montir”</b> lalu tentukan tanggal, jam, dan montir. Anda dapat memantau status pengerjaan (Menunggu → Dikerjakan → Pengecekan → Selesai) dari halaman pesanan.</p>
                                <a href="{{ route('layanan') }}" class="outline-btn">Lihat daftar jasa</a>
                            </div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if($terkait->isNotEmpty())
<div class="section section-grey">
    <div class="container">
        <div class="section-title"><h3 class="title">Produk Terkait</h3></div>
        <div class="row product-wrap">
            @foreach($terkait as $p)
                <div class="col-lg-3 col-6">@include('partials.kartu-produk', ['produk' => $p])</div>
            @endforeach
        </div>
    </div>
</div>
@endif
@endsection
