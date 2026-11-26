@extends('layouts.admin')
@section('title', 'Montir')
@section('content')
@php($admin = auth()->user()->isAdmin())
<div class="hz-card">
    <div class="hz-card-header">
        <div><h4 class="hz-card-title">Tim Montir</h4><p class="hz-card-sub">Data montir internal (bukan akun login). Status pekerjaan diperbarui admin dari menu Antrean.</p></div>
        @if($admin)<button class="btn-hz" data-bs-toggle="modal" data-bs-target="#tambah"><i class="fa-solid fa-plus"></i> Tambah Montir</button>@else @include('partials.owner-readonly') @endif
    </div>
    <div class="row g-3">
        @foreach($montir as $m)
            <div class="col-xl-3 col-md-6">
                <div class="p-3 rounded-4 h-100" style="background:var(--hz-bg);{{ $m->aktif ? '' : 'opacity:.6' }}">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="hz-avatar brand" style="width:52px;height:52px">{{ collect(explode(' ', $m->nama))->map(fn($k)=>mb_substr($k,0,1))->take(2)->implode('') }}</span>
                        <div><b>{{ $m->nama }}</b><span class="d-block small text-hz-gray">{{ $m->spesialisasi ?: 'Umum' }}</span><span class="d-block small text-hz-gray"><i class="fa-solid fa-phone"></i> {{ $m->telepon ?: '-' }}</span></div>
                    </div>
                    <div class="row g-2 text-center mb-2">
                        <div class="col-6"><div class="bg-white rounded-4 p-2"><b class="d-block">{{ $m->antrean_hari_ini }}</b><small class="text-hz-gray">Antrean hari ini</small></div></div>
                        <div class="col-6"><div class="bg-white rounded-4 p-2"><b class="d-block">{{ $m->selesai_bulan_ini }}</b><small class="text-hz-gray">Selesai bln ini</small></div></div>
                    </div>
                    @if($m->sedang)<div class="small"><span class="hz-badge primary">Mengerjakan</span> {{ $m->sedang->kendaraan?->merek }} {{ $m->sedang->kendaraan?->model }}</div>
                    @elseif(! $m->aktif)<span class="hz-badge secondary">Nonaktif</span>
                    @else<span class="hz-badge success">Tersedia</span>@endif
                    @if($admin)
                        <div class="d-flex gap-2 mt-3">
                            <button class="btn-hz-light sm flex-fill justify-content-center" data-bs-toggle="modal" data-bs-target="#edit{{ $m->id }}"><i class="fa-solid fa-pen"></i> Ubah</button>
                            <form method="POST" action="{{ route('admin.montir.destroy', $m) }}" data-confirm="Hapus montir {{ $m->nama }}?">@csrf @method('DELETE')<button class="hz-icon-action danger"><i class="fa-solid fa-trash"></i></button></form>
                        </div>
                        <div class="modal fade" id="edit{{ $m->id }}" tabindex="-1"><div class="modal-dialog"><div class="modal-content rounded-4 border-0">
                            <form method="POST" action="{{ route('admin.montir.update', $m) }}">@csrf @method('PUT')
                                <div class="modal-header border-0"><h5 class="modal-title">Ubah Montir</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                <div class="modal-body">@include('admin._form-montir', ['m' => $m])</div>
                                <div class="modal-footer border-0"><button class="btn-hz">Simpan</button></div>
                            </form>
                        </div></div></div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
@if($admin)
<div class="modal fade" id="tambah" tabindex="-1"><div class="modal-dialog"><div class="modal-content rounded-4 border-0">
    <form method="POST" action="{{ route('admin.montir.store') }}">@csrf
        <div class="modal-header border-0"><h5 class="modal-title">Tambah Montir</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">@include('admin._form-montir', ['m' => null])</div>
        <div class="modal-footer border-0"><button class="btn-hz">Tambah</button></div>
    </form>
</div></div></div>
@endif
@endsection
