@extends('layouts.admin')
@section('title', 'Booking Pemasangan')
@section('content')
<div class="hz-tabs mb-3">
    <a href="{{ route('admin.booking.index') }}" class="{{ ! request('status') ? 'active' : '' }}">Semua<span class="n">{{ $hitung->sum() }}</span></a>
    <a href="{{ route('admin.booking.index', ['status' => 'baru']) }}" class="{{ request('status') === 'baru' ? 'active' : '' }}">Perlu konfirmasi<span class="n">{{ ($hitung['diajukan'] ?? 0) + ($hitung['menunggu_konfirmasi'] ?? 0) }}</span></a>
    @foreach(['dikonfirmasi', 'menunggu_pengerjaan', 'sedang_dikerjakan', 'pengecekan', 'selesai', 'dibatalkan', 'ditolak'] as $s)
        <a href="{{ route('admin.booking.index', ['status' => $s]) }}" class="{{ request('status') === $s ? 'active' : '' }}">{{ \App\Models\Booking::STATUS[$s] }}<span class="n">{{ $hitung[$s] ?? 0 }}</span></a>
    @endforeach
</div>
<div class="hz-card">
    <div class="hz-card-header">
        <form class="d-flex flex-wrap gap-2">
            @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
            <input name="q" value="{{ request('q') }}" class="form-control-hz sm" placeholder="No. booking / pelanggan" style="width:200px">
            <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="form-control-hz sm" style="width:160px">
            <select name="montir" class="form-select-hz sm" style="width:170px"><option value="">Semua montir</option>@foreach($montir as $m)<option value="{{ $m->id }}" @selected(request('montir') == $m->id)>{{ $m->nama }}</option>@endforeach</select>
            <button class="btn-hz sm"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
        <a href="{{ route('admin.antrean') }}" class="btn-hz-light"><i class="fa-solid fa-list-check"></i> Papan Antrean</a>
    </div>
    <div class="table-responsive">
    <table class="hz-table">
        <thead><tr><th>No. Booking</th><th>Jadwal</th><th>Pelanggan &amp; Kendaraan</th><th>Jasa</th><th>Montir</th><th class="text-end">Biaya</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse($booking as $b)
            <tr>
                <td><a href="{{ route('admin.booking.show', $b) }}">{{ $b->nomor_booking }}</a><span class="sub">{{ $b->jenis === 'mandiri' ? 'Booking jasa' : 'Bersama pesanan' }}</span></td>
                <td class="text-nowrap">{{ tgl($b->jadwal_mulai, 'd M Y') }}<span class="sub">{{ $b->jadwal_mulai->format('H:i') }}–{{ $b->jadwal_selesai->format('H:i') }}</span></td>
                <td>{{ $b->pengguna->name }}<span class="sub">{{ $b->kendaraan?->label ?? '-' }}</span></td>
                <td class="fw-500 small" style="max-width:220px">{{ $b->jasa->pluck('nama_jasa')->implode(', ') }}</td>
                <td>{{ $b->montir?->nama ?? '—' }}</td>
                <td class="text-end">{{ $b->perlu_konfirmasi_harga ? 'Perlu harga' : rupiah($b->total_harga_jasa) }}</td>
                <td>@include('partials.hz-badge', ['status' => $b->status, 'label' => $b->label_status])</td>
                <td class="text-end"><a href="{{ route('admin.booking.show', $b) }}" class="hz-icon-action"><i class="fa-solid fa-arrow-right"></i></a></td>
            </tr>
        @empty
            <tr><td colspan="8"><div class="empty-hz"><i class="fa-solid fa-calendar-xmark"></i><p>Tidak ada booking.</p></div></td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    {{ $booking->links() }}
</div>
@endsection
