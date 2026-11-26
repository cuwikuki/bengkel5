@extends('layouts.toko')
@section('title', 'Daftar')
@section('content')
<div class="container">
    <div class="auth-wrap">
        <div class="el-card">
            <h3 class="text-uppercase text-center mb-1">Buat Akun</h3>
            <p class="text-center text-muted-el small mb-4">Gratis. Simpan kendaraan Anda untuk rekomendasi produk yang cocok.</p>
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3"><label class="form-label small fw-bold text-uppercase">Nama Lengkap</label><input name="name" class="input-el" value="{{ old('name') }}" required></div>
                <div class="mb-3"><label class="form-label small fw-bold text-uppercase">Email</label><input type="email" name="email" class="input-el" value="{{ old('email') }}" required></div>
                <div class="mb-3"><label class="form-label small fw-bold text-uppercase">No. WhatsApp</label><input name="telepon" class="input-el" value="{{ old('telepon') }}" placeholder="08xxxxxxxxxx" required></div>
                <div class="row g-2 mb-3">
                    <div class="col"><label class="form-label small fw-bold text-uppercase">Kata Sandi</label><input type="password" name="password" class="input-el" required></div>
                    <div class="col"><label class="form-label small fw-bold text-uppercase">Ulangi</label><input type="password" name="password_confirmation" class="input-el" required></div>
                </div>
                <button class="primary-btn w-100">Daftar</button>
            </form>
            <p class="text-center small mt-4 mb-0">Sudah punya akun? <a href="{{ route('login') }}" class="text-red fw-bold">Masuk</a></p>
        </div>
    </div>
</div>
@endsection
