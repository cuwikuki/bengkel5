<div class="hz-thumb">
    @if($produk->url_gambar)<img src="{{ $produk->url_gambar }}" alt="">@else<i class="{{ $produk->kategori?->ikon_kelas ?? 'fa-solid fa-box' }}"></i>@endif
</div>
