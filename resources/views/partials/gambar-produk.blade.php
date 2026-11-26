{{-- Gambar produk; bila belum ada foto, tampilkan ilustrasi ikon kategori --}}
@php($kelas = $kelas ?? '')
@if($produk->url_gambar)
    <img src="{{ $produk->url_gambar }}" alt="{{ $produk->nama }}" class="img-cover {{ $kelas }}" loading="lazy">
@else
    <div class="img-ph {{ $kelas }}">
        <i class="{{ $produk->kategori?->ikon_kelas ?? 'fa-solid fa-box' }}"></i>
        @if(! str_contains($kelas, 'ph-sm'))<div class="img-ph-brand">{{ $produk->merek ?: 'Rifki Variasi' }}</div>@endif
    </div>
@endif
