@extends('layouts.admin')
@section('title', 'Pengguna')
@section('content')
@php($owner = auth()->user()->isOwner())
<div class="hz-tabs mb-3">
    <a href="{{ route('admin.pengguna.index', ['tab' => 'pelanggan']) }}" class="{{ $tab === 'pelanggan' ? 'active' : '' }}">Pelanggan<span class="n">{{ $pelanggan->total() }}</span></a>
    <a href="{{ route('admin.pengguna.index', ['tab' => 'staf']) }}" class="{{ $tab === 'staf' ? 'active' : '' }}">Owner &amp; Admin<span class="n">{{ $staf->count() }}</span></a>
</div>
@if($tab === 'staf')
<div class="hz-card">
    <div class="hz-card-header">
        <div><h4 class="hz-card-title">Akun Staf</h4><p class="hz-card-sub">Hanya Owner yang dapat menambah, mengubah, atau menonaktifkan akun Admin.</p></div>
        @if($owner)<button class="btn-hz" data-bs-toggle="modal" data-bs-target="#tambahAdmin"><i class="fa-solid fa-user-plus"></i> Tambah Admin</button>@endif
    </div>
    <table class="hz-table">
        <thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Status</th>@if($owner)<th class="text-end">Aksi</th>@endif</tr></thead>
        <tbody>
        @foreach($staf as $s)
            <tr>
                <td><div class="d-flex align-items-center gap-2"><span class="hz-avatar {{ $s->isOwner() ? '' : 'brand' }}" style="width:36px;height:36px;font-size:12px">{{ $s->inisial }}</span>{{ $s->name }}</div></td>
                <td class="fw-500">{{ $s->email }}<span class="sub">{{ $s->telepon }}</span></td>
                <td><span class="hz-badge {{ $s->isOwner() ? 'primary' : 'info' }}">{{ \App\Models\User::PERAN[$s->peran] }}</span></td>
                <td>@include('partials.hz-badge', ['status' => $s->aktif ? 'aktif' : 'nonaktif', 'label' => $s->aktif ? 'Aktif' : 'Nonaktif'])</td>
                @if($owner)
                <td class="text-end text-nowrap">
                    @if($s->isAdmin())
                        <button class="hz-icon-action" data-bs-toggle="modal" data-bs-target="#edit{{ $s->id }}"><i class="fa-solid fa-pen"></i></button>
                        <form method="POST" action="{{ route('admin.pengguna.destroy', $s) }}" class="d-inline" data-confirm="Hapus akun admin {{ $s->name }}?">@csrf @method('DELETE')<button class="hz-icon-action danger"><i class="fa-solid fa-trash"></i></button></form>
                        <div class="modal fade text-start" id="edit{{ $s->id }}" tabindex="-1"><div class="modal-dialog"><div class="modal-content rounded-4 border-0">
                            <form method="POST" action="{{ route('admin.pengguna.update', $s) }}">@csrf @method('PUT')
                                <div class="modal-header border-0"><h5 class="modal-title">Ubah Admin</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                <div class="modal-body">
                                    <div class="mb-2"><label class="form-label-hz">Nama</label><input name="name" class="form-control-hz" value="{{ $s->name }}" required></div>
                                    <div class="mb-2"><label class="form-label-hz">Email</label><input name="email" type="email" class="form-control-hz" value="{{ $s->email }}" required></div>
                                    <div class="mb-2"><label class="form-label-hz">Telepon</label><input name="telepon" class="form-control-hz" value="{{ $s->telepon }}"></div>
                                    <div class="mb-2"><label class="form-label-hz">Kata sandi baru</label><input name="password" type="password" class="form-control-hz" placeholder="kosongkan bila tidak diganti"></div>
                                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="aktif" value="1" @checked($s->aktif)><label class="form-check-label fw-bold">Akun aktif</label></div>
                                </div>
                                <div class="modal-footer border-0"><button class="btn-hz">Simpan</button></div>
                            </form>
                        </div></div></div>
                    @else <span class="text-hz-gray small">—</span> @endif
                </td>
                @endif
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@if($owner)
<div class="modal fade" id="tambahAdmin" tabindex="-1"><div class="modal-dialog"><div class="modal-content rounded-4 border-0">
    <form method="POST" action="{{ route('admin.pengguna.store') }}">@csrf
        <div class="modal-header border-0"><h5 class="modal-title">Tambah Akun Admin</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <div class="mb-2"><label class="form-label-hz">Nama</label><input name="name" class="form-control-hz" required></div>
            <div class="mb-2"><label class="form-label-hz">Email</label><input name="email" type="email" class="form-control-hz" required></div>
            <div class="mb-2"><label class="form-label-hz">Telepon</label><input name="telepon" class="form-control-hz"></div>
            <div class="mb-2"><label class="form-label-hz">Kata sandi</label><input name="password" type="password" class="form-control-hz" minlength="8" required></div>
        </div>
        <div class="modal-footer border-0"><button class="btn-hz">Buat Akun</button></div>
    </form>
</div></div></div>
@endif
@else
<div class="hz-card">
    <div class="hz-card-header">
        <h4 class="hz-card-title">Pelanggan Terdaftar</h4>
        <form class="d-flex gap-2"><input type="hidden" name="tab" value="pelanggan"><input name="q" value="{{ request('q') }}" class="form-control-hz sm" placeholder="Nama / email / telepon"><button class="btn-hz sm"><i class="fa-solid fa-magnifying-glass"></i></button></form>
    </div>
    <div class="table-responsive">
    <table class="hz-table">
        <thead><tr><th>Pelanggan</th><th>Kontak</th><th class="text-center">Kendaraan</th><th class="text-center">Pesanan</th><th class="text-center">Booking</th><th class="text-end">Total belanja</th><th>Bergabung</th></tr></thead>
        <tbody>
        @foreach($pelanggan as $p)
            <tr>
                <td><div class="d-flex align-items-center gap-2"><span class="hz-avatar brand" style="width:36px;height:36px;font-size:12px">{{ $p->inisial }}</span>{{ $p->name }}</div></td>
                <td class="fw-500">{{ $p->email }}<span class="sub">{{ $p->telepon }}</span></td>
                <td class="text-center">{{ $p->kendaraan_count }}</td>
                <td class="text-center"><a href="{{ route('admin.pesanan.index', ['q' => $p->name]) }}">{{ $p->pesanan_count }}</a></td>
                <td class="text-center"><a href="{{ route('admin.booking.index', ['q' => $p->name]) }}">{{ $p->booking_count }}</a></td>
                <td class="text-end">{{ rupiah($p->total_belanja ?? 0) }}</td>
                <td class="fw-500">{{ tgl($p->created_at) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    </div>
    {{ $pelanggan->links() }}
</div>
@endif
@endsection
