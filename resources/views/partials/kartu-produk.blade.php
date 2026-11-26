<div class="product">
    <a href="{{ route('produk.show', $produk->slug) }}" class="product-img">
        @include('partials.gambar-produk', ['produk' => $produk])
        <div class="product-label">
            @if($produk->created_at && $produk->created_at->gt(now()->subDays(14)))<span class="new">Baru</span>@endif
            @if($produk->status_stok === 'preorder')<span class="dark">Pre-Order</span>@endif
            @if($produk->status_stok === 'habis')<span class="sale">Habis</span>@endif
            @if(! empty($cocok))<span class="new"><i class="fa-solid fa-check"></i> Cocok</span>@endif
        </div>
    </a>
    <div class="product-body">
        <p class="product-category">{{ $produk->kategori?->nama }} · {{ $produk->label_jenis }}</p>
        <h3 class="product-name"><a href="{{ route('produk.show', $produk->slug) }}">{{ $produk->nama }}</a></h3>
        <h4 class="product-price">{{ rupiah($produk->harga) }}</h4>
        <div class="product-meta">
            <span class="stok-badge stok-{{ $produk->status_stok }}">{{ $produk->label_stok }}@if($produk->stok > 0) · {{ $produk->stok }} unit @endif</span>
        </div>
        <div class="product-btns">
            <form method="POST" action="{{ route('bandingkan.tambah', $produk) }}">@csrf
                <button type="submit" aria-label="Bandingkan"><i class="fa-solid fa-code-compare"></i><span class="tooltipp">bandingkan</span></button>
            </form>
            <a href="{{ route('produk.show', $produk->slug) }}" aria-label="Lihat detail"><i class="fa-solid fa-eye"></i><span class="tooltipp">lihat detail</span></a>
            <a href="{{ route('booking.create', ['produk' => $produk->id]) }}" aria-label="Booking pemasangan"><i class="fa-solid fa-screwdriver-wrench"></i><span class="tooltipp">booking pasang</span></a>
        </div>
    </div>
    <div class="add-to-cart">
        <form method="POST" action="{{ route('keranjang.store') }}">@csrf
            <input type="hidden" name="produk_id" value="{{ $produk->id }}">
            <button class="add-to-cart-btn" @disabled($produk->status_stok === 'habis')>
                <i class="fa-solid fa-cart-shopping"></i> {{ $produk->status_stok === 'preorder' ? 'Pre-Order' : 'Tambah ke Keranjang' }}
            </button>
        </form>
    </div>
</div>
