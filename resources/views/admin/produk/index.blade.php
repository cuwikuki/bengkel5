@extends('layouts.admin')
@section('title', 'Produk')
@section('content')
<div class="row g-3 mb-3">
    @foreach([['Total produk', $ringkas['total'], 'fa-box', '', ''], ['Stok menipis', $ringkas['menipis'], 'fa-arrow-trend-down', 'warn', 'menipis'], ['Stok habis', $ringkas['habis'], 'fa-ban', 'danger', 'habis'], ['Nonaktif', $ringkas['nonaktif'], 'fa-eye-slash', '', '']] as [$l, $n, $i, $c, $f])
        <div class="col-md-3 col-6"><a href="{{ $f ? route('admin.produk.index', ['stok' => $f]) : route('admin.produk.index') }}" class="hz-stat"><div class="hz-stat-icon {{ $c }}"><i class="fa-solid {{ $i }}"></i></div><div><p>{{ $l }}</p><h4>{{ $n }}</h4></div></a></div>
    @endforeach
</div>
<div class="hz-card">
    <div class="hz-card-header">
        <form class="d-flex flex-wrap gap-2">
            <input name="q" value="{{ request('q') }}" class="form-control-hz sm" placeholder="Cari nama / merek" style="width:200px">
            <select name="kategori" class="form-select-hz sm" style="width:190px" data-autosubmit>
                <option value="">Semua kategori</option>
                @foreach($kategori as $k)<option value="{{ $k->id }}" @selected(request('kategori') == $k->id)>{{ $k->nama }}</option>@endforeach
            </select>
            <select name="stok" class="form-select-hz sm" style="width:160px" data-autosubmit>
                <option value="">Semua stok</option>
                <option value="menipis" @selected(request('stok') === 'menipis')>Menipis</option>
                <option value="habis" @selected(request('stok') === 'habis')>Habis</option>
            </select>
            <button class="btn-hz-light sm"><i class="fa-solid fa-filter"></i></button>
        </form>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.produk.create') }}" class="btn-hz"><i class="fa-solid fa-plus"></i> Tambah Produk</a>
        @else
            @include('partials.owner-readonly')
        @endif
    </div>
    <div class="table-responsive">
    <table class="hz-table">
        <thead><tr><th>Produk</th><th>Kategori</th><th class="text-end">Harga</th><th class="text-end">Modal</th><th style="width:170px">Stok</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
        @forelse($produk as $p)
            <tr>
                <td>
                    <div class="d-flex align-items-center gap-3">
                        @include('partials.hz-thumb', ['produk' => $p])
                        <div><a href="{{ route('admin.produk.show', $p) }}" class="text-hz-navy">{{ $p->nama }}</a><span class="sub">{{ $p->merek }} · {{ $p->label_jenis }}</span></div>
                    </div>
                </td>
                <td class="fw-500">{{ $p->kategori?->nama }}</td>
                <td class="text-end">{{ rupiah($p->harga) }}</td>
                <td class="text-end fw-500 text-hz-gray">{{ rupiah($p->harga_modal) }}</td>
                <td>
                    <div class="d-flex justify-content-between small"><b class="{{ $p->stok == 0 ? 'text-hz-red' : '' }}">{{ $p->stok }} unit</b><span class="text-hz-gray">min {{ $p->stok_minimum }}</span></div>
                    @php($rasio = $p->stok_minimum ? $p->stok / ($p->stok_minimum * 3) * 100 : 100)
                    <div class="hz-progress mt-1"><span class="{{ $p->stok == 0 ? 'danger' : ($p->stok <= $p->stok_minimum ? 'warn' : 'ok') }}" style="width: {{ max(3, min(100, $rasio)) }}%"></span></div>
                </td>
                <td>
                    @if(! $p->aktif)<span class="hz-badge secondary">Nonaktif</span>
                    @else @include('partials.hz-badge', ['status' => $p->status_stok, 'label' => $p->label_stok]) @endif
                </td>
                <td class="text-end text-nowrap">
                    <a href="{{ route('admin.produk.show', $p) }}" class="hz-icon-action" title="Detail & riwayat stok"><i class="fa-solid fa-eye"></i></a>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.produk.edit', $p) }}" class="hz-icon-action" title="Ubah"><i class="fa-solid fa-pen"></i></a>
                        <form method="POST" action="{{ route('admin.produk.destroy', $p) }}" class="d-inline" data-confirm="Hapus produk {{ $p->nama }} dari katalog?">@csrf @method('DELETE')
                            <button class="hz-icon-action danger" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="7"><div class="empty-hz"><i class="fa-solid fa-box-open"></i><p>Tidak ada produk.</p></div></td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    {{ $produk->links() }}
</div>
@endsection
