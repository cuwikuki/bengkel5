@extends('layouts.toko')
@section('title', 'Keranjang')
@section('breadcrumb', 'Keranjang Belanja')
@section('breadcrumb-items')<li class="active">Keranjang</li>@endsection

@section('content')
<div class="section pt-4">
    <div class="container">
        @if($item->isEmpty())
            <div class="empty-state">
                <i class="fa-solid fa-cart-shopping"></i>
                <h5>Keranjang Anda masih kosong</h5>
                <p>Yuk cari variasi yang cocok untuk kendaraanmu.</p>
                <a href="{{ route('produk.index') }}" class="primary-btn">Mulai Belanja</a>
            </div>
        @else
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="el-card">
                    <h3 class="el-card-title">Item di keranjang <span class="small text-muted-el">{{ $item->sum('jumlah') }} barang</span></h3>
                    <div class="table-responsive">
                    <table class="cart-table">
                        <thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th class="text-end">Subtotal</th><th></th></tr></thead>
                        <tbody>
                        @foreach($item as $i)
                            <tr>
                                <td>
                                    <div class="d-flex gap-3 align-items-center">
                                        <div class="cart-thumb">@include('partials.gambar-produk', ['produk' => $i->produk, 'kelas' => 'ph-sm'])</div>
                                        <div>
                                            <a href="{{ route('produk.show', $i->produk->slug) }}" class="fw-bold text-uppercase small">{{ $i->produk->nama }}</a>
                                            <div><span class="stok-badge stok-{{ $i->produk->status_stok }}">{{ $i->produk->label_stok }} · sisa {{ $i->produk->stok }}</span></div>
                                            @if($i->jumlah > $i->produk->stok && $i->produk->bisa_preorder)
                                                <small class="text-primary">{{ $i->jumlah - max(0, $i->produk->stok) }} unit akan menjadi pre-order</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="text-nowrap">{{ rupiah($i->produk->harga) }}</td>
                                <td>
                                    <form method="POST" action="{{ route('keranjang.update', $i) }}">@csrf @method('PATCH')
                                        <div class="input-number">
                                            <button type="button" data-qty="-1">−</button>
                                            <input type="number" name="jumlah" value="{{ $i->jumlah }}" min="1" max="{{ $i->produk->bisa_preorder ? 99 : $i->produk->stok }}" data-autosubmit>
                                            <button type="button" data-qty="1">+</button>
                                        </div>
                                    </form>
                                </td>
                                <td class="text-end fw-bold text-nowrap">{{ rupiah($i->jumlah * $i->produk->harga) }}</td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('keranjang.destroy', $i) }}">@csrf @method('DELETE')
                                        <button class="btn btn-sm btn-link text-red" aria-label="Hapus"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    </div>
                </div>
                <a href="{{ route('produk.index') }}" class="outline-btn"><i class="fa-solid fa-arrow-left"></i> Lanjut Belanja</a>
            </div>
            <div class="col-lg-4">
                <div class="order-summary">
                    <h3 class="text-uppercase" style="font-size:16px">Ringkasan</h3>
                    <div class="order-col"><span>Subtotal produk</span><b>{{ rupiah($total) }}</b></div>
                    <div class="order-col"><span>Jasa pemasangan</span><span class="text-muted-el">dipilih saat checkout</span></div>
                    <div class="order-col"><span>Ongkir</span><span class="text-muted-el">dipilih saat checkout</span></div>
                    <hr>
                    <div class="order-col"><b class="text-uppercase">Total</b><span class="order-total">{{ rupiah($total) }}</span></div>
                    <a href="{{ route('checkout.index') }}" class="primary-btn w-100 mt-3">Checkout <i class="fa-solid fa-arrow-right"></i></a>
                    <p class="small text-muted-el mt-3 mb-0"><i class="fa-solid fa-shield-halved text-red"></i> Stok akan langsung diamankan untuk Anda begitu pesanan dibuat.</p>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
