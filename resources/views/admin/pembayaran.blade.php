@extends('layouts.admin')
@section('title', 'Pembayaran')
@section('content')
<div class="hz-tabs mb-3">
    @foreach(['verifikasi' => 'Perlu verifikasi', 'menunggu' => 'Belum dibayar', 'lunas' => 'Lunas', 'gagal' => 'Gagal'] as $k => $v)
        <a href="{{ route('admin.pembayaran.index', ['tab' => $k]) }}" class="{{ $tab === $k ? 'active' : '' }}">{{ $v }}<span class="n">{{ $hitung[$k] }}</span></a>
    @endforeach
</div>
<div class="hz-card">
    <div class="hz-card-header"><div><h4 class="hz-card-title">Pembayaran (Simulasi)</h4><p class="hz-card-sub">Pelanggan menekan “Saya sudah transfer” → admin mencocokkan mutasi rekening lalu memverifikasi.</p></div>@include('partials.owner-readonly')</div>
    <div class="table-responsive">
    <table class="hz-table">
        <thead><tr><th>Untuk</th><th>Pelanggan</th><th>Metode</th><th class="text-end">Jumlah</th><th>Bukti</th><th>Status</th>@if(auth()->user()->isAdmin() && $tab === 'verifikasi')<th class="text-end">Verifikasi</th>@endif</tr></thead>
        <tbody>
        @forelse($pembayaran as $b)
            @php($u = $b->pesanan?->pengguna ?? $b->booking?->pengguna)
            <tr>
                <td>@if($b->pesanan)<a href="{{ route('admin.pesanan.show', $b->pesanan) }}">{{ $b->pesanan->nomor_pesanan }}</a><span class="sub">Pesanan</span>
                    @elseif($b->booking)<a href="{{ route('admin.booking.show', $b->booking) }}">{{ $b->booking->nomor_booking }}</a><span class="sub">Jasa booking</span>@endif</td>
                <td>{{ $b->pesanan?->nama_pembeli ?? $u?->name }}</td>
                <td class="fw-500">{{ ucwords(str_replace('_', ' ', $b->metode)) }}</td>
                <td class="text-end">{{ rupiah($b->jumlah) }}</td>
                <td>{{ $b->nomor_bukti ?? '-' }}<span class="sub">{{ $b->dibayar_pada ? tgl($b->dibayar_pada, 'd M H:i') : '' }}</span></td>
                <td>@include('partials.hz-badge', ['status' => $b->status, 'label' => label_status_bayar($b->status)])@if($b->verifikator)<span class="sub">oleh {{ $b->verifikator->name }}</span>@endif</td>
                @if(auth()->user()->isAdmin() && $tab === 'verifikasi')
                    <td class="text-end text-nowrap">
                        <form method="POST" action="{{ route('admin.pembayaran.verifikasi', $b) }}" class="d-inline">@csrf @method('PATCH')<input type="hidden" name="status" value="lunas"><button class="btn-hz btn-hz-green sm"><i class="fa-solid fa-check"></i> Lunas</button></form>
                        <form method="POST" action="{{ route('admin.pembayaran.verifikasi', $b) }}" class="d-inline" data-confirm="Tolak bukti pembayaran ini?">@csrf @method('PATCH')<input type="hidden" name="status" value="gagal"><button class="btn-hz-light sm text-hz-red">Tolak</button></form>
                    </td>
                @endif
            </tr>
        @empty
            <tr><td colspan="7"><div class="empty-hz"><i class="fa-solid fa-circle-check"></i><p>Tidak ada data.</p></div></td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    {{ $pembayaran->links() }}
</div>
@endsection
