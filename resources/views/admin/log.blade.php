@extends('layouts.admin')
@section('title', 'Log Aktivitas')
@section('content')
<div class="hz-card">
    <div class="hz-card-header">
        <h4 class="hz-card-title">Log Aktivitas Sistem</h4>
        <form class="d-flex gap-2"><input name="q" value="{{ request('q') }}" class="form-control-hz sm" placeholder="Cari aktivitas..."><button class="btn-hz sm">Cari</button></form>
    </div>
    <div class="table-responsive">
    <table class="hz-table">
        <thead><tr><th>Waktu</th><th>Pengguna</th><th>Aksi</th><th>Deskripsi</th></tr></thead>
        <tbody>
        @forelse($log as $l)
            <tr>
                <td class="text-nowrap">{{ tgl($l->created_at, 'd M Y H:i') }}</td>
                <td>{{ $l->pengguna?->name ?? 'Sistem' }}<span class="sub">{{ $l->pengguna ? \App\Models\User::PERAN[$l->pengguna->peran] : '' }}</span></td>
                <td><span class="hz-badge secondary">{{ str_replace('_', ' ', $l->aksi) }}</span></td>
                <td class="fw-500">{{ $l->deskripsi }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-hz-gray py-4">Belum ada aktivitas.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    {{ $log->links() }}
</div>
@endsection
