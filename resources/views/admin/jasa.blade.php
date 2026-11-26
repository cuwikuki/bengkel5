@extends('layouts.admin')
@section('title', 'Jasa Pemasangan')
@section('content')
@php($admin = auth()->user()->isAdmin())
<div class="row g-3">
    <div class="{{ $admin ? 'col-xl-8' : 'col-12' }}">
        <div class="hz-card">
            <div class="hz-card-header"><h4 class="hz-card-title">Daftar Jasa</h4>@include('partials.owner-readonly')</div>
            <div class="table-responsive">
            <table class="hz-table">
                <thead><tr><th>Jasa</th><th>Kategori</th><th class="text-end">Harga</th><th class="text-center">Durasi</th><th>Status</th>@if($admin)<th class="text-end">Aksi</th>@endif</tr></thead>
                <tbody>
                @foreach($jasa as $j)
                    <tr>
                        <td>{{ $j->nama }}<span class="sub">{{ \Illuminate\Support\Str::limit($j->deskripsi, 60) }}</span></td>
                        <td class="fw-500">{{ $j->kategori->nama }}</td>
                        <td class="text-end">{{ $j->harga ? rupiah($j->harga) : '—' }}@if($j->perlu_konfirmasi_harga)<span class="sub text-warning">perlu konfirmasi</span>@endif</td>
                        <td class="text-center">{{ $j->durasi_menit }} mnt</td>
                        <td>@if($j->tersedia)<span class="hz-badge success">Tersedia</span>@else<span class="hz-badge secondary">Nonaktif</span>@endif</td>
                        @if($admin)
                        <td class="text-end text-nowrap">
                            <button class="hz-icon-action" data-bs-toggle="modal" data-bs-target="#edit{{ $j->id }}"><i class="fa-solid fa-pen"></i></button>
                            <form method="POST" action="{{ route('admin.jasa.destroy', $j) }}" class="d-inline" data-confirm="Hapus jasa?">@csrf @method('DELETE')<button class="hz-icon-action danger"><i class="fa-solid fa-trash"></i></button></form>
                            <div class="modal fade text-start" id="edit{{ $j->id }}" tabindex="-1"><div class="modal-dialog"><div class="modal-content rounded-4 border-0">
                                <form method="POST" action="{{ route('admin.jasa.update', $j) }}">@csrf @method('PUT')
                                    <div class="modal-header border-0"><h5 class="modal-title">Ubah Jasa</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                    <div class="modal-body">@include('admin._form-jasa', ['j' => $j])</div>
                                    <div class="modal-footer border-0"><button class="btn-hz">Simpan</button></div>
                                </form>
                            </div></div></div>
                        </td>
                        @endif
                    </tr>
                @endforeach
                </tbody>
            </table>
            </div>
        </div>
    </div>
    @if($admin)
    <div class="col-xl-4">
        <div class="hz-card">
            <h4 class="hz-card-title mb-3">Tambah Jasa</h4>
            <form method="POST" action="{{ route('admin.jasa.store') }}">@csrf
                @include('admin._form-jasa', ['j' => null])
                <button class="btn-hz w-100 justify-content-center mt-2"><i class="fa-solid fa-plus"></i> Tambah</button>
            </form>
        </div>
        <div class="hz-card">
            <h4 class="hz-card-title mb-3">Kategori Jasa</h4>
            @foreach($kategoriJasa as $kj)
                <form method="POST" action="{{ route('admin.kategori-jasa.update', $kj) }}" class="d-flex gap-2 mb-2">@csrf @method('PUT')
                    <input name="nama" value="{{ $kj->nama }}" class="form-control-hz sm">
                    <button class="hz-icon-action" title="Simpan"><i class="fa-solid fa-check"></i></button>
                    <button form="hapusKj{{ $kj->id }}" class="hz-icon-action danger" title="Hapus ({{ $kj->jasa_count }} jasa)"><i class="fa-solid fa-trash"></i></button>
                </form>
                <form id="hapusKj{{ $kj->id }}" method="POST" action="{{ route('admin.kategori-jasa.destroy', $kj) }}" data-confirm="Hapus kategori jasa?">@csrf @method('DELETE')</form>
            @endforeach
            <form method="POST" action="{{ route('admin.kategori-jasa.store') }}" class="d-flex gap-2 mt-3">@csrf
                <input name="nama" class="form-control-hz sm" placeholder="Kategori baru" required>
                <button class="btn-hz sm"><i class="fa-solid fa-plus"></i></button>
            </form>
        </div>
    </div>
    @endif
</div>
@endsection
