@extends('layouts.toko')
@section('title', 'Lacak Status')
@section('breadcrumb', 'Lacak Pesanan & Booking')
@section('breadcrumb-items')<li class="active">Lacak Status</li>@endsection

@section('content')
<div class="section pt-4">
    <div class="container" style="max-width:820px">
        <form method="GET" class="d-flex mb-4">
            <input name="nomor" class="input-el" value="{{ $nomor }}" placeholder="Nomor pesanan (RV-...) atau booking (BK-...)" style="height:46px">
            <button class="primary-btn" style="border-radius:0 40px 40px 0">Lacak</button>
        </form>

        @if($nomor && ! $pesanan && ! $booking)
            <div class="empty-state"><i class="fa-solid fa-circle-question"></i><h5>Nomor tidak ditemukan</h5><p>Periksa kembali nomor pesanan atau booking Anda.</p></div>
        @endif

        @if($pesanan)
            <div class="el-card">
                <h3 class="el-card-title">Pesanan {{ $pesanan->nomor_pesanan }} @include('partials.badge', ['status' => $pesanan->status, 'label' => $pesanan->label_status])</h3>
                @include('toko.akun._tracker-pesanan', ['pesanan' => $pesanan])
                <p class="small text-muted-el mb-0">Dibuat {{ tgl($pesanan->created_at, 'd M Y H:i') }} · {{ $pesanan->label_pengiriman }}
                    @if($pesanan->nomor_resi) · Resi <b>{{ $pesanan->kurir }} {{ $pesanan->nomor_resi }}</b>@endif</p>
                @auth @if(auth()->id() === $pesanan->pengguna_id)
                    <a href="{{ route('akun.pesanan.show', $pesanan->nomor_pesanan) }}" class="primary-btn btn-sm-el mt-3">Lihat Detail</a>
                @endif @endauth
            </div>
        @endif

        @if($booking)
            <div class="el-card">
                <h3 class="el-card-title">Booking {{ $booking->nomor_booking }} @include('partials.badge', ['status' => $booking->status, 'label' => $booking->label_status])</h3>
                @include('toko.akun._tracker-booking', ['booking' => $booking])
                <p class="small text-muted-el mb-0">Jadwal {{ tgl($booking->jadwal_mulai, 'l, d M Y · H:i') }} · Montir: {{ $booking->montir?->nama ?? 'ditentukan admin' }}
                    @if($booking->estimasi_selesai && $booking->status !== 'selesai') · Estimasi selesai <b>{{ tgl($booking->estimasi_selesai, 'H:i') }}</b>@endif</p>
                @auth @if(auth()->id() === $booking->pengguna_id)
                    <a href="{{ route('akun.booking.show', $booking->nomor_booking) }}" class="primary-btn btn-sm-el mt-3">Lihat Detail</a>
                @endif @endauth
            </div>
        @endif
    </div>
</div>
@endsection
