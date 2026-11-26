@extends('layouts.toko')
@section('title', 'Bandingkan Produk')
@section('breadcrumb', 'Bandingkan Produk')
@section('breadcrumb-items')<li class="active">Bandingkan</li>@endsection

@section('content')
<div class="section pt-4">
    <div class="container">
        @if($produk->isEmpty())
            <div class="empty-state">
                <i class="fa-solid fa-code-compare"></i>
                <h5>Belum ada produk untuk dibandingkan</h5>
                <p>Klik ikon <i class="fa-solid fa-code-compare"></i> pada kartu produk (maksimal 3 produk) untuk membandingkan spesifikasi, kualitas, dan harga.</p>
                <a href="{{ route('produk.index') }}" class="primary-btn">Jelajahi Katalog</a>
            </div>
        @else
            <p class="text-muted-el">Bandingkan spesifikasi, keunggulan, kompatibilitas, dan harga secara berdampingan. Harga termurah ditandai <span class="badge-el success">termurah</span>.</p>
            <div class="table-responsive">
                <table class="compare-table">
                    <tr>
                        <th>Produk</th>
                        @foreach($produk as $p)
                            <td style="min-width:240px">
                                <div class="position-relative">
                                    <form method="POST" action="{{ route('bandingkan.hapus', $p) }}" class="position-absolute end-0 top-0" style="z-index:3">@csrf @method('DELETE')
                                        <button class="btn btn-sm btn-light rounded-circle" title="Hapus"><i class="fa-solid fa-xmark"></i></button>
                                    </form>
                                    <div style="max-width:180px">@include('partials.gambar-produk', ['produk' => $p])</div>
                                    <h6 class="text-uppercase mt-2"><a href="{{ route('produk.show', $p->slug) }}">{{ $p->nama }}</a></h6>
                                </div>
                            </td>
                        @endforeach
                        @for($i = $produk->count(); $i < 3; $i++)
                            <td class="text-center align-middle" style="min-width:200px"><a href="{{ route('produk.index') }}" class="text-muted-el"><i class="fa-solid fa-plus fa-2x d-block mb-2"></i>Tambah produk</a></td>
                        @endfor
                    </tr>
                    <tr><th>Harga</th>@foreach($produk as $p)<td><span class="text-red fw-bold fs-5">{{ rupiah($p->harga) }}</span> @if($produk->count() > 1 && $p->harga == $termurah)<span class="badge-el success">termurah</span>@endif</td>@endforeach @for($i = $produk->count(); $i < 3; $i++)<td></td>@endfor</tr>
                    <tr><th>Ketersediaan</th>@foreach($produk as $p)<td><span class="stok-badge stok-{{ $p->status_stok }}">{{ $p->label_stok }}</span><div class="small text-muted-el">{{ $p->stok }} unit</div></td>@endforeach @for($i = $produk->count(); $i < 3; $i++)<td></td>@endfor</tr>
                    <tr><th>Kategori</th>@foreach($produk as $p)<td>{{ $p->kategori->nama }}</td>@endforeach @for($i = $produk->count(); $i < 3; $i++)<td></td>@endfor</tr>
                    <tr><th>Merek</th>@foreach($produk as $p)<td>{{ $p->merek ?: '-' }}</td>@endforeach @for($i = $produk->count(); $i < 3; $i++)<td></td>@endfor</tr>
                    <tr><th>Jenis kendaraan</th>@foreach($produk as $p)<td>{{ $p->label_jenis }}</td>@endforeach @for($i = $produk->count(); $i < 3; $i++)<td></td>@endfor</tr>
                    @foreach($labelSpek as $label)
                        <tr><th>{{ $label }}</th>
                            @foreach($produk as $p)<td>{{ collect($p->daftar_spesifikasi)->firstWhere('label', $label)['nilai'] ?? '—' }}</td>@endforeach
                            @for($i = $produk->count(); $i < 3; $i++)<td></td>@endfor
                        </tr>
                    @endforeach
                    <tr><th>Keunggulan</th>@foreach($produk as $p)<td><ul class="check-list small">@foreach($p->daftar_keunggulan as $k)<li>{{ $k }}</li>@endforeach</ul></td>@endforeach @for($i = $produk->count(); $i < 3; $i++)<td></td>@endfor</tr>
                    <tr><th>Cocok untuk</th>@foreach($produk as $p)<td>@foreach($p->daftar_kompatibilitas as $c)<span class="compat-tag">{{ $c }}</span>@endforeach</td>@endforeach @for($i = $produk->count(); $i < 3; $i++)<td></td>@endfor</tr>
                    <tr><th>Garansi</th>@foreach($produk as $p)<td>{{ $p->garansi ?: '-' }}</td>@endforeach @for($i = $produk->count(); $i < 3; $i++)<td></td>@endfor</tr>
                    <tr><th></th>
                        @foreach($produk as $p)
                            <td>
                                <form method="POST" action="{{ route('keranjang.store') }}">@csrf
                                    <input type="hidden" name="produk_id" value="{{ $p->id }}">
                                    <button class="primary-btn btn-sm-el w-100" @disabled($p->status_stok === 'habis')><i class="fa-solid fa-cart-shopping"></i> Keranjang</button>
                                </form>
                            </td>
                        @endforeach
                        @for($i = $produk->count(); $i < 3; $i++)<td></td>@endfor
                    </tr>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
