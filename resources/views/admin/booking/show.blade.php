@extends('layouts.admin')
@section('title', 'Booking '.$booking->nomor_booking)
@section('content')
@php($admin = auth()->user()->isAdmin())
<div class="row g-3">
    <div class="col-xl-8">
        <div class="hz-card">
            <div class="hz-card-header">
                <div><h4 class="hz-card-title">{{ $booking->nomor_booking }}</h4><p class="hz-card-sub">{{ $booking->jenis === 'mandiri' ? 'Booking jasa mandiri' : 'Booking bersama pesanan '.$booking->pesanan?->nomor_pesanan }} · diajukan {{ $booking->created_at->diffForHumans() }}</p></div>
                @include('partials.hz-badge', ['status' => $booking->status, 'label' => $booking->label_status])
            </div>
            <div class="row g-3">
                @foreach([
                    ['fa-regular fa-calendar', 'Jadwal', tgl($booking->jadwal_mulai, 'D, d M Y'), $booking->jadwal_mulai->format('H:i').' – '.$booking->jadwal_selesai->format('H:i')],
                    ['fa-solid fa-user-gear', 'Montir', $booking->montir?->nama ?? 'Belum ditentukan', $booking->montir?->spesialisasi],
                    ['fa-solid fa-car-side', 'Kendaraan', $booking->kendaraan ? $booking->kendaraan->merek.' '.$booking->kendaraan->model : '-', $booking->kendaraan?->plat_nomor],
                    ['fa-solid fa-stopwatch', 'Estimasi selesai', $booking->estimasi_selesai ? tgl($booking->estimasi_selesai, 'H:i') : '-', $booking->waktu_mulai ? 'mulai '.tgl($booking->waktu_mulai, 'H:i') : null],
                ] as [$i, $l, $v, $s])
                    <div class="col-md-3 col-6"><div class="p-3 rounded-4 h-100" style="background:var(--hz-bg)"><i class="{{ $i }} text-brand"></i><span class="d-block small text-hz-gray mt-1">{{ $l }}</span><b>{{ $v }}</b><span class="d-block small text-hz-gray">{{ $s }}</span></div></div>
                @endforeach
            </div>
        </div>
        <div class="hz-card">
            <h4 class="hz-card-title mb-3">Instruksi Kerja</h4>
            <table class="hz-table">
                <thead><tr><th>Jasa</th><th class="text-center">Durasi</th><th class="text-end">Harga</th></tr></thead>
                <tbody>
                @foreach($booking->jasa as $j)
                    <tr><td>{{ $j->nama_jasa }}</td><td class="text-center">{{ $j->durasi_menit }} mnt</td><td class="text-end">{{ $j->gratis ? 'Gratis' : ($j->harga > 0 ? rupiah($j->harga) : 'Perlu ditetapkan') }}</td></tr>
                @endforeach
                <tr><td colspan="2" class="text-end">Total jasa</td><td class="text-end text-brand">{{ rupiah($booking->total_harga_jasa) }}</td></tr>
                </tbody>
            </table>
            @if($booking->pesanan)
                <p class="fw-bold mt-3 mb-1">Barang yang dipasang (dari pesanan <a href="{{ route('admin.pesanan.show', $booking->pesanan) }}">{{ $booking->pesanan->nomor_pesanan }}</a>)</p>
                <ul class="fw-500 mb-0">@foreach($booking->pesanan->item as $i)<li>{{ $i->jumlah }}× {{ $i->nama_produk }}</li>@endforeach</ul>
            @endif
            @if($booking->info_barang_pelanggan)<p class="fw-bold mt-3 mb-1">Catatan barang dari pelanggan</p><p class="fw-500 mb-0">{{ $booking->info_barang_pelanggan }}</p>@endif
            @if($booking->catatan_admin)<p class="fw-bold mt-3 mb-1">Catatan admin</p><p class="fw-500 mb-0">{{ $booking->catatan_admin }}</p>@endif
        </div>
        <div class="hz-card">
            <h4 class="hz-card-title mb-3">Riwayat Status</h4>
            <ul class="hz-timeline">
                @foreach($booking->riwayat->reverse() as $r)
                    <li><b>{{ \App\Models\Booking::STATUS[$r->status_akhir] ?? $r->status_akhir }}</b> <small>· {{ tgl($r->created_at, 'd M Y H:i') }} · {{ $r->pengubah?->name ?? 'Sistem' }}</small>@if($r->catatan)<div class="small fw-500">{{ $r->catatan }}</div>@endif</li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="hz-card">
            <h4 class="hz-card-title mb-2">Pelanggan</h4>
            <b>{{ $booking->pengguna->name }}</b>
            <p class="small text-hz-gray mb-2">{{ $booking->pengguna->email }} · {{ $booking->pengguna->telepon }}</p>
            @if($booking->pengguna->telepon)
                <a target="_blank" rel="noopener" href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/\D/', '', $booking->pengguna->telepon)) }}?text={{ urlencode('Halo '.$booking->pengguna->name.', update booking '.$booking->nomor_booking.': '.$booking->label_status) }}" class="btn-hz-light sm"><i class="fa-brands fa-whatsapp"></i> Kirim update via WA</a>
            @endif
        </div>

        @if($admin)
            @if(in_array($booking->status, ['diajukan', 'menunggu_konfirmasi', 'dikonfirmasi', 'menunggu_pengerjaan']))
            <div class="hz-card" style="border:2px solid #EEEAFF">
                <h4 class="hz-card-title mb-1">{{ in_array($booking->status, ['diajukan', 'menunggu_konfirmasi']) ? 'Konfirmasi Booking' : 'Atur Jadwal & Montir' }}</h4>
                <p class="hz-card-sub mb-3">Sistem menolak jadwal yang bentrok dengan antrean montir.</p>
                <form method="POST" action="{{ route('admin.booking.aksi', $booking) }}">@csrf @method('PATCH')
                    <input type="hidden" name="aksi" value="{{ in_array($booking->status, ['diajukan', 'menunggu_konfirmasi']) ? 'konfirmasi' : 'ubah_jadwal' }}">
                    <div class="mb-2"><label class="form-label-hz">Montir</label>
                        <select name="montir_id" class="form-select-hz" required>
                            <option value="">— pilih montir —</option>
                            @foreach($montir as $m)<option value="{{ $m->id }}" @selected(old('montir_id', $booking->montir_id) == $m->id)>{{ $m->nama }} · {{ $m->jumlah_antrean }} antrean · {{ $m->spesialisasi }}</option>@endforeach
                        </select></div>
                    <div class="row g-2 mb-2">
                        <div class="col-7"><label class="form-label-hz">Tanggal</label><input type="date" name="tanggal" class="form-control-hz sm" value="{{ $booking->jadwal_mulai->toDateString() }}"></div>
                        <div class="col-5"><label class="form-label-hz">Jam</label><input type="time" name="jam" class="form-control-hz sm" value="{{ $booking->jadwal_mulai->format('H:i') }}" step="1800"></div>
                    </div>
                    @foreach($booking->jasa as $j)
                        @if(! $j->gratis && ($booking->perlu_konfirmasi_harga || $j->harga <= 0))
                            <div class="mb-2"><label class="form-label-hz">Harga: {{ $j->nama_jasa }}</label><input type="number" name="harga[{{ $j->id }}]" class="form-control-hz sm" value="{{ $j->harga > 0 ? (int) $j->harga : '' }}" min="0" step="5000" required></div>
                        @endif
                    @endforeach
                    <div class="mb-3"><label class="form-label-hz">Catatan untuk pelanggan</label><input name="catatan_admin" class="form-control-hz sm" placeholder="opsional"></div>
                    <button class="btn-hz w-100 justify-content-center"><i class="fa-solid fa-calendar-check"></i> {{ in_array($booking->status, ['diajukan', 'menunggu_konfirmasi']) ? 'Konfirmasi' : 'Simpan Jadwal' }}</button>
                </form>
                @if(in_array($booking->status, ['diajukan', 'menunggu_konfirmasi']))
                    <form method="POST" action="{{ route('admin.booking.aksi', $booking) }}" class="mt-2 d-flex gap-2" data-confirm="Tolak booking ini?">@csrf @method('PATCH')
                        <input type="hidden" name="aksi" value="tolak"><input name="catatan_admin" class="form-control-hz sm" placeholder="Alasan penolakan">
                        <button class="btn-hz-light sm text-hz-red">Tolak</button>
                    </form>
                @endif
            </div>
            @endif

            @if(in_array($booking->status, ['dikonfirmasi', 'menunggu_pengerjaan', 'sedang_dikerjakan', 'pengecekan']))
            <div class="hz-card">
                <h4 class="hz-card-title mb-1">Status Pengerjaan</h4>
                <p class="hz-card-sub mb-3">Perbarui setiap tahap agar pelanggan tidak perlu bertanya.</p>
                @include('admin.booking._tombol-progres', ['b' => $booking, 'besar' => true])
            </div>
            @endif
        @else
            <div class="mb-3">@include('partials.owner-readonly')</div>
        @endif

        @if($booking->jenis === 'mandiri' && $booking->total_harga_jasa > 0)
        <div class="hz-card">
            <h4 class="hz-card-title mb-2">Pembayaran Jasa</h4>
            @php($bayar = $booking->pembayaran)
            @if($bayar && $bayar->status === 'lunas')
                <span class="hz-badge success">Lunas</span> <span class="small text-hz-gray">{{ $bayar->metode }} · {{ tgl($bayar->diverifikasi_pada, 'd M H:i') }}</span>
            @else
                <p class="small fw-500 mb-2">{{ $bayar?->dibayar_pada ? 'Pelanggan mengirim bukti transfer '.$bayar->nomor_bukti : 'Belum dibayar. Bayar di kasir setelah pengerjaan selesai.' }}</p>
                @if($admin)
                    <form method="POST" action="{{ route('admin.booking.aksi', $booking) }}">@csrf @method('PATCH')<input type="hidden" name="aksi" value="lunas">
                        <button class="btn-hz btn-hz-green sm w-100 justify-content-center"><i class="fa-solid fa-money-bill"></i> Tandai Lunas {{ rupiah($booking->total_harga_jasa) }}</button></form>
                @endif
            @endif
        </div>
        @endif
    </div>
</div>
@endsection
