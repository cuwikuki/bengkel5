@extends('layouts.admin')
@section('title', 'Pesanan')
@section('content')
<div class="hz-tabs mb-3">
    <a href="{{ route('admin.pesanan.index', request()->except(['status', 'page'])) }}" class="{{ ! request('status') ? 'active' : '' }}">Semua<span class="n">{{ $hitung->sum() }}</span></a>
    @foreach(\App\Models\Pesanan::STATUS as $k => $v)
        <a href="{{ route('admin.pesanan.index', array_merge(request()->except('page'), ['status' => $k])) }}" class="{{ request('status') === $k ? 'active' : '' }}">{{ $v }}<span class="n">{{ $hitung[$k] ?? 0 }}</span></a>
    @endforeach
</div>
<div class="hz-card">
    <div class="hz-card-header">
        <form class="d-flex flex-wrap gap-2 align-items-center">
            @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
            <input name="q" value="{{ request('q') }}" class="form-control-hz sm" placeholder="No. pesanan / nama" style="width:200px">
            <select name="sumber" class="form-select-hz sm" style="width:140px" data-autosubmit><option value="">Semua sumber</option><option value="online" @selected(request('sumber') === 'online')>Online</option><option value="kasir" @selected(request('sumber') === 'kasir')>Kasir</option></select>
            <input type="date" name="dari" value="{{ request('dari') }}" class="form-control-hz sm" style="width:150px">
            <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control-hz sm" style="width:150px">
            <button class="btn-hz sm"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
        @include('partials.owner-readonly')
    </div>
    <div class="table-responsive">
    <table class="hz-table">
        <thead><tr><th>No. Pesanan</th><th>Pembeli</th><th>Barang</th><th>Pengiriman</th><th class="text-end">Total</th><th>Bayar</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse($pesanan as $p)
            <tr>
                <td><a href="{{ route('admin.pesanan.show', $p) }}">{{ $p->nomor_pesanan }}</a><span class="sub">{{ tgl($p->created_at, 'd M Y H:i') }}</span></td>
                <td>{{ $p->nama_pembeli ?? $p->pengguna->name }}<span class="sub">{{ $p->sumber === 'kasir' ? 'Kasir toko' : 'Online' }}</span></td>
                <td class="fw-500 small" style="max-width:240px">{{ \Illuminate\Support\Str::limit($p->item->map(fn($i) => $i->jumlah.'× '.$i->nama_produk)->implode(', '), 70) }}</td>
                <td class="fw-500 small">{{ $p->metode_pemasangan === 'jasa_montir' ? 'Pasang di bengkel' : $p->label_pengiriman }}@if($p->nomor_resi)<span class="sub">{{ $p->nomor_resi }}</span>@endif</td>
                <td class="text-end">{{ rupiah($p->total_bayar) }}</td>
                <td>@include('partials.hz-badge', ['status' => $p->status_pembayaran, 'label' => label_status_bayar($p->status_pembayaran)])
                    @if($p->pembayaran?->dibayar_pada && $p->status_pembayaran === 'menunggu')<span class="sub text-warning">bukti masuk</span>@endif</td>
                <td>@include('partials.hz-badge', ['status' => $p->status, 'label' => $p->label_status])</td>
                <td class="text-end"><a href="{{ route('admin.pesanan.show', $p) }}" class="hz-icon-action"><i class="fa-solid fa-arrow-right"></i></a></td>
            </tr>
        @empty
            <tr><td colspan="8"><div class="empty-hz"><i class="fa-solid fa-inbox"></i><p>Tidak ada pesanan.</p></div></td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    {{ $pesanan->links() }}
</div>
@endsection
