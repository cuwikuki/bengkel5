@extends('layouts.admin')
@section('title', 'Kategori Produk')
@section('content')
@php($admin = auth()->user()->isAdmin())
<div class="row g-3">
    <div class="{{ $admin ? 'col-xl-8' : 'col-12' }}">
        <div class="hz-card">
            <div class="hz-card-header"><h4 class="hz-card-title">Daftar Kategori</h4>@include('partials.owner-readonly')</div>
            <div class="row g-3">
                @foreach($kategori as $k)
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-3 p-3 rounded-4" style="background:var(--hz-bg)">
                            <div class="hz-stat-icon" style="width:48px;height:48px;border-radius:50%;background:#fff;display:flex;align-items:center;justify-content:center;color:var(--hz-brand)"><i class="{{ $k->ikon_kelas }}"></i></div>
                            <div class="flex-grow-1"><b>{{ $k->nama }}</b><span class="d-block small text-hz-gray">{{ $k->produk_count }} produk · {{ \Illuminate\Support\Str::limit($k->deskripsi, 40) }}</span></div>
                            @if($admin)
                                <button class="hz-icon-action" data-bs-toggle="modal" data-bs-target="#edit{{ $k->id }}"><i class="fa-solid fa-pen"></i></button>
                                <form method="POST" action="{{ route('admin.kategori.destroy', $k) }}" data-confirm="Hapus kategori {{ $k->nama }}?">@csrf @method('DELETE')<button class="hz-icon-action danger"><i class="fa-solid fa-trash"></i></button></form>
                            @endif
                        </div>
                    </div>
                    @if($admin)
                    <div class="modal fade" id="edit{{ $k->id }}" tabindex="-1"><div class="modal-dialog"><div class="modal-content rounded-4 border-0">
                        <form method="POST" action="{{ route('admin.kategori.update', $k) }}">@csrf @method('PUT')
                            <div class="modal-header border-0"><h5 class="modal-title">Ubah Kategori</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                            <div class="modal-body">@include('admin._form-kategori', ['k' => $k])</div>
                            <div class="modal-footer border-0"><button class="btn-hz">Simpan</button></div>
                        </form>
                    </div></div></div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
    @if($admin)
    <div class="col-xl-4">
        <div class="hz-card">
            <h4 class="hz-card-title mb-3">Tambah Kategori</h4>
            <form method="POST" action="{{ route('admin.kategori.store') }}">@csrf
                @include('admin._form-kategori', ['k' => null])
                <button class="btn-hz w-100 justify-content-center mt-2"><i class="fa-solid fa-plus"></i> Tambah</button>
            </form>
        </div>
    </div>
    @endif
</div>
@endsection
