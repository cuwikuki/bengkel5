@extends('toko.akun._layout')
@section('title', 'Booking '.$booking->nomor_booking)
@section('akun')
<div class="el-card">
    <h3 class="el-card-title">
        <span>Booking {{ $booking->nomor_booking }}</span>
        @include('partials.badge', ['status' => $booking->status, 'label' => $booking->label_status])
    </h3>
    @include('toko.akun._tracker-booking')

    <div class="row g-3 mt-2 text-center">
        <div class="col-md-3 col-6"><div class="border p-3 h-100"><small class="text-muted-el d-block">Jadwal</small><b>{{ tgl($booking->jadwal_mulai, 'd M · H:i') }}</b></div></div>
        <div class="col-md-3 col-6"><div class="border p-3 h-100"><small class="text-muted-el d-block">Montir</small><b>{{ $booking->montir?->nama ?? 'Menunggu' }}</b></div></div>
        <div class="col-md-3 col-6"><div class="border p-3 h-100"><small class="text-muted-el d-block">{{ $posisi ? 'Posisi antrean' : 'Mulai dikerjakan' }}</small><b>{{ $posisi ? 'Ke-'.$posisi : ($booking->waktu_mulai ? tgl($booking->waktu_mulai, 'H:i') : '-') }}</b></div></div>
        <div class="col-md-3 col-6"><div class="border p-3 h-100" style="{{ $booking->status === 'selesai' ? 'border-color:#1a9d4b!important' : '' }}"><small class="text-muted-el d-block">{{ $booking->status === 'selesai' ? 'Selesai pada' : 'Estimasi selesai' }}</small>
            <b class="{{ $booking->status === 'selesai' ? 'text-success' : 'text-red' }}">{{ $booking->status === 'selesai' ? tgl($booking->waktu_selesai, 'd M · H:i') : tgl($booking->estimasi_selesai ?? $booking->jadwal_selesai, 'd M · H:i') }}</b></div></div>
    </div>

    @if($booking->status === 'selesai')
        <div class="alert alert-success alert-el mt-3 mb-0"><i class="fa-solid fa-car-side"></i> <b>Kendaraan Anda sudah selesai dan siap diambil!</b> Silakan datang ke {{ pengaturan('nama_bengkel') }}, {{ pengaturan('alamat') }}.</div>
    @elseif($booking->status === 'menunggu_konfirmasi')
        <div class="alert alert-warning alert-el mt-3 mb-0"><i class="fa-solid fa-circle-info"></i> Salah satu jasa memerlukan konfirmasi harga dari admin sesuai kondisi kendaraan. Kami akan mengabari Anda.</div>
    @endif

    @if($booking->bisaDibatalkanPelanggan())
        <form method="POST" action="{{ route('akun.booking.batal', $booking->nomor_booking) }}" class="mt-3" onsubmit="return confirm('Batalkan booking ini?')">@csrf
            <button class="outline-btn" style="padding:8px 18px">Batalkan Booking</button>
            <small class="text-muted-el ms-2">Maks. {{ pengaturan('batas_pembatalan_jam') }} jam sebelum jadwal.</small>
        </form>
    @endif
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="el-card">
            <h3 class="el-card-title">Rincian Jasa</h3>
            @foreach($booking->jasa as $j)
                <div class="d-flex justify-content-between border-bottom py-2">
                    <div><b class="small text-uppercase">{{ $j->nama_jasa }}</b><br><small class="text-muted-el">± {{ $j->durasi_menit }} menit</small></div>
                    <b>{{ $j->gratis ? 'Gratis' : ($j->harga > 0 ? rupiah($j->harga) : 'Dikonfirmasi') }}</b>
                </div>
            @endforeach
            <div class="d-flex justify-content-between pt-3"><b class="text-uppercase">Total jasa</b><b class="text-red fs-5">{{ $booking->perlu_konfirmasi_harga ? 'Menunggu konfirmasi' : rupiah($booking->total_harga_jasa) }}</b></div>

            @if($booking->pesanan)
                <hr><p class="small mb-1 fw-bold text-uppercase">Barang yang dipasang (pesanan {{ $booking->pesanan->nomor_pesanan }})</p>
                <ul class="small mb-0">@foreach($booking->pesanan->item as $i)<li>{{ $i->jumlah }}× {{ $i->nama_produk }}</li>@endforeach</ul>
            @elseif($booking->info_barang_pelanggan)
                <hr><p class="small mb-1 fw-bold text-uppercase">Barang dibawa sendiri</p><p class="small mb-0">{{ $booking->info_barang_pelanggan }}</p>
            @endif
        </div>
        <div class="el-card">
            <h3 class="el-card-title">Kendaraan</h3>
            <p class="mb-0"><i class="fa-solid fa-car-side text-red"></i> {{ $booking->kendaraan?->label ?? '-' }}</p>
        </div>
    </div>
    <div class="col-lg-5">
        @if($booking->jenis === 'mandiri' && ! $booking->perlu_konfirmasi_harga && $booking->total_harga_jasa > 0 && ! in_array($booking->status, ['dibatalkan', 'ditolak']))
            <div class="el-card">
                <h3 class="el-card-title">Pembayaran Jasa</h3>
                @php($bayar = $booking->pembayaran)
                @if($bayar && $bayar->status === 'lunas')
                    <span class="badge-el success">Lunas</span> <small class="text-muted-el">{{ $bayar->nomor_bukti }}</small>
                @elseif($bayar && $bayar->dibayar_pada)
                    <div class="alert alert-info alert-el small mb-0">Menunggu verifikasi admin ({{ $bayar->nomor_bukti }}).</div>
                @else
                    <p class="small">Bayar di kasir setelah selesai, atau transfer sekarang ke <b>{{ pengaturan('rekening_transfer') }}</b>.</p>
                    <form method="POST" action="{{ route('akun.booking.bayar', $booking->nomor_booking) }}">@csrf
                        <button class="primary-btn btn-sm-el w-100">Bayar {{ rupiah($booking->total_harga_jasa) }} (Simulasi)</button>
                    </form>
                @endif
            </div>
        @endif
        <div class="el-card">
            <h3 class="el-card-title">Riwayat Pengerjaan</h3>
            <ul class="history-list">
                @foreach($booking->riwayat->reverse() as $r)
                    <li><b class="small">{{ \App\Models\Booking::STATUS[$r->status_akhir] ?? $r->status_akhir }}</b><br><small>{{ tgl($r->created_at, 'd M Y H:i') }}</small>
                        @if($r->catatan)<div class="small">{{ $r->catatan }}</div>@endif</li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@if(in_array($booking->status, ['sedang_dikerjakan', 'pengecekan', 'menunggu_pengerjaan']))
    @push('scripts')<script>setTimeout(() => location.reload(), 60000);</script>@endpush
@endif
@endsection
