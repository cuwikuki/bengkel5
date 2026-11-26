@extends('layouts.admin')
@section('title', 'Mutasi Stok')
@section('content')
<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="hz-stat"><div class="hz-stat-icon ok"><i class="fa-solid fa-arrow-down"></i></div><div><p>Total masuk (filter)</p><h4>+{{ $ringkas['masuk'] }}</h4></div></div></div>
    <div class="col-md-4"><div class="hz-stat"><div class="hz-stat-icon danger"><i class="fa-solid fa-arrow-up"></i></div><div><p>Total keluar (filter)</p><h4>-{{ $ringkas['keluar'] }}</h4></div></div></div>
    <div class="col-md-4"><div class="hz-stat"><div class="hz-stat-icon"><i class="fa-solid fa-scale-balanced"></i></div><div><p>Selisih</p><h4>{{ $ringkas['masuk'] - $ringkas['keluar'] }}</h4></div></div></div>
</div>
<div class="hz-card">
    <div class="hz-card-header">
        <form class="d-flex flex-wrap gap-2 align-items-center">
            <select name="produk" class="form-select-hz sm" style="width:240px"><option value="">Semua produk</option>@foreach($produk as $p)<option value="{{ $p->id }}" @selected(request('produk') == $p->id)>{{ $p->nama }}</option>@endforeach</select>
            <select name="tipe" class="form-select-hz sm" style="width:150px"><option value="">Semua tipe</option>@foreach(['masuk' => 'Barang masuk', 'keluar' => 'Penjualan kasir', 'pesanan' => 'Pesanan online', 'pembatalan' => 'Pembatalan', 'penyesuaian' => 'Penyesuaian'] as $k => $v)<option value="{{ $k }}" @selected(request('tipe') === $k)>{{ $v }}</option>@endforeach</select>
            <input type="date" name="dari" value="{{ request('dari') }}" class="form-control-hz sm" style="width:150px">
            <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control-hz sm" style="width:150px">
            <button class="btn-hz sm"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
            <a href="{{ route('admin.stok.index') }}" class="btn-hz-light sm">Reset</a>
        </form>
        @if(auth()->user()->isAdmin())<button class="btn-hz-light" data-bs-toggle="modal" data-bs-target="#penyesuaian"><i class="fa-solid fa-sliders"></i> Penyesuaian Stok</button>@endif
    </div>
    <div class="table-responsive">
    <table class="hz-table">
        <thead><tr><th>Waktu</th><th>Produk</th><th>Tipe</th><th class="text-end">Jumlah</th><th class="text-center">Stok</th><th>Referensi / Keterangan</th><th>Oleh</th></tr></thead>
        <tbody>
        @forelse($mutasi as $m)
            <tr>
                <td class="text-nowrap">{{ tgl($m->created_at, 'd M Y') }}<span class="sub">{{ $m->created_at->format('H:i') }}</span></td>
                <td><a href="{{ route('admin.produk.show', $m->produk_id) }}" class="text-hz-navy">{{ $m->produk?->nama }}</a></td>
                <td><span class="hz-badge {{ $m->jumlah > 0 ? 'success' : 'danger' }}">{{ ucfirst($m->tipe) }}</span></td>
                <td class="text-end {{ $m->jumlah > 0 ? 'text-hz-green' : 'text-hz-red' }}">{{ $m->jumlah > 0 ? '+' : '' }}{{ $m->jumlah }}</td>
                <td class="text-center fw-500 text-nowrap">{{ $m->stok_sebelum }} → <b>{{ $m->stok_sesudah }}</b></td>
                <td class="fw-500 small">
                    @if($m->referensi instanceof \App\Models\Pesanan)<a href="{{ route('admin.pesanan.show', $m->referensi) }}">{{ $m->referensi->nomor_pesanan }}</a>
                    @elseif($m->referensi instanceof \App\Models\PenerimaanBarang)<a href="{{ route('admin.penerimaan.show', $m->referensi) }}">{{ $m->referensi->nomor_nota ?: 'Penerimaan #'.$m->referensi->id }}</a>
                    @else {{ $m->catatan }} @endif
                </td>
                <td class="fw-500 small">{{ $m->pembuat?->name ?? 'Pelanggan/Sistem' }}</td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-hz-gray py-4">Tidak ada mutasi sesuai filter.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    {{ $mutasi->links() }}
</div>
@if(auth()->user()->isAdmin())
<div class="modal fade" id="penyesuaian" tabindex="-1"><div class="modal-dialog"><div class="modal-content rounded-4 border-0">
    <form method="POST" action="{{ route('admin.stok.penyesuaian') }}">@csrf
        <div class="modal-header border-0"><h5 class="modal-title">Penyesuaian Stok (Stock Opname)</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <div class="mb-2"><label class="form-label-hz">Produk</label><select name="produk_id" class="form-select-hz" required>@foreach($produk as $p)<option value="{{ $p->id }}">{{ $p->nama }} (sistem: {{ $p->stok }})</option>@endforeach</select></div>
            <div class="mb-2"><label class="form-label-hz">Stok fisik</label><input type="number" name="stok_fisik" class="form-control-hz" min="0" required></div>
            <div class="mb-2"><label class="form-label-hz">Alasan</label><input name="catatan" class="form-control-hz" placeholder="Stock opname / barang rusak / hilang" required></div>
        </div>
        <div class="modal-footer border-0"><button class="btn-hz">Simpan</button></div>
    </form>
</div></div></div>
@endif
@endsection
