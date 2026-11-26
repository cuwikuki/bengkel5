@extends('layouts.admin')
@section('title', $produk->exists ? 'Ubah Produk' : 'Tambah Produk')
@section('content')
<form method="POST" action="{{ $produk->exists ? route('admin.produk.update', $produk) : route('admin.produk.store') }}" enctype="multipart/form-data">
    @csrf @if($produk->exists) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-xl-8">
            <div class="hz-card">
                <h4 class="hz-card-title mb-3">Informasi Produk</h4>
                <div class="row g-3">
                    <div class="col-md-8"><label class="form-label-hz">Nama produk</label><input name="nama" class="form-control-hz" value="{{ old('nama', $produk->nama) }}" required></div>
                    <div class="col-md-4"><label class="form-label-hz">Merek</label><input name="merek" class="form-control-hz" value="{{ old('merek', $produk->merek) }}"></div>
                    <div class="col-md-6"><label class="form-label-hz">Kategori</label>
                        <select name="kategori_id" class="form-select-hz" required>
                            @foreach($kategori as $k)<option value="{{ $k->id }}" @selected(old('kategori_id', $produk->kategori_id) == $k->id)>{{ $k->nama }}</option>@endforeach
                        </select></div>
                    <div class="col-md-6"><label class="form-label-hz">Untuk kendaraan</label>
                        <select name="jenis_kendaraan" class="form-select-hz">
                            @foreach(['universal' => 'Universal (motor & mobil)', 'motor' => 'Motor', 'mobil' => 'Mobil'] as $k => $v)<option value="{{ $k }}" @selected(old('jenis_kendaraan', $produk->jenis_kendaraan) === $k)>{{ $v }}</option>@endforeach
                        </select></div>
                    <div class="col-12"><label class="form-label-hz">Deskripsi / fungsi produk</label><textarea name="deskripsi" class="form-control-hz" rows="3">{{ old('deskripsi', $produk->deskripsi) }}</textarea></div>
                    <div class="col-md-6"><label class="form-label-hz">Spesifikasi</label><textarea name="spesifikasi" class="form-control-hz" rows="6" placeholder="Satu baris satu spesifikasi, format Label: Nilai&#10;Daya: 25 Watt&#10;Warna: 6000K">{{ old('spesifikasi', $produk->spesifikasi) }}</textarea>
                        <div class="hz-help">Format <b>Label: Nilai</b> per baris — dipakai untuk tabel perbandingan produk.</div></div>
                    <div class="col-md-6"><label class="form-label-hz">Keunggulan</label><textarea name="keunggulan" class="form-control-hz" rows="6" placeholder="Satu baris satu keunggulan">{{ old('keunggulan', $produk->keunggulan) }}</textarea></div>
                    <div class="col-md-8"><label class="form-label-hz">Kompatibilitas kendaraan</label><input name="kompatibilitas" class="form-control-hz" value="{{ old('kompatibilitas', $produk->kompatibilitas) }}" placeholder="Honda Vario 160, Yamaha NMAX, Universal">
                        <div class="hz-help">Pisahkan dengan koma. Tulis <b>Universal</b> bila cocok untuk semua kendaraan.</div></div>
                    <div class="col-md-4"><label class="form-label-hz">Garansi</label><input name="garansi" class="form-control-hz" value="{{ old('garansi', $produk->garansi) }}" placeholder="1 tahun"></div>
                </div>
            </div>
            <div class="hz-card">
                <h4 class="hz-card-title mb-3">Foto Produk</h4>
                @if($produk->exists && $produk->gambar->isNotEmpty())
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        @foreach($produk->gambar as $g)
                            <div class="position-relative">
                                <img src="{{ $g->url }}" style="width:96px;height:96px;object-fit:cover;border-radius:14px" alt="">
                                @if($g->utama)<span class="hz-badge primary position-absolute" style="left:4px;bottom:4px;font-size:10px">Utama</span>@endif
                                <button form="hapusGambar{{ $g->id }}" class="hz-icon-action danger position-absolute" style="top:4px;right:4px;width:26px;height:26px"><i class="fa-solid fa-xmark"></i></button>
                            </div>
                        @endforeach
                    </div>
                @endif
                <input type="file" name="gambar[]" class="form-control-hz" accept="image/*" multiple>
                <div class="hz-help">Maks. 5 foto, masing-masing ≤ 2 MB. Foto pertama menjadi foto utama. Jika kosong, katalog menampilkan ilustrasi ikon kategori.</div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="hz-card">
                <h4 class="hz-card-title mb-3">Harga &amp; Stok</h4>
                <div class="mb-3"><label class="form-label-hz">Harga jual</label><input type="number" name="harga" class="form-control-hz" value="{{ old('harga', $produk->harga ? (int) $produk->harga : '') }}" min="0" step="500" required></div>
                <div class="mb-3"><label class="form-label-hz">Harga modal</label><input type="number" name="harga_modal" class="form-control-hz" value="{{ old('harga_modal', $produk->harga_modal ? (int) $produk->harga_modal : '') }}" min="0" step="500"></div>
                @if($produk->exists)
                    <div class="mb-3"><label class="form-label-hz">Stok saat ini</label>
                        <div class="form-control-hz bg-light">{{ $produk->stok }} unit</div>
                        <div class="hz-help">Stok hanya berubah lewat Barang Masuk, Kasir, Pesanan, atau Penyesuaian Stok agar riwayat tercatat.</div></div>
                @else
                    <div class="mb-3"><label class="form-label-hz">Stok awal</label><input type="number" name="stok" class="form-control-hz" value="{{ old('stok', 0) }}" min="0" required></div>
                @endif
                <div class="mb-3"><label class="form-label-hz">Ambang stok minimum</label><input type="number" name="stok_minimum" class="form-control-hz" value="{{ old('stok_minimum', $produk->stok_minimum) }}" min="0" required>
                    <div class="hz-help">Owner & admin mendapat peringatan bila stok ≤ angka ini.</div></div>
                <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" name="bisa_preorder" value="1" id="po" @checked(old('bisa_preorder', $produk->bisa_preorder))><label class="form-check-label fw-bold" for="po">Boleh pre-order saat stok habis</label></div>
                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="aktif" value="1" id="aktif" @checked(old('aktif', $produk->aktif))><label class="form-check-label fw-bold" for="aktif">Tampilkan di katalog</label></div>
            </div>
            <div class="d-flex gap-2">
                <button class="btn-hz flex-fill justify-content-center"><i class="fa-solid fa-floppy-disk"></i> Simpan</button>
                <a href="{{ route('admin.produk.index') }}" class="btn-hz-light">Batal</a>
            </div>
        </div>
    </div>
</form>
@if($produk->exists)
    @foreach($produk->gambar as $g)
        <form id="hapusGambar{{ $g->id }}" method="POST" action="{{ route('admin.produk.gambar.hapus', $g) }}" data-confirm="Hapus foto ini?">@csrf @method('DELETE')</form>
    @endforeach
@endif
@endsection
