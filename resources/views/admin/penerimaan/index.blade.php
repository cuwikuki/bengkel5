@extends('layouts.admin')
@section('title', 'Barang Masuk')
@section('content')
<div class="hz-card">
    <div class="hz-card-header">
        <form class="d-flex flex-wrap gap-2 align-items-center">
            <select name="pemasok" class="form-select-hz sm" style="width:220px" data-autosubmit>
                <option value="">Semua pemasok</option>@foreach($pemasok as $p)<option value="{{ $p->id }}" @selected(request('pemasok') == $p->id)>{{ $p->nama }}</option>@endforeach
            </select>
            <input type="date" name="dari" value="{{ request('dari') }}" class="form-control-hz sm" style="width:160px">
            <span class="text-hz-gray">s/d</span>
            <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control-hz sm" style="width:160px">
            <button class="btn-hz-light sm"><i class="fa-solid fa-filter"></i> Filter</button>
        </form>
        @if(auth()->user()->isAdmin())<a href="{{ route('admin.penerimaan.create') }}" class="btn-hz"><i class="fa-solid fa-plus"></i> Catat Barang Masuk</a>@else @include('partials.owner-readonly') @endif
    </div>
    <div class="table-responsive">
    <table class="hz-table">
        <thead><tr><th>Tanggal</th><th>No. Nota</th><th>Pemasok</th><th class="text-center">Item</th><th class="text-center">Total unit</th><th>Dicatat oleh</th><th></th></tr></thead>
        <tbody>
        @forelse($penerimaan as $p)
            <tr>
                <td>{{ tgl($p->tanggal_terima) }}</td>
                <td>{{ $p->nomor_nota ?: '-' }}</td>
                <td class="fw-500">{{ $p->pemasok->nama }}</td>
                <td class="text-center">{{ $p->detail_count }}</td>
                <td class="text-center text-hz-green">+{{ $p->detail_sum_jumlah }}</td>
                <td class="fw-500">{{ $p->pembuat?->name ?? '-' }}</td>
                <td class="text-end"><a href="{{ route('admin.penerimaan.show', $p) }}" class="hz-icon-action"><i class="fa-solid fa-eye"></i></a></td>
            </tr>
        @empty
            <tr><td colspan="7"><div class="empty-hz"><i class="fa-solid fa-truck-ramp-box"></i><p>Belum ada penerimaan barang.</p></div></td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    {{ $penerimaan->links() }}
</div>
@endsection
