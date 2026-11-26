@extends('layouts.toko')
@section('title', $kategoriAktif?->nama ?? 'Katalog Produk')
@section('breadcrumb', $kategoriAktif?->nama ?? 'Katalog Produk')
@section('breadcrumb-items')
    <li><a href="{{ route('produk.index') }}">Produk</a></li>
    @if($kategoriAktif)<li class="active">{{ $kategoriAktif->nama }}</li>@else<li class="active">Semua</li>@endif
@endsection

@section('content')
<div class="section pt-4">
    <div class="container">
        <div class="row">
            {{-- ASIDE FILTER --}}
            <div class="col-lg-3">
                <form method="GET" action="{{ route('produk.index') }}" id="filterForm">
                    @if(request('q'))<input type="hidden" name="q" value="{{ request('q') }}">@endif

                    {{-- Filter kompatibilitas kendaraan (B1/B2) --}}
                    <div class="aside vehicle-box">
                        <h3 class="aside-title" style="font-size:15px"><i class="fa-solid fa-car-on text-red me-1"></i> Cocok untuk kendaraan</h3>
                        @if($kendaraanSaya->isNotEmpty())
                            <select name="kendaraan_id" class="input-el mb-2" data-autosubmit>
                                <option value="">— Pilih kendaraan saya —</option>
                                @foreach($kendaraanSaya as $k)
                                    <option value="{{ $k->id }}" @selected(request('kendaraan_id') == $k->id)>{{ $k->merek }} {{ $k->model }}</option>
                                @endforeach
                            </select>
                            <div class="small text-center my-1" style="color:#B9BABC">atau ketik manual</div>
                        @endif
                        <div class="d-flex">
                            <input class="input-el" name="cocok" value="{{ request('kendaraan_id') ? '' : $cocokUntuk }}" placeholder="mis. Vario, Avanza, NMAX">
                            <button class="search-btn border-0 bg-red text-white px-3"><i class="fa-solid fa-magnifying-glass"></i></button>
                        </div>
                        <div class="d-flex gap-3 mt-3">
                            @foreach(['' => 'Semua', 'motor' => 'Motor', 'mobil' => 'Mobil'] as $nilai => $label)
                                <label class="el-check" style="color:#fff"><input type="radio" name="jenis" value="{{ $nilai }}" @checked(request('jenis', '') === $nilai) data-autosubmit> {{ $label }}</label>
                            @endforeach
                        </div>
                    </div>

                    <div class="aside">
                        <h3 class="aside-title">Kategori</h3>
                        <div class="checkbox-filter">
                            <div><label class="el-check"><input type="radio" name="kategori" value="" @checked(! $kategoriAktif) data-autosubmit> Semua Kategori</label></div>
                            @foreach($semuaKategori as $k)
                                <div><label class="el-check"><input type="radio" name="kategori" value="{{ $k->slug }}" @checked($kategoriAktif?->id === $k->id) data-autosubmit> {{ $k->nama }} <small>({{ $k->produk_count }})</small></label></div>
                            @endforeach
                        </div>
                    </div>

                    <div class="aside">
                        <h3 class="aside-title">Harga</h3>
                        <div class="d-flex gap-2 align-items-center">
                            <input type="number" class="input-el" name="min" value="{{ request('min') }}" placeholder="Min" min="0" step="5000">
                            <span>–</span>
                            <input type="number" class="input-el" name="max" value="{{ request('max') }}" placeholder="Maks" min="0" step="5000">
                        </div>
                    </div>

                    <div class="aside">
                        <h3 class="aside-title">Merek</h3>
                        <div class="checkbox-filter" style="max-height:220px;overflow:auto">
                            @foreach($daftarMerek as $m)
                                <div><label class="el-check"><input type="checkbox" name="merek[]" value="{{ $m }}" @checked(in_array($m, (array) request('merek'))) data-autosubmit> {{ $m }}</label></div>
                            @endforeach
                        </div>
                    </div>

                    <div class="aside">
                        <h3 class="aside-title">Ketersediaan</h3>
                        <label class="el-check"><input type="checkbox" name="stok" value="ready" @checked(request('stok') === 'ready') data-autosubmit> Hanya yang ready stock</label>
                    </div>

                    <div class="d-flex gap-2">
                        <button class="primary-btn btn-sm-el flex-fill">Terapkan</button>
                        <a href="{{ route('produk.index') }}" class="outline-btn flex-fill" style="padding:8px 10px">Reset</a>
                    </div>
                    <input type="hidden" name="urut" value="{{ request('urut') }}">
                </form>
            </div>

            {{-- STORE --}}
            <div class="col-lg-9 mt-4 mt-lg-0">
                <div class="store-filter">
                    <div class="d-flex flex-wrap gap-2 align-items-center">
                        <span class="small text-muted-el">{{ $produk->total() }} produk ditemukan</span>
                        @if(request('q'))<span class="chip-filter">"{{ request('q') }}" <a href="{{ request()->fullUrlWithoutQuery('q') }}"><i class="fa-solid fa-xmark"></i></a></span>@endif
                        @if($cocokUntuk)<span class="chip-filter"><i class="fa-solid fa-car-on text-red"></i> Cocok: {{ $cocokUntuk }} <a href="{{ request()->fullUrlWithoutQuery(['cocok', 'kendaraan_id']) }}"><i class="fa-solid fa-xmark"></i></a></span>@endif
                    </div>
                    <form method="GET" class="d-flex align-items-center">
                        @foreach(request()->except(['urut', 'page']) as $k => $v)
                            @if(is_array($v)) @foreach($v as $vv)<input type="hidden" name="{{ $k }}[]" value="{{ $vv }}">@endforeach
                            @else <input type="hidden" name="{{ $k }}" value="{{ $v }}"> @endif
                        @endforeach
                        <label for="urut">Urutkan</label>
                        <select name="urut" id="urut" data-autosubmit>
                            <option value="">Terbaru</option>
                            <option value="termurah" @selected(request('urut') === 'termurah')>Harga termurah</option>
                            <option value="termahal" @selected(request('urut') === 'termahal')>Harga termahal</option>
                            <option value="nama" @selected(request('urut') === 'nama')>Nama A–Z</option>
                            <option value="stok" @selected(request('urut') === 'stok')>Stok terbanyak</option>
                        </select>
                    </form>
                </div>
                <p class="updated-note mb-0"><i class="fa-solid fa-circle-check"></i> Data stok terakhir diperbarui {{ $stokTerakhir ? \Carbon\Carbon::parse($stokTerakhir)->diffForHumans() : '-' }}</p>

                @if($produk->isEmpty())
                    <div class="empty-state">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <h5>Produk tidak ditemukan</h5>
                        <p>Coba ubah kata kunci atau filter. Butuh bantuan? <a class="text-red fw-bold" href="https://wa.me/{{ pengaturan('whatsapp') }}">Tanya admin via WhatsApp</a></p>
                    </div>
                @else
                    <div class="row product-wrap">
                        @foreach($produk as $p)
                            <div class="col-md-4 col-6">
                                @include('partials.kartu-produk', ['produk' => $p, 'cocok' => $cocokUntuk && str_contains(strtolower($p->kompatibilitas), strtolower($cocokUntuk))])
                            </div>
                        @endforeach
                    </div>
                    {{ $produk->links() }}
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
