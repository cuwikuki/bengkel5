@extends('toko.akun._layout')
@section('title', 'Riwayat Pemesanan')
@section('akun')
<div class="el-card">
    <h3 class="el-card-title">Riwayat Pemesanan
        <a href="{{ route('booking.create') }}" class="primary-btn btn-sm-el"><i class="fa-solid fa-plus"></i> Booking Baru</a>
    </h3>

    <div class="d-flex flex-wrap gap-2 mb-3">
        @foreach(['semua' => 'Semua', 'pesanan' => 'Pesanan Produk', 'booking' => 'Booking Pemasangan'] as $k => $v)
            <a href="{{ route('akun.riwayat', $k === 'semua' ? [] : ['jenis' => $k]) }}"
               class="{{ ($jenis ?? 'semua') === $k ? 'primary-btn btn-sm-el' : 'outline-btn' }}"
               @if(($jenis ?? 'semua') !== $k) style="padding:6px 16px" @endif>{{ $v }} ({{ $jumlah[$k] }})</a>
        @endforeach
    </div>

    @forelse($riwayat as $r)
        @php
            $isPesanan = $r instanceof \App\Models\Pesanan;
            $nomor = $isPesanan ? $r->nomor_pesanan : $r->nomor_booking;
            $url = route($isPesanan ? 'akun.pesanan.show' : 'akun.booking.show', $nomor);
        @endphp
        <div class="border p-3 mb-3">
            <div class="d-flex flex-wrap justify-content-between gap-2 mb-1">
                <div>
                    <span class="badge-el secondary me-1">
                        <i class="fa-solid {{ $isPesanan ? 'fa-box' : 'fa-screwdriver-wrench' }}"></i> {{ $isPesanan ? 'Pesanan' : 'Booking' }}
                    </span>
                    <a href="{{ $url }}" class="fw-bold">{{ $nomor }}</a>
                    <small class="text-muted-el ms-2">{{ tgl($r->created_at, 'd M Y, H:i') }}</small>
                </div>
                @include('partials.badge', ['status' => $r->status, 'label' => $r->label_status])
            </div>

            <div class="small text-muted-el">
                {{ $isPesanan ? $r->item->pluck('nama_produk')->implode(', ') : $r->jasa->pluck('nama_jasa')->implode(', ') }}
            </div>

            @if($isPesanan)
                @include('toko.akun._tracker-pesanan', ['pesanan' => $r])
            @else
                @include('toko.akun._tracker-booking', ['booking' => $r])
            @endif

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="small">
                    @if($isPesanan)
                        <i class="fa-solid fa-truck text-red"></i> {{ $r->label_pengiriman }}
                        @if($r->nomor_resi) · Resi <b>{{ $r->kurir }} {{ $r->nomor_resi }}</b>@endif
                    @else
                        <i class="fa-regular fa-calendar text-red"></i> Jadwal {{ tgl($r->jadwal_mulai, 'd M Y, H:i') }}
                        · <i class="fa-solid fa-user-gear text-red"></i> {{ $r->montir?->nama ?? 'Montir ditentukan admin' }}
                    @endif
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="text-red fw-bold">
                        @if($isPesanan)
                            {{ rupiah($r->total_bayar) }}
                        @else
                            {{ $r->perlu_konfirmasi_harga ? 'Menunggu harga' : rupiah($r->total_harga_jasa) }}
                        @endif
                    </span>
                    <a href="{{ $url }}" class="outline-btn" style="padding:6px 16px">Detail</a>
                </div>
            </div>
        </div>
    @empty
        <div class="empty-state">
            <i class="fa-solid fa-clock-rotate-left"></i>
            <p>Belum ada riwayat pemesanan.</p>
            <a href="{{ route('produk.index') }}" class="primary-btn">Belanja</a>
            <a href="{{ route('booking.create') }}" class="outline-btn">Booking Pemasangan</a>
        </div>
    @endforelse

    {{ $riwayat->links() }}
</div>
@endsection
