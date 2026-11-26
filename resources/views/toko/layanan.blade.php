@extends('layouts.toko')
@section('title', 'Layanan & Montir')
@section('breadcrumb', 'Layanan & Montir')
@section('breadcrumb-items')<li class="active">Layanan</li>@endsection

@section('content')
<div class="section pt-4">
    <div class="container">
        <div class="section-title">
            <h3 class="title">Montir Kami Hari Ini</h3>
            <a href="{{ route('booking.create') }}" class="primary-btn"><i class="fa-solid fa-calendar-plus"></i> Booking</a>
        </div>
        <div class="row g-3 mb-5">
            @foreach($montir as $m)
                <div class="col-lg-3 col-sm-6">
                    <div class="montir-card">
                        <div class="d-flex gap-3 align-items-center mb-3">
                            <div class="m-ava">{{ collect(explode(' ', $m->nama))->map(fn($k)=>mb_substr($k,0,1))->take(2)->implode('') }}</div>
                            <div>
                                <div class="fw-bold text-uppercase small">{{ $m->nama }}</div>
                                <small class="text-muted-el">{{ $m->spesialisasi ?: 'Umum' }}</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span>Antrean hari ini</span><b>{{ $m->jumlah_antrean }} kendaraan</b>
                        </div>
                        <div class="load-bar"><span style="width: {{ min(100, $m->jumlah_antrean * 20) }}%"></span></div>
                        <div class="small mt-2">
                            @if($m->sedang_bekerja)<span class="badge-el primary">Sedang mengerjakan</span>@else<span class="badge-el success">Tersedia</span>@endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @foreach($kategoriJasa as $kj)
            @continue($kj->jasa->isEmpty())
            <div class="section-title"><h3 class="title" style="font-size:18px">{{ $kj->nama }}</h3></div>
            <div class="row g-3 mb-4">
                @foreach($kj->jasa as $j)
                    <div class="col-lg-4 col-md-6">
                        <div class="el-card h-100 mb-0 d-flex flex-column">
                            <h5 class="text-uppercase" style="font-size:14px">{{ $j->nama }}</h5>
                            <p class="small text-muted-el flex-grow-1">{{ $j->deskripsi }}</p>
                            <div class="d-flex justify-content-between align-items-end">
                                <div>
                                    <div class="text-red fw-bold">{{ $j->harga ? rupiah($j->harga) : 'Harga dikonfirmasi admin' }}</div>
                                    <small class="text-muted-el"><i class="fa-regular fa-clock"></i> ± {{ $j->durasi_menit }} menit</small>
                                </div>
                                <a class="primary-btn btn-sm-el" href="{{ route('booking.create', ['jasa' => $j->id]) }}">Booking</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>
</div>
@endsection
