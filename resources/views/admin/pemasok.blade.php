@extends('layouts.admin')
@section('title', 'Pemasok')
@section('content')
@php($admin = auth()->user()->isAdmin())
<div class="row g-3">
    <div class="{{ $admin ? 'col-xl-8' : 'col-12' }}">
        <div class="hz-card">
            <div class="hz-card-header">
                <h4 class="hz-card-title">Daftar Pemasok / Distributor</h4>
                <form class="d-flex gap-2"><input name="q" value="{{ request('q') }}" class="form-control-hz sm" placeholder="Cari pemasok"></form>
            </div>
            <table class="hz-table">
                <thead><tr><th>Nama</th><th>Kontak</th><th class="text-center">Penerimaan</th>@if($admin)<th class="text-end">Aksi</th>@endif</tr></thead>
                <tbody>
                @forelse($pemasok as $p)
                    <tr>
                        <td>{{ $p->nama }}<span class="sub">{{ $p->alamat }}</span></td>
                        <td class="fw-500">{{ $p->telepon ?: '-' }}</td>
                        <td class="text-center"><a href="{{ route('admin.penerimaan.index', ['pemasok' => $p->id]) }}">{{ $p->penerimaan_count }}×</a></td>
                        @if($admin)
                        <td class="text-end text-nowrap">
                            <button class="hz-icon-action" data-bs-toggle="modal" data-bs-target="#edit{{ $p->id }}"><i class="fa-solid fa-pen"></i></button>
                            <form method="POST" action="{{ route('admin.pemasok.destroy', $p) }}" class="d-inline" data-confirm="Hapus pemasok?">@csrf @method('DELETE')<button class="hz-icon-action danger"><i class="fa-solid fa-trash"></i></button></form>
                            <div class="modal fade text-start" id="edit{{ $p->id }}" tabindex="-1"><div class="modal-dialog"><div class="modal-content rounded-4 border-0">
                                <form method="POST" action="{{ route('admin.pemasok.update', $p) }}">@csrf @method('PUT')
                                    <div class="modal-header border-0"><h5 class="modal-title">Ubah Pemasok</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                    <div class="modal-body">
                                        <div class="mb-2"><label class="form-label-hz">Nama</label><input name="nama" class="form-control-hz" value="{{ $p->nama }}" required></div>
                                        <div class="mb-2"><label class="form-label-hz">Telepon</label><input name="telepon" class="form-control-hz" value="{{ $p->telepon }}"></div>
                                        <div class="mb-2"><label class="form-label-hz">Alamat</label><textarea name="alamat" class="form-control-hz">{{ $p->alamat }}</textarea></div>
                                    </div>
                                    <div class="modal-footer border-0"><button class="btn-hz">Simpan</button></div>
                                </form>
                            </div></div></div>
                        </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-hz-gray py-4">Belum ada pemasok.</td></tr>
                @endforelse
                </tbody>
            </table>
            {{ $pemasok->links() }}
        </div>
    </div>
    @if($admin)
    <div class="col-xl-4">
        <div class="hz-card">
            <h4 class="hz-card-title mb-3">Tambah Pemasok</h4>
            <form method="POST" action="{{ route('admin.pemasok.store') }}">@csrf
                <div class="mb-2"><label class="form-label-hz">Nama</label><input name="nama" class="form-control-hz" required></div>
                <div class="mb-2"><label class="form-label-hz">Telepon / WA</label><input name="telepon" class="form-control-hz"></div>
                <div class="mb-3"><label class="form-label-hz">Alamat</label><textarea name="alamat" class="form-control-hz" rows="2"></textarea></div>
                <button class="btn-hz w-100 justify-content-center"><i class="fa-solid fa-plus"></i> Tambah</button>
            </form>
        </div>
    </div>
    @endif
</div>
@endsection
