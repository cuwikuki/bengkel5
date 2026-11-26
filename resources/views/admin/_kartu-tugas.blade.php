<div class="hz-task st-{{ $b->status }}">
    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
        <b>{{ $b->jadwal_mulai->format('H:i') }}–{{ $b->jadwal_selesai->format('H:i') }}</b>
        @include('partials.hz-badge', ['status' => $b->status, 'label' => $b->label_status])
    </div>
    <a href="{{ route('admin.booking.show', $b) }}" class="fw-bold text-hz-navy d-block">{{ $b->kendaraan ? $b->kendaraan->merek.' '.$b->kendaraan->model : 'Kendaraan -' }} <span class="text-hz-gray fw-500 small">{{ $b->kendaraan?->plat_nomor }}</span></a>
    <div class="small text-hz-gray mb-1">{{ $b->pengguna->name }} · {{ $b->nomor_booking }}</div>
    <div class="small fw-500 mb-1"><i class="fa-solid fa-wrench text-brand"></i> {{ $b->jasa->pluck('nama_jasa')->implode(', ') }}</div>
    @if($b->pesanan)<div class="small fw-500 mb-1"><i class="fa-solid fa-box text-brand"></i> {{ $b->pesanan->item->map(fn($i) => $i->jumlah.'× '.$i->nama_produk)->implode(', ') }}</div>
    @elseif($b->info_barang_pelanggan)<div class="small fw-500 mb-1"><i class="fa-solid fa-box text-brand"></i> {{ $b->info_barang_pelanggan }}</div>@endif
    @if($b->status === 'sedang_dikerjakan' && $b->estimasi_selesai)<div class="small text-brand fw-bold mb-1"><i class="fa-solid fa-stopwatch"></i> Estimasi selesai {{ $b->estimasi_selesai->format('H:i') }}</div>@endif
    @if(auth()->user()->isAdmin())
        @if(in_array($b->status, ['diajukan', 'menunggu_konfirmasi']) || ! $b->montir_id)
            <a href="{{ route('admin.booking.show', $b) }}" class="btn-hz-light sm mt-1">Konfirmasi &amp; atur montir</a>
        @else
            <div class="mt-2">@include('admin.booking._tombol-progres', ['b' => $b])</div>
        @endif
    @endif
</div>
