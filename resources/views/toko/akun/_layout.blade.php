@extends('layouts.toko')
@section('breadcrumb', 'Akun Saya')
@section('breadcrumb-items')<li><a href="{{ route('akun.index') }}">Akun</a></li><li class="active">@yield('title')</li>@endsection

@section('content')
<div class="section pt-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <div class="akun-head mb-0">
                    <div class="avatar-el">{{ auth()->user()->inisial }}</div>
                    <div class="overflow-hidden">
                        <div class="fw-bold text-truncate">{{ auth()->user()->name }}</div>
                        <small style="color:#B9BABC" class="text-truncate d-block">{{ auth()->user()->email }}</small>
                    </div>
                </div>
                <ul class="akun-menu">
                    <li class="{{ request()->routeIs('akun.index') ? 'active' : '' }}"><a href="{{ route('akun.index') }}"><i class="fa-solid fa-gauge"></i> Ringkasan &amp; Profil</a></li>
                    <li class="{{ request()->routeIs('akun.pesanan.*') ? 'active' : '' }}"><a href="{{ route('akun.pesanan.index') }}"><i class="fa-solid fa-box"></i> Pesanan Saya</a></li>
                    <li class="{{ request()->routeIs('akun.booking.*') ? 'active' : '' }}"><a href="{{ route('akun.booking.index') }}"><i class="fa-solid fa-screwdriver-wrench"></i> Booking Pemasangan</a></li>
                    <li class="{{ request()->routeIs('akun.kendaraan.*') ? 'active' : '' }}"><a href="{{ route('akun.kendaraan.index') }}"><i class="fa-solid fa-car-side"></i> Kendaraan Saya</a></li>
                    <li class="{{ request()->routeIs('akun.notifikasi') ? 'active' : '' }}"><a href="{{ route('akun.notifikasi') }}"><i class="fa-solid fa-bell"></i> Notifikasi</a></li>
                    <li><a href="#" onclick="event.preventDefault();document.getElementById('logoutForm').submit()"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a></li>
                </ul>
                <form id="logoutForm" method="POST" action="{{ route('logout') }}" class="d-none">@csrf</form>
            </div>
            <div class="col-lg-9">
                @yield('akun')
            </div>
        </div>
    </div>
</div>
@endsection
