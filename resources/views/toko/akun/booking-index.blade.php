@extends('toko.akun._layout')
@section('title', 'Booking Pemasangan')
@section('akun')
<div class="el-card">
    <h3 class="el-card-title">Booking Pemasangan
        <a href="{{ route('booking.create') }}" class="primary-btn btn-sm-el"><i class="fa-solid fa-plus"></i> Booking Baru</a>
    </h3>
    @forelse($booking as $b)
        <div class="border p-3 mb-3">
            <div class="d-flex flex-wrap justify-content-between gap-2 mb-1">
                <div><a href="{{ route('akun.booking.show', $b->nomor_booking) }}" class="fw-bold">{{ $b->nomor_booking }}</a>
                    <span class="badge-el secondary ms-1">{{ $b->jenis === 'mandiri' ? 'Booking jasa' : 'Bersama pesanan' }}</span></div>
                @include('partials.badge', ['status' => $b->status, 'label' => $b->label_status])
            </div>
            <div class="small mb-1"><i class="fa-regular fa-calendar text-red"></i> {{ tgl($b->jadwal_mulai, 'l, d M Y · H:i') }} – {{ tgl($b->jadwal_selesai, 'H:i') }}
                · <i class="fa-solid fa-user-gear text-red"></i> {{ $b->montir?->nama ?? 'Ditentukan admin' }}
                · <i class="fa-solid fa-car-side text-red"></i> {{ $b->kendaraan?->label ?? '-' }}</div>
            <div class="small text-muted-el d-flex justify-content-between flex-wrap gap-2">
                <span>{{ $b->jasa->pluck('nama_jasa')->implode(', ') }}</span>
                <a href="{{ route('akun.booking.show', $b->nomor_booking) }}" class="outline-btn" style="padding:6px 16px">Pantau</a>
            </div>
        </div>
    @empty
        <div class="empty-state"><i class="fa-solid fa-calendar-xmark"></i><p>Belum ada booking.</p><a href="{{ route('booking.create') }}" class="primary-btn">Booking Pemasangan</a></div>
    @endforelse
    {{ $booking->links() }}
</div>
@endsection
