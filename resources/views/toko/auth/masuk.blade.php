@extends('layouts.toko')
@section('title', 'Masuk')
@section('content')
<div class="container">
    <div class="auth-wrap">
        <div class="el-card">
            <h3 class="text-uppercase text-center mb-1">Masuk</h3>
            <p class="text-center text-muted-el small mb-4">Masuk untuk belanja, booking pemasangan, dan melacak pesanan.</p>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-bold text-uppercase">Email</label>
                    <input type="email" name="email" class="input-el" value="{{ old('email') }}" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold text-uppercase">Kata Sandi</label>
                    <input type="password" name="password" class="input-el" required>
                </div>
                <label class="el-check mb-3"><input type="checkbox" name="ingat" value="1"> Ingat saya</label>
                <button class="primary-btn w-100">Masuk</button>
            </form>
            <p class="text-center small mt-4 mb-0">Belum punya akun? <a href="{{ route('register') }}" class="text-red fw-bold">Daftar sekarang</a></p>
        </div>
        <div class="el-card small" style="border-top-width:1px">
            <b class="text-uppercase">Akun demo</b>
            <table class="w-100 mt-2">
                <tr><td>Pelanggan</td><td><code>pelanggan@rifki.test</code></td></tr>
                <tr><td>Admin</td><td><code>admin@rifki.test</code></td></tr>
                <tr><td>Owner</td><td><code>owner@rifki.test</code></td></tr>
                <tr><td>Kata sandi</td><td><code>password</code></td></tr>
            </table>
        </div>
    </div>
</div>
@endsection
