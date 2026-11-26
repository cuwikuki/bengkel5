@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
@php($naik = $stat['pendapatan_bulan_lalu'] > 0 ? ($stat['pendapatan_bulan_ini'] - $stat['pendapatan_bulan_lalu']) / $stat['pendapatan_bulan_lalu'] * 100 : null)
<div class="row g-3 mb-3">
    <div class="col-xxl-2 col-xl-4 col-md-6">
        <div class="hz-stat"><div class="hz-stat-icon"><i class="fa-solid fa-chart-simple"></i></div>
            <div><p>Pendapatan hari ini</p><h4>{{ rupiah($stat['pendapatan_hari_ini']) }}</h4></div></div>
    </div>
    <div class="col-xxl-2 col-xl-4 col-md-6">
        <div class="hz-stat"><div class="hz-stat-icon"><i class="fa-solid fa-sack-dollar"></i></div>
            <div><p>Bulan ini</p><h4>{{ rupiah($stat['pendapatan_bulan_ini']) }}</h4>
                @if($naik !== null)<small class="{{ $naik >= 0 ? 'text-hz-green' : 'text-hz-red' }} fw-bold">{{ $naik >= 0 ? '+' : '' }}{{ number_format($naik, 1, ',', '.') }}%</small> <small class="text-hz-gray">dr bulan lalu</small>@endif</div></div>
    </div>
    <div class="col-xxl-2 col-xl-4 col-md-6">
        <div class="hz-stat"><div class="hz-stat-icon grad"><i class="fa-solid fa-receipt"></i></div>
            <div><p>Transaksi hari ini</p><h4>{{ $stat['transaksi_hari_ini'] }}</h4></div></div>
    </div>
    <div class="col-xxl-2 col-xl-4 col-md-6">
        <a href="{{ route('admin.pesanan.index', ['status' => 'pembayaran_dikonfirmasi']) }}" class="hz-stat"><div class="hz-stat-icon warn"><i class="fa-solid fa-box-open"></i></div>
            <div><p>Pesanan perlu diproses</p><h4>{{ $stat['pesanan_perlu_proses'] }}</h4></div></a>
    </div>
    <div class="col-xxl-2 col-xl-4 col-md-6">
        <a href="{{ route('admin.antrean') }}" class="hz-stat"><div class="hz-stat-icon ok"><i class="fa-solid fa-calendar-day"></i></div>
            <div><p>Booking hari ini</p><h4>{{ $stat['booking_hari_ini'] }}</h4></div></a>
    </div>
    <div class="col-xxl-2 col-xl-4 col-md-6">
        <a href="{{ route('admin.produk.index', ['urut' => 'stok']) }}" class="hz-stat"><div class="hz-stat-icon danger"><i class="fa-solid fa-triangle-exclamation"></i></div>
            <div><p>Stok menipis</p><h4>{{ $stat['stok_menipis'] }} <small class="text-hz-gray fw-500" style="font-size:13px">produk</small></h4></div></a>
    </div>
</div>

<div class="row g-3">
    <div class="col-xl-8">
        <div class="hz-card h-100 mb-0">
            <div class="hz-card-header">
                <div><h4 class="hz-card-title">Pendapatan 14 Hari Terakhir</h4><p class="hz-card-sub">Penjualan lunas dari toko online &amp; kasir</p></div>
                <a href="{{ route('admin.laporan') }}" class="btn-hz-light sm"><i class="fa-solid fa-chart-column"></i> Laporan lengkap</a>
            </div>
            @include('partials.hz-chart', ['data' => $grafik])
        </div>
    </div>
    <div class="col-xl-4">
        <div class="hz-card h-100 mb-0">
            <div class="hz-card-header"><h4 class="hz-card-title">Stok Menipis</h4><a href="{{ route('admin.produk.index', ['urut' => 'stok']) }}" class="small fw-bold">Lihat semua</a></div>
            @forelse($stokMenipis as $p)
                <div class="d-flex align-items-center gap-3 mb-3">
                    @include('partials.hz-thumb', ['produk' => $p])
                    <div class="flex-grow-1 overflow-hidden">
                        <a href="{{ route('admin.produk.show', $p) }}" class="fw-bold text-hz-navy text-truncate d-block">{{ $p->nama }}</a>
                        <div class="hz-progress mt-1"><span class="{{ $p->stok == 0 ? 'danger' : 'warn' }}" style="width: {{ $p->stok_minimum ? min(100, $p->stok / $p->stok_minimum * 100) : 0 }}%"></span></div>
                    </div>
                    <div class="text-end text-nowrap"><b class="{{ $p->stok == 0 ? 'text-hz-red' : '' }}">{{ $p->stok }}</b><span class="d-block text-hz-gray small">min {{ $p->stok_minimum }}</span></div>
                </div>
            @empty
                <div class="empty-hz"><i class="fa-solid fa-circle-check text-hz-green"></i><p>Semua stok aman.</p></div>
            @endforelse
            @if(auth()->user()->isAdmin() && $stokMenipis->isNotEmpty())
                <a href="{{ route('admin.penerimaan.create') }}" class="btn-hz w-100 justify-content-center mt-1"><i class="fa-solid fa-truck-ramp-box"></i> Catat Barang Masuk</a>
            @endif
        </div>
    </div>

    <div class="col-xl-8">
        <div class="hz-card mb-0 h-100">
            <div class="hz-card-header">
                <div><h4 class="hz-card-title">Jadwal Pemasangan Hari Ini</h4><p class="hz-card-sub">{{ tgl(now(), 'l, d F Y') }}</p></div>
                <a href="{{ route('admin.antrean') }}" class="btn-hz-light sm"><i class="fa-solid fa-list-check"></i> Papan antrean</a>
            </div>
            <div class="table-responsive">
                <table class="hz-table">
                    <thead><tr><th>Jam</th><th>Pelanggan</th><th>Jasa</th><th>Montir</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse($bookingHariIni as $b)
                        <tr>
                            <td>{{ $b->jadwal_mulai->format('H:i') }}<span class="sub">s/d {{ $b->jadwal_selesai->format('H:i') }}</span></td>
                            <td><a href="{{ route('admin.booking.show', $b) }}" class="text-hz-navy">{{ $b->pengguna->name }}</a><span class="sub">{{ $b->kendaraan?->merek }} {{ $b->kendaraan?->model }}</span></td>
                            <td class="small">{{ $b->jasa->pluck('nama_jasa')->implode(', ') }}</td>
                            <td>{{ $b->montir?->nama ?? '—' }}</td>
                            <td>@include('partials.hz-badge', ['status' => $b->status, 'label' => $b->label_status])</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-hz-gray py-4">Tidak ada jadwal hari ini.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="hz-card mb-0 h-100">
            <div class="hz-card-header"><h4 class="hz-card-title">Beban Montir</h4></div>
            @foreach($montir as $m)
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="hz-avatar brand" style="width:38px;height:38px;font-size:12px">{{ collect(explode(' ', $m->nama))->map(fn($k)=>mb_substr($k,0,1))->take(2)->implode('') }}</span>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between"><b>{{ $m->nama }}</b><span class="small text-hz-gray">{{ $m->jumlah_antrean }} antrean</span></div>
                        <div class="hz-progress mt-1"><span class="{{ $m->jumlah_antrean >= 4 ? 'danger' : ($m->jumlah_antrean >= 2 ? 'warn' : 'ok') }}" style="width: {{ min(100, $m->jumlah_antrean * 20 + 4) }}%"></span></div>
                    </div>
                    @if($m->sedang_bekerja)<i class="fa-solid fa-screwdriver-wrench text-brand" title="Sedang mengerjakan"></i>@endif
                </div>
            @endforeach
        </div>
    </div>

    <div class="col-xl-5">
        <div class="hz-card mb-0 h-100">
            <div class="hz-card-header"><div><h4 class="hz-card-title">Produk Terlaris</h4><p class="hz-card-sub">30 hari terakhir</p></div></div>
            <table class="hz-table compact">
                <thead><tr><th>Produk</th><th class="text-end">Terjual</th><th class="text-end">Omzet</th></tr></thead>
                <tbody>
                @foreach($terlaris as $t)
                    <tr><td>{{ $t->nama_produk }}</td><td class="text-end">{{ $t->qty }}</td><td class="text-end">{{ rupiah($t->omzet) }}</td></tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="hz-card mb-0 h-100">
            <div class="hz-card-header"><h4 class="hz-card-title">Pesanan Terbaru</h4><a href="{{ route('admin.pesanan.index') }}" class="small fw-bold">Semua</a></div>
            @foreach($pesananTerbaru as $p)
                <a href="{{ route('admin.pesanan.show', $p) }}" class="d-flex justify-content-between align-items-center mb-3 gap-2">
                    <div><b class="text-hz-navy">{{ $p->nomor_pesanan }}</b><span class="d-block small text-hz-gray">{{ $p->nama_pembeli ?? $p->pengguna->name }} · {{ rupiah($p->total_bayar) }}</span></div>
                    @include('partials.hz-badge', ['status' => $p->status, 'label' => $p->label_status])
                </a>
            @endforeach
        </div>
    </div>
    <div class="col-xl-3">
        <div class="hz-card mb-0 h-100">
            <div class="hz-card-header"><h4 class="hz-card-title">Aktivitas</h4><a href="{{ route('admin.log') }}" class="small fw-bold">Log</a></div>
            <ul class="hz-timeline">
                @foreach($aktivitas as $a)
                    <li><b class="small">{{ $a->deskripsi }}</b><br><small>{{ $a->pengguna?->name ?? 'Sistem' }} · {{ $a->created_at->diffForHumans() }}</small></li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
<div class="hz-banner mt-3 mb-0 d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div style="position:relative;z-index:1">
        <h3 class="mb-1">Nilai persediaan: {{ rupiah($stat['nilai_stok']) }}</h3>
        <p class="mb-0">Dihitung dari stok sistem × harga modal. Stok otomatis berubah setiap ada penjualan kasir, pesanan online, dan barang masuk.</p>
    </div>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('admin.kasir.index') }}" class="btn btn-light rounded-4 fw-bold px-4" style="position:relative;z-index:1;color:var(--hz-brand)"><i class="fa-solid fa-cash-register"></i> Buka Kasir</a>
    @endif
</div>
@endsection
