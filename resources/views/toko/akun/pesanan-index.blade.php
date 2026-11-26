@extends('toko.akun._layout')
@section('title', 'Pesanan Saya')
@section('akun')
<div class="el-card">
    <h3 class="el-card-title">Pesanan Saya
        <form method="GET"><select name="status" class="input-el" style="height:34px;width:auto" data-autosubmit>
            <option value="">Semua status</option>
            @foreach(\App\Models\Pesanan::STATUS as $k => $v)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>@endforeach
        </select></form>
    </h3>
    @forelse($pesanan as $p)
        <div class="border p-3 mb-3">
            <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
                <div>
                    <a href="{{ route('akun.pesanan.show', $p->nomor_pesanan) }}" class="fw-bold">{{ $p->nomor_pesanan }}</a>
                    <small class="text-muted-el ms-2">{{ tgl($p->created_at, 'd M Y, H:i') }}</small>
                </div>
                @include('partials.badge', ['status' => $p->status, 'label' => $p->label_status])
            </div>
            <div class="small text-muted-el mb-2">{{ $p->item->pluck('nama_produk')->implode(', ') }}</div>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="small">
                    <i class="fa-solid {{ $p->metode_pemasangan === 'jasa_montir' ? 'fa-screwdriver-wrench' : 'fa-truck' }} text-red"></i>
                    {{ $p->metode_pemasangan === 'jasa_montir' ? 'Dipasang montir' : $p->label_pengiriman }}
                    @if($p->nomor_resi) · Resi <b>{{ $p->nomor_resi }}</b>@endif
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="text-red fw-bold">{{ rupiah($p->total_bayar) }}</span>
                    <a href="{{ route('akun.pesanan.show', $p->nomor_pesanan) }}" class="outline-btn" style="padding:6px 16px">Lacak</a>
                </div>
            </div>
        </div>
    @empty
        <div class="empty-state"><i class="fa-solid fa-box-open"></i><p>Belum ada pesanan.</p><a href="{{ route('produk.index') }}" class="primary-btn">Belanja</a></div>
    @endforelse
    {{ $pesanan->links() }}
</div>
@endsection
