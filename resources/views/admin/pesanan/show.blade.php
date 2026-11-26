@extends('layouts.admin')
@section('title', 'Pesanan '.$pesanan->nomor_pesanan)
@section('content')
@php $bayar = $pesanan->pembayaran; @endphp
<div class="row g-3">
    <div class="col-xl-8">
        <div class="hz-card">
            <div class="hz-card-header">
                <div><h4 class="hz-card-title">{{ $pesanan->nomor_pesanan }}</h4><p class="hz-card-sub">{{ tgl($pesanan->created_at, 'l, d F Y · H:i') }} · {{ $pesanan->sumber === 'kasir' ? 'Transaksi kasir' : 'Pesanan online' }}</p></div>
                <div class="d-flex gap-2">@include('partials.hz-badge', ['status' => $pesanan->status, 'label' => $pesanan->label_status])@include('partials.hz-badge', ['status' => $pesanan->status_pembayaran, 'label' => 'Bayar: '.label_status_bayar($pesanan->status_pembayaran)])</div>
            </div>
            <table class="hz-table">
                <thead><tr><th>Produk</th><th class="text-center">Qty</th><th class="text-end">Harga</th><th class="text-end">Subtotal</th></tr></thead>
                <tbody>
                @foreach($pesanan->item as $i)
                    <tr>
                        <td><div class="d-flex align-items-center gap-2">@if($i->produk)@include('partials.hz-thumb', ['produk' => $i->produk])@endif<div>{{ $i->nama_produk }}<span class="sub">stok saat ini: {{ $i->produk?->stok ?? '-' }}</span></div></div></td>
                        <td class="text-center">{{ $i->jumlah }}</td><td class="text-end">{{ rupiah($i->harga_satuan) }}</td><td class="text-end">{{ rupiah($i->subtotal) }}</td>
                    </tr>
                @endforeach
                <tr><td colspan="3" class="text-end text-hz-gray">Subtotal produk</td><td class="text-end">{{ rupiah($pesanan->subtotal_produk) }}</td></tr>
                @if($pesanan->subtotal_jasa > 0)<tr><td colspan="3" class="text-end text-hz-gray">Jasa pemasangan</td><td class="text-end">{{ rupiah($pesanan->subtotal_jasa) }}</td></tr>@endif
                @if($pesanan->ongkir > 0)<tr><td colspan="3" class="text-end text-hz-gray">Ongkir</td><td class="text-end">{{ rupiah($pesanan->ongkir) }}</td></tr>@endif
                <tr><td colspan="3" class="text-end">Total</td><td class="text-end text-brand fs-5">{{ rupiah($pesanan->total_bayar) }}</td></tr>
                </tbody>
            </table>
        </div>

        @if($pesanan->booking)
            @php $b = $pesanan->booking; @endphp
            <div class="hz-card">
                <div class="hz-card-header"><h4 class="hz-card-title">Booking Pemasangan {{ $b->nomor_booking }}</h4>@include('partials.hz-badge', ['status' => $b->status, 'label' => $b->label_status])</div>
                <p class="fw-500 mb-2"><i class="fa-regular fa-calendar text-brand"></i> {{ tgl($b->jadwal_mulai, 'l, d M Y H:i') }} · <i class="fa-solid fa-user-gear text-brand"></i> {{ $b->montir?->nama ?? 'Belum ditentukan' }} · {{ $b->jasa->pluck('nama_jasa')->implode(', ') }}</p>
                <a href="{{ route('admin.booking.show', $b) }}" class="btn-hz-light sm">Kelola booking</a>
            </div>
        @endif

        <div class="hz-card">
            <h4 class="hz-card-title mb-3">Riwayat Status</h4>
            <ul class="hz-timeline">
                @foreach($pesanan->riwayat->reverse() as $r)
                    <li><b>{{ \App\Models\Pesanan::STATUS[$r->status_akhir] ?? $r->status_akhir }}</b> <small>· {{ tgl($r->created_at, 'd M Y H:i') }} · {{ $r->pengubah?->name ?? 'Sistem' }}</small>@if($r->catatan)<div class="small fw-500">{{ $r->catatan }}</div>@endif</li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="col-xl-4">
        @if(auth()->user()->isAdmin() && ! in_array($pesanan->status, ['selesai', 'dibatalkan']))
        <div class="hz-card" style="border:2px solid #EEEAFF">
            <h4 class="hz-card-title mb-1">Perbarui Status</h4>
            <p class="hz-card-sub mb-3">Pelanggan melihat perubahan ini di halaman pelacakan.</p>
            @php
                $berikut = match($pesanan->status) {
                    'menunggu_pembayaran' => 'pembayaran_dikonfirmasi',
                    'pembayaran_dikonfirmasi' => 'diproses',
                    'diproses' => $pesanan->metode_pengiriman === 'ambil_di_toko' ? 'siap' : 'dikirim',
                    'dikirim', 'siap' => 'selesai',
                    default => null,
                };
            @endphp
            <form method="POST" action="{{ route('admin.pesanan.status', $pesanan) }}">@csrf @method('PATCH')
                <div class="mb-2"><label class="form-label-hz">Status baru</label>
                    <select name="status" class="form-select-hz" id="selStatus">
                        @foreach(\App\Models\Pesanan::STATUS as $k => $v)<option value="{{ $k }}" @selected($k === $berikut)>{{ $v }}</option>@endforeach
                    </select></div>
                <div id="blokResi" class="mb-2">
                    <div class="row g-2">
                        <div class="col-5"><label class="form-label-hz">Kurir</label><input name="kurir" class="form-control-hz sm" value="{{ $pesanan->kurir ?? ($pesanan->metode_pengiriman === 'antar_toko' ? 'Kurir Toko' : '') }}" list="kurirList"><datalist id="kurirList"><option>JNE REG</option><option>J&T Express</option><option>SiCepat</option><option>Kurir Toko</option></datalist></div>
                        <div class="col-7"><label class="form-label-hz">No. resi</label><input name="nomor_resi" class="form-control-hz sm" value="{{ $pesanan->nomor_resi }}"></div>
                    </div>
                </div>
                <div class="mb-3"><label class="form-label-hz">Catatan (opsional)</label><input name="catatan" class="form-control-hz sm" placeholder="mis. Paket sudah dikemas & difoto"></div>
                @if($pesanan->status_pembayaran !== 'lunas')<div class="hz-help mb-2"><i class="fa-solid fa-circle-info"></i> Memajukan status akan otomatis menandai pembayaran <b>lunas</b> (mis. dibayar tunai di bengkel).</div>@endif
                <button class="btn-hz w-100 justify-content-center"><i class="fa-solid fa-check"></i> Simpan Status</button>
            </form>
            <form method="POST" action="{{ route('admin.pesanan.status', $pesanan) }}" class="mt-2" data-confirm="Batalkan pesanan ini? Stok akan dikembalikan.">@csrf @method('PATCH')
                <input type="hidden" name="status" value="dibatalkan"><input type="hidden" name="catatan" value="Dibatalkan oleh admin">
                <button class="btn-hz-light w-100 justify-content-center text-hz-red">Batalkan Pesanan</button>
            </form>
        </div>
        @endif

        <div class="hz-card">
            <h4 class="hz-card-title mb-3">Pembeli</h4>
            <p class="mb-1 fw-bold">{{ $pesanan->nama_pembeli ?? $pesanan->pengguna->name }}</p>
            @if($pesanan->sumber === 'online')<p class="mb-1 small text-hz-gray">{{ $pesanan->pengguna->email }} · {{ $pesanan->pengguna->telepon }}</p>@endif
            <hr>
            <p class="mb-1"><b>Pengiriman:</b> {{ $pesanan->metode_pemasangan === 'jasa_montir' ? 'Dipasang di bengkel' : $pesanan->label_pengiriman }}</p>
            @if($pesanan->alamat_pengiriman)<p class="small fw-500 mb-1">{{ $pesanan->alamat_pengiriman }}</p>@endif
            @if($pesanan->nomor_resi)<p class="mb-1"><b>Resi:</b> {{ $pesanan->kurir }} {{ $pesanan->nomor_resi }}</p>@endif
            @if($pesanan->catatan)<p class="small fw-500 mb-0 text-hz-gray">{!! nl2br(e($pesanan->catatan)) !!}</p>@endif
        </div>
        <div class="hz-card">
            <h4 class="hz-card-title mb-3">Pembayaran</h4>
            @if($bayar)
                <table class="hz-table compact">
                    <tr><td class="text-hz-gray">Metode</td><td>{{ str_replace('_', ' ', $bayar->metode) }}</td></tr>
                    <tr><td class="text-hz-gray">Jumlah</td><td>{{ rupiah($bayar->jumlah) }}</td></tr>
                    <tr><td class="text-hz-gray">Status</td><td>@include('partials.hz-badge', ['status' => $bayar->status, 'label' => label_status_bayar($bayar->status)])</td></tr>
                    <tr><td class="text-hz-gray">Bukti</td><td>{{ $bayar->nomor_bukti ?? '-' }}<span class="sub">{{ $bayar->dibayar_pada ? tgl($bayar->dibayar_pada, 'd M H:i') : '' }}</span></td></tr>
                    <tr><td class="text-hz-gray">Verifikasi</td><td>{{ $bayar->verifikator?->name ?? '-' }}</td></tr>
                </table>
                @if(auth()->user()->isAdmin() && $bayar->status === 'menunggu' && $bayar->dibayar_pada)
                    <div class="d-flex gap-2 mt-3">
                        <form method="POST" action="{{ route('admin.pembayaran.verifikasi', $bayar) }}" class="flex-fill">@csrf @method('PATCH')<input type="hidden" name="status" value="lunas"><button class="btn-hz btn-hz-green w-100 justify-content-center sm">Verifikasi Lunas</button></form>
                        <form method="POST" action="{{ route('admin.pembayaran.verifikasi', $bayar) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="gagal"><button class="btn-hz-light sm text-hz-red">Tolak</button></form>
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
    const s = document.getElementById('selStatus');
    if (s) { const f = () => document.getElementById('blokResi').style.display = s.value === 'dikirim' ? '' : 'none'; s.addEventListener('change', f); f(); }
</script>
@endpush
