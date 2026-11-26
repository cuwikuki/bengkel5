@extends('layouts.admin')
@section('title', 'Detail Produk')
@section('content')
<div class="row g-3">
    <div class="col-xl-4">
        <div class="hz-card text-center">
            <div class="mx-auto mb-3" style="width:180px;height:180px;border-radius:20px;overflow:hidden;background:var(--hz-bg);display:flex;align-items:center;justify-content:center">
                @if($produk->url_gambar)<img src="{{ $produk->url_gambar }}" style="width:100%;height:100%;object-fit:cover" alt="">@else<i class="{{ $produk->kategori->ikon_kelas }} fa-5x text-brand"></i>@endif
            </div>
            <h4 class="mb-1">{{ $produk->nama }}</h4>
            <p class="text-hz-gray mb-2">{{ $produk->merek }} · {{ $produk->kategori->nama }} · {{ $produk->label_jenis }}</p>
            @include('partials.hz-badge', ['status' => $produk->status_stok, 'label' => $produk->label_stok])
            <div class="row g-2 mt-3">
                <div class="col-4"><div class="p-2 rounded-4" style="background:var(--hz-bg)"><b class="d-block fs-5">{{ $produk->stok }}</b><small class="text-hz-gray">Stok</small></div></div>
                <div class="col-4"><div class="p-2 rounded-4" style="background:var(--hz-bg)"><b class="d-block fs-5">{{ $produk->stok_minimum }}</b><small class="text-hz-gray">Minimum</small></div></div>
                <div class="col-4"><div class="p-2 rounded-4" style="background:var(--hz-bg)"><b class="d-block fs-5">{{ $terjual30 }}</b><small class="text-hz-gray">Terjual 30h</small></div></div>
            </div>
            <table class="hz-table compact mt-3 text-start">
                <tr><td class="text-hz-gray">Harga jual</td><td class="text-end">{{ rupiah($produk->harga) }}</td></tr>
                <tr><td class="text-hz-gray">Harga modal</td><td class="text-end">{{ rupiah($produk->harga_modal) }}</td></tr>
                <tr><td class="text-hz-gray">Margin</td><td class="text-end text-hz-green">{{ rupiah($produk->harga - $produk->harga_modal) }}</td></tr>
                <tr><td class="text-hz-gray">Stok diperbarui</td><td class="text-end">{{ $produk->stok_diperbarui_pada?->diffForHumans() ?? '-' }}</td></tr>
            </table>
            <div class="d-flex gap-2 mt-3 justify-content-center">
                <a href="{{ route('produk.show', $produk->slug) }}" target="_blank" class="btn-hz-light sm"><i class="fa-solid fa-store"></i> Lihat di toko</a>
                @if(auth()->user()->isAdmin())<a href="{{ route('admin.produk.edit', $produk) }}" class="btn-hz sm"><i class="fa-solid fa-pen"></i> Ubah</a>@endif
            </div>
        </div>
        @if(auth()->user()->isAdmin())
        <div class="hz-card">
            <h4 class="hz-card-title mb-1">Penyesuaian Stok</h4>
            <p class="hz-card-sub mb-3">Gunakan saat stock opname bila stok fisik berbeda dengan sistem.</p>
            <form method="POST" action="{{ route('admin.stok.penyesuaian') }}">@csrf
                <input type="hidden" name="produk_id" value="{{ $produk->id }}">
                <div class="mb-2"><label class="form-label-hz">Stok fisik</label><input type="number" name="stok_fisik" min="0" class="form-control-hz" value="{{ $produk->stok }}"></div>
                <div class="mb-3"><label class="form-label-hz">Alasan</label><input name="catatan" class="form-control-hz" placeholder="mis. Stock opname, barang rusak"></div>
                <button class="btn-hz w-100 justify-content-center">Simpan Penyesuaian</button>
            </form>
        </div>
        @endif
    </div>
    <div class="col-xl-8">
        <div class="hz-card">
            <div class="hz-card-header"><h4 class="hz-card-title">Riwayat Mutasi Stok</h4><a href="{{ route('admin.stok.index', ['produk' => $produk->id]) }}" class="small fw-bold">Filter lanjutan</a></div>
            <div class="table-responsive">
            <table class="hz-table">
                <thead><tr><th>Waktu</th><th>Tipe</th><th class="text-end">Jumlah</th><th class="text-end">Stok</th><th>Keterangan</th></tr></thead>
                <tbody>
                @foreach($mutasi as $m)
                    <tr>
                        <td class="text-nowrap">{{ tgl($m->created_at, 'd M Y H:i') }}<span class="sub">{{ $m->pembuat?->name ?? 'Sistem/Pelanggan' }}</span></td>
                        <td><span class="hz-badge {{ $m->jumlah > 0 ? 'success' : 'danger' }}">{{ ucfirst($m->tipe) }}</span></td>
                        <td class="text-end {{ $m->jumlah > 0 ? 'text-hz-green' : 'text-hz-red' }}">{{ $m->jumlah > 0 ? '+' : '' }}{{ $m->jumlah }}</td>
                        <td class="text-end fw-500">{{ $m->stok_sebelum }} → <b>{{ $m->stok_sesudah }}</b></td>
                        <td class="fw-500 small">{{ $m->catatan }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            </div>
            {{ $mutasi->links() }}
        </div>
        <div class="hz-card">
            <h4 class="hz-card-title mb-3">Informasi Katalog</h4>
            <p class="fw-500">{{ $produk->deskripsi }}</p>
            <div class="row">
                <div class="col-md-6"><b>Spesifikasi</b>
                    <table class="hz-table compact">@foreach($produk->daftar_spesifikasi as $s)<tr><td class="text-hz-gray">{{ $s['label'] }}</td><td>{{ $s['nilai'] }}</td></tr>@endforeach</table></div>
                <div class="col-md-6"><b>Keunggulan</b><ul class="fw-500">@foreach($produk->daftar_keunggulan as $k)<li>{{ $k }}</li>@endforeach</ul>
                    <b>Kompatibilitas</b><div class="d-flex flex-wrap gap-1 mt-1">@foreach($produk->daftar_kompatibilitas as $c)<span class="hz-badge secondary">{{ $c }}</span>@endforeach</div></div>
            </div>
        </div>
    </div>
</div>
@endsection
