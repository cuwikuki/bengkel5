@extends('toko.akun._layout')
@section('title', 'Ringkasan')
@section('akun')
<div class="row g-3 mb-3">
    @foreach([
        ['Pesanan aktif', $ringkasan['pesanan_aktif'], 'fa-box', route('akun.riwayat', ['jenis' => 'pesanan'])],
        ['Booking aktif', $ringkasan['booking_aktif'], 'fa-screwdriver-wrench', route('akun.riwayat', ['jenis' => 'booking'])],
        ['Kendaraan', $ringkasan['kendaraan'], 'fa-car-side', route('akun.kendaraan.index')],
        ['Total belanja', rupiah($ringkasan['total_belanja']), 'fa-wallet', route('akun.riwayat', ['jenis' => 'pesanan'])],
    ] as [$label, $nilai, $ikon, $url])
        <div class="col-md-3 col-6">
            <a href="{{ $url }}" class="feature-box d-flex">
                <div class="fb-icon"><i class="fa-solid {{ $ikon }}"></i></div>
                <div><p class="mb-0">{{ $label }}</p><h6 class="mb-0 fs-5">{{ $nilai }}</h6></div>
            </a>
        </div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="el-card h-100">
            <h3 class="el-card-title">Booking terdekat <a href="{{ route('booking.create') }}" class="small text-red">+ Booking</a></h3>
            @forelse($bookingTerdekat as $b)
                <a href="{{ route('akun.booking.show', $b->nomor_booking) }}" class="d-flex justify-content-between border-bottom py-2 gap-2">
                    <div>
                        <div class="fw-bold small">{{ $b->jasa->pluck('nama_jasa')->implode(', ') }}</div>
                        <small class="text-muted-el">{{ tgl($b->jadwal_mulai, 'D, d M · H:i') }} · {{ $b->montir?->nama ?? 'Montir ditentukan admin' }}</small>
                    </div>
                    @include('partials.badge', ['status' => $b->status, 'label' => $b->label_status])
                </a>
            @empty
                <p class="text-muted-el small mb-0">Belum ada booking aktif.</p>
            @endforelse
        </div>
    </div>
    <div class="col-lg-6">
        <div class="el-card h-100">
            <h3 class="el-card-title">Pesanan terbaru <a href="{{ route('akun.riwayat', ['jenis' => 'pesanan']) }}" class="small text-red">Semua</a></h3>
            @forelse($pesananTerbaru as $p)
                <a href="{{ route('akun.pesanan.show', $p->nomor_pesanan) }}" class="d-flex justify-content-between border-bottom py-2 gap-2">
                    <div>
                        <div class="fw-bold small">{{ $p->nomor_pesanan }}</div>
                        <small class="text-muted-el">{{ tgl($p->created_at, 'd M Y') }} · {{ rupiah($p->total_bayar) }}</small>
                    </div>
                    @include('partials.badge', ['status' => $p->status, 'label' => $p->label_status])
                </a>
            @empty
                <p class="text-muted-el small mb-0">Belum ada pesanan.</p>
            @endforelse
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-lg-7">
        <div class="el-card">
            <h3 class="el-card-title">Profil</h3>
            <form method="POST" action="{{ route('akun.update') }}">@csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6"><label class="small fw-bold text-uppercase">Nama</label><input name="name" class="input-el" value="{{ old('name', $user->name) }}"></div>
                    <div class="col-md-6"><label class="small fw-bold text-uppercase">Email</label><input name="email" type="email" class="input-el" value="{{ old('email', $user->email) }}"></div>
                    <div class="col-md-6"><label class="small fw-bold text-uppercase">No. WhatsApp</label><input name="telepon" class="input-el" value="{{ old('telepon', $user->telepon) }}"></div>
                    <div class="col-12"><label class="small fw-bold text-uppercase">Alamat</label><textarea name="alamat" class="input-el" rows="2">{{ old('alamat', $user->alamat) }}</textarea></div>
                </div>
                <button class="primary-btn btn-sm-el mt-3">Simpan Profil</button>
            </form>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="el-card">
            <h3 class="el-card-title">Ganti Kata Sandi</h3>
            <form method="POST" action="{{ route('akun.password') }}">@csrf @method('PUT')
                <div class="mb-2"><label class="small fw-bold text-uppercase">Kata sandi lama</label><input type="password" name="password_lama" class="input-el"></div>
                <div class="mb-2"><label class="small fw-bold text-uppercase">Kata sandi baru</label><input type="password" name="password" class="input-el"></div>
                <div class="mb-2"><label class="small fw-bold text-uppercase">Ulangi</label><input type="password" name="password_confirmation" class="input-el"></div>
                <button class="outline-btn mt-2">Ganti</button>
            </form>
        </div>
    </div>
</div>
@endsection
