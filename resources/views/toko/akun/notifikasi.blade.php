@extends('toko.akun._layout')
@section('title', 'Notifikasi')
@section('akun')
<div class="el-card">
    <h3 class="el-card-title">Notifikasi Status</h3>
    @forelse($notifikasi as $n)
        <a href="{{ $n->url }}" class="d-flex gap-3 border-bottom py-3 align-items-start">
            <div class="avatar-el" style="width:40px;height:40px;flex:0 0 40px;font-size:14px;background:{{ $n->status === 'selesai' ? '#1a9d4b' : 'var(--el-red)' }}">
                <i class="fa-solid {{ $n->jenis === 'pesanan' ? 'fa-box' : 'fa-screwdriver-wrench' }}"></i>
            </div>
            <div class="flex-grow-1">
                <div class="small"><b>{{ ucfirst($n->jenis) }} {{ $n->nomor }}</b> — {{ $n->label }}</div>
                @if($n->catatan)<div class="small text-muted-el">{{ $n->catatan }}</div>@endif
            </div>
            <small class="text-muted-el text-nowrap">{{ $n->waktu->diffForHumans() }}</small>
        </a>
    @empty
        <div class="empty-state"><i class="fa-solid fa-bell-slash"></i><p>Belum ada notifikasi.</p></div>
    @endforelse
</div>
@endsection
