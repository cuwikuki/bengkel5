@extends('toko.akun._layout')
@section('title', 'Pesanan '.$pesanan->nomor_pesanan)
@section('akun')
<div class="el-card">
    <h3 class="el-card-title">
        <span>Pesanan {{ $pesanan->nomor_pesanan }} <small class="text-muted-el fw-normal" style="font-size:12px">· {{ tgl($pesanan->created_at, 'd M Y H:i') }}</small></span>
        @include('partials.badge', ['status' => $pesanan->status, 'label' => $pesanan->label_status])
    </h3>
    @include('toko.akun._tracker-pesanan')

    @if($pesanan->nomor_resi)
        <div class="alert alert-info alert-el mt-3 mb-0 d-flex justify-content-between flex-wrap gap-2">
            <span><i class="fa-solid fa-truck-fast"></i> Dikirim via <b>{{ $pesanan->kurir }}</b> · No. Resi <b id="resi">{{ $pesanan->nomor_resi }}</b></span>
            <button class="btn btn-sm btn-outline-secondary" onclick="navigator.clipboard.writeText('{{ $pesanan->nomor_resi }}');this.innerText='Tersalin'">Salin resi</button>
        </div>
    @endif

    <div class="d-flex flex-wrap gap-2 mt-3">
        @if(in_array($pesanan->status, ['dikirim', 'siap']))
            <form method="POST" action="{{ route('akun.pesanan.terima', $pesanan->nomor_pesanan) }}">@csrf
                <button class="primary-btn btn-sm-el"><i class="fa-solid fa-check"></i> Pesanan Sudah Diterima</button>
            </form>
        @endif
        @if($pesanan->bisaDibatalkanPelanggan())
            <form method="POST" action="{{ route('akun.pesanan.batal', $pesanan->nomor_pesanan) }}" onsubmit="return confirm('Batalkan pesanan ini? Stok akan dikembalikan.')">@csrf
                <button class="outline-btn" style="padding:8px 18px">Batalkan Pesanan</button>
            </form>
        @endif
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="el-card">
            <h3 class="el-card-title">Barang</h3>
            @foreach($pesanan->item as $i)
                <div class="d-flex gap-3 align-items-center border-bottom py-2">
                    <div style="width:56px">@if($i->produk)@include('partials.gambar-produk', ['produk' => $i->produk, 'kelas' => 'ph-sm'])@endif</div>
                    <div class="flex-grow-1">
                        <div class="fw-bold small text-uppercase">{{ $i->nama_produk }}</div>
                        <small class="text-muted-el">{{ $i->jumlah }} × {{ rupiah($i->harga_satuan) }}</small>
                    </div>
                    <b>{{ rupiah($i->subtotal) }}</b>
                </div>
            @endforeach
            <div class="order-col d-flex justify-content-between pt-3"><span>Subtotal produk</span><span>{{ rupiah($pesanan->subtotal_produk) }}</span></div>
            @if($pesanan->subtotal_jasa > 0)<div class="d-flex justify-content-between"><span>Jasa pemasangan</span><span>{{ rupiah($pesanan->subtotal_jasa) }}</span></div>@endif
            @if($pesanan->ongkir > 0)<div class="d-flex justify-content-between"><span>Ongkos kirim</span><span>{{ rupiah($pesanan->ongkir) }}</span></div>@endif
            <div class="d-flex justify-content-between mt-2"><b class="text-uppercase">Total</b><span class="order-total text-red fw-bold fs-5">{{ rupiah($pesanan->total_bayar) }}</span></div>
        </div>

        @if($pesanan->booking)
            @php($b = $pesanan->booking)
            <div class="el-card">
                <h3 class="el-card-title">Pemasangan oleh Montir @include('partials.badge', ['status' => $b->status, 'label' => $b->label_status])</h3>
                <p class="small mb-2"><i class="fa-regular fa-calendar text-red"></i> {{ tgl($b->jadwal_mulai, 'l, d M Y · H:i') }} · <i class="fa-solid fa-user-gear text-red"></i> {{ $b->montir?->nama ?? 'Ditentukan admin' }}</p>
                <p class="small text-muted-el">{{ $b->jasa->pluck('nama_jasa')->implode(', ') }}</p>
                <a class="outline-btn" style="padding:6px 16px" href="{{ route('akun.booking.show', $b->nomor_booking) }}">Pantau progres pengerjaan</a>
            </div>
        @endif
    </div>
    <div class="col-lg-5">
        <div class="el-card">
            <h3 class="el-card-title">Pembayaran</h3>
            @php($bayar = $pesanan->pembayaran)
            <div class="d-flex justify-content-between small mb-1"><span>Metode</span><b>{{ ['bayar_di_bengkel' => 'Bayar di bengkel', 'tunai' => 'Tunai', 'qris' => 'QRIS', 'transfer' => 'Transfer'][$bayar?->metode] ?? 'Transfer (simulasi)' }}</b></div>
            <div class="d-flex justify-content-between small mb-1"><span>Status</span>@include('partials.badge', ['status' => $pesanan->status_pembayaran, 'label' => label_status_bayar($pesanan->status_pembayaran)])</div>
            @if($bayar?->nomor_bukti)<div class="d-flex justify-content-between small"><span>Bukti</span><code>{{ $bayar->nomor_bukti }}</code></div>@endif

            @if($bayar && $bayar->status === 'menunggu' && $bayar->metode === 'simulasi_transfer' && $pesanan->status !== 'dibatalkan')
                @if(! $bayar->dibayar_pada)
                    <div class="alert alert-warning alert-el small mt-3 mb-2">Transfer <b>{{ rupiah($pesanan->total_bayar) }}</b> ke<br><b>{{ pengaturan('rekening_transfer') }}</b></div>
                    <form method="POST" action="{{ route('akun.pesanan.bayar', $pesanan->nomor_pesanan) }}">@csrf
                        <button class="primary-btn btn-sm-el w-100"><i class="fa-solid fa-money-bill-transfer"></i> Saya Sudah Transfer (Simulasi)</button>
                    </form>
                @else
                    <div class="alert alert-info alert-el small mt-3 mb-0"><i class="fa-solid fa-hourglass-half"></i> Menunggu verifikasi admin.</div>
                @endif
            @elseif($bayar && $bayar->metode === 'bayar_di_bengkel' && $pesanan->status_pembayaran === 'menunggu' && $pesanan->status !== 'dibatalkan')
                <div class="alert alert-info alert-el small mt-3 mb-0">Silakan bayar di kasir saat datang ke bengkel.</div>
            @endif
        </div>
        <div class="el-card">
            <h3 class="el-card-title">Pengiriman</h3>
            <p class="small mb-1"><b>{{ $pesanan->label_pengiriman }}</b></p>
            <p class="small text-muted-el mb-0">{{ $pesanan->alamat_pengiriman ?: pengaturan('alamat') }}</p>
        </div>
        <div class="el-card">
            <h3 class="el-card-title">Riwayat Status</h3>
            <ul class="history-list">
                @foreach($pesanan->riwayat->reverse() as $r)
                    <li><b class="small">{{ \App\Models\Pesanan::STATUS[$r->status_akhir] ?? $r->status_akhir }}</b><br><small>{{ tgl($r->created_at, 'd M Y H:i') }}</small>
                        @if($r->catatan)<div class="small">{{ $r->catatan }}</div>@endif</li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection
