@extends('layouts.admin')
@section('title', 'Detail Barang Masuk')
@section('content')
<div class="row g-3">
    <div class="col-xl-4">
        <div class="hz-card">
            <h4 class="hz-card-title mb-3">{{ $penerimaan->nomor_nota ?: 'Penerimaan #'.$penerimaan->id }}</h4>
            <table class="hz-table compact">
                <tr><td class="text-hz-gray">Pemasok</td><td>{{ $penerimaan->pemasok->nama }}</td></tr>
                <tr><td class="text-hz-gray">Tanggal terima</td><td>{{ tgl($penerimaan->tanggal_terima, 'd F Y') }}</td></tr>
                <tr><td class="text-hz-gray">Dicatat oleh</td><td>{{ $penerimaan->pembuat?->name ?? '-' }}</td></tr>
                <tr><td class="text-hz-gray">Dicatat pada</td><td>{{ tgl($penerimaan->created_at, 'd M Y H:i') }}</td></tr>
                <tr><td class="text-hz-gray">Catatan</td><td class="fw-500">{{ $penerimaan->catatan ?: '-' }}</td></tr>
            </table>
            <a href="{{ route('admin.penerimaan.index') }}" class="btn-hz-light sm mt-3"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
        </div>
    </div>
    <div class="col-xl-8">
        <div class="hz-card">
            <h4 class="hz-card-title mb-3">Rincian Barang</h4>
            <table class="hz-table">
                <thead><tr><th>Produk</th><th class="text-center">Jumlah</th><th class="text-end">Harga modal</th><th class="text-end">Subtotal</th><th>Pemeriksaan</th></tr></thead>
                <tbody>
                @foreach($penerimaan->detail as $d)
                    <tr><td>{{ $d->produk->nama }}</td><td class="text-center text-hz-green">+{{ $d->jumlah }}</td><td class="text-end">{{ rupiah($d->harga_modal) }}</td><td class="text-end">{{ rupiah($d->harga_modal * $d->jumlah) }}</td><td class="fw-500">{{ $d->catatan_pemeriksaan }}</td></tr>
                @endforeach
                <tr><td colspan="3" class="text-end">Total nilai barang</td><td class="text-end text-brand">{{ rupiah($penerimaan->detail->sum(fn($d) => $d->harga_modal * $d->jumlah)) }}</td><td></td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
