@extends('layouts.admin')
@section('title', 'Laporan Penjualan')
@section('content')
<div class="hz-card no-print">
    <form class="d-flex flex-wrap gap-2 align-items-end">
        <div><label class="form-label-hz">Dari</label><input type="date" name="dari" value="{{ $dari->toDateString() }}" class="form-control-hz sm"></div>
        <div><label class="form-label-hz">Sampai</label><input type="date" name="sampai" value="{{ $sampai->toDateString() }}" class="form-control-hz sm"></div>
        <div><label class="form-label-hz">Sumber</label><select name="sumber" class="form-select-hz sm" style="width:150px"><option value="">Semua</option><option value="online" @selected(request('sumber') === 'online')>Online</option><option value="kasir" @selected(request('sumber') === 'kasir')>Kasir</option></select></div>
        <button class="btn-hz sm"><i class="fa-solid fa-filter"></i> Tampilkan</button>
        <div class="d-flex gap-1">
            <a class="btn-hz-light sm" href="{{ route('admin.laporan', ['dari' => today()->toDateString(), 'sampai' => today()->toDateString()]) }}">Hari ini</a>
            <a class="btn-hz-light sm" href="{{ route('admin.laporan', ['dari' => now()->subDays(6)->toDateString(), 'sampai' => today()->toDateString()]) }}">7 hari</a>
            <a class="btn-hz-light sm" href="{{ route('admin.laporan') }}">Bulan ini</a>
        </div>
        <button type="button" onclick="window.print()" class="btn-hz-light sm ms-auto"><i class="fa-solid fa-print"></i> Cetak</button>
    </form>
</div>
<h5 class="mb-3">Periode {{ tgl($dari, 'd M Y') }} – {{ tgl($sampai, 'd M Y') }}</h5>
<div class="row g-3 mb-3">
    @foreach([
        ['Omzet total', rupiah($ringkas['omzet']), 'fa-sack-dollar', 'grad'],
        ['Laba kotor produk', rupiah($ringkas['laba_kotor']), 'fa-arrow-trend-up', 'ok'],
        ['Pendapatan jasa', rupiah($ringkas['omzet_jasa']), 'fa-screwdriver-wrench', ''],
        ['Transaksi', $ringkas['transaksi'].' trx · '.$ringkas['barang_terjual'].' unit', 'fa-receipt', ''],
    ] as [$l, $v, $i, $c])
        <div class="col-xl-3 col-md-6"><div class="hz-stat"><div class="hz-stat-icon {{ $c }}"><i class="fa-solid {{ $i }}"></i></div><div><p>{{ $l }}</p><h4 style="font-size:20px">{{ $v }}</h4></div></div></div>
    @endforeach
</div>
<div class="row g-3">
    <div class="col-xl-8">
        <div class="hz-card h-100 mb-0">
            <div class="hz-card-header"><h4 class="hz-card-title">Penjualan Harian</h4><span class="small text-hz-gray">Online {{ rupiah($ringkas['online']) }} · Kasir {{ rupiah($ringkas['kasir']) }}</span></div>
            @include('partials.hz-chart', ['data' => $harian])
        </div>
    </div>
    <div class="col-xl-4">
        <div class="hz-card h-100 mb-0">
            <h4 class="hz-card-title mb-3">Per Kategori</h4>
            @php($maxK = max(1, $perKategori->max()))
            @foreach($perKategori as $nama => $nilai)
                <div class="mb-3"><div class="d-flex justify-content-between small"><b>{{ $nama }}</b><span>{{ rupiah($nilai) }}</span></div>
                    <div class="hz-progress mt-1"><span style="width: {{ $nilai / $maxK * 100 }}%"></span></div></div>
            @endforeach
        </div>
    </div>
    <div class="col-xl-6">
        <div class="hz-card h-100 mb-0">
            <h4 class="hz-card-title mb-3">10 Produk Terlaris</h4>
            <table class="hz-table compact">
                <thead><tr><th>#</th><th>Produk</th><th class="text-end">Qty</th><th class="text-end">Omzet</th></tr></thead>
                <tbody>@foreach($produkTerlaris as $i => $p)<tr><td>{{ $i + 1 }}</td><td>{{ $p['nama'] }}</td><td class="text-end">{{ $p['qty'] }}</td><td class="text-end">{{ rupiah($p['omzet']) }}</td></tr>@endforeach</tbody>
            </table>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="hz-card h-100 mb-0">
            <h4 class="hz-card-title mb-1">Rekap Stok Saat Ini</h4>
            <p class="hz-card-sub mb-3">{{ $stok['unit'] }} unit · nilai modal {{ rupiah($stok['nilai_modal']) }} · nilai jual {{ rupiah($stok['nilai_jual']) }}</p>
            <table class="hz-table compact">
                <thead><tr><th>Perlu restock</th><th>Kategori</th><th class="text-end">Stok</th><th class="text-end">Min</th></tr></thead>
                <tbody>@forelse($stok['menipis'] as $p)<tr><td>{{ $p->nama }}</td><td class="fw-500">{{ $p->kategori->nama }}</td><td class="text-end {{ $p->stok == 0 ? 'text-hz-red' : '' }}">{{ $p->stok }}</td><td class="text-end">{{ $p->stok_minimum }}</td></tr>@empty<tr><td colspan="4" class="text-hz-gray">Semua stok aman.</td></tr>@endforelse</tbody>
            </table>
        </div>
    </div>
</div>
<div class="hz-card mt-3">
    <h4 class="hz-card-title mb-3">Daftar Transaksi</h4>
    <div class="table-responsive">
    <table class="hz-table compact">
        <thead><tr><th>No.</th><th>Tanggal</th><th>Pembeli</th><th>Sumber</th><th class="text-end">Produk</th><th class="text-end">Jasa</th><th class="text-end">Ongkir</th><th class="text-end">Total</th></tr></thead>
        <tbody>
        @foreach($transaksi as $t)
            <tr><td><a href="{{ route('admin.pesanan.show', $t) }}">{{ $t->nomor_pesanan }}</a></td><td class="fw-500">{{ tgl($t->created_at, 'd M Y H:i') }}</td><td>{{ $t->nama_pembeli ?? $t->pengguna->name }}</td><td class="fw-500">{{ ucfirst($t->sumber) }}</td>
                <td class="text-end">{{ rupiah($t->subtotal_produk) }}</td><td class="text-end">{{ rupiah($t->subtotal_jasa) }}</td><td class="text-end">{{ rupiah($t->ongkir) }}</td><td class="text-end">{{ rupiah($t->total_bayar) }}</td></tr>
        @endforeach
        </tbody>
    </table>
    </div>
    <div class="no-print">{{ $transaksi->links() }}</div>
    <p class="hz-help mt-2">Laba kotor = penjualan produk − (jumlah × harga modal saat ini). Hanya transaksi berstatus lunas yang dihitung.</p>
</div>
@endsection
