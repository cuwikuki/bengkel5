{{-- Tombol aksi status pengerjaan (C4). $b = booking, $besar = tampilan lebar --}}
@php($besar = $besar ?? false)
<div class="d-flex flex-wrap gap-2 {{ $besar ? 'flex-column' : '' }}">
    @if($b->status === 'dikonfirmasi')
        <form method="POST" action="{{ route('admin.booking.aksi', $b) }}">@csrf @method('PATCH')<input type="hidden" name="aksi" value="tiba">
            <button class="btn-hz-light sm {{ $besar ? 'w-100 justify-content-center' : '' }}"><i class="fa-solid fa-car"></i> Kendaraan tiba</button></form>
    @endif
    @if(in_array($b->status, ['dikonfirmasi', 'menunggu_pengerjaan']))
        <form method="POST" action="{{ route('admin.booking.aksi', $b) }}" class="{{ $besar ? 'd-flex gap-2' : '' }}">@csrf @method('PATCH')<input type="hidden" name="aksi" value="mulai">
            @if($besar)<input type="number" name="estimasi_menit" class="form-control-hz sm" style="width:120px" value="{{ max(30, $b->jasa->sum('durasi_menit')) }}" min="5" title="Estimasi (menit)">@endif
            <button class="btn-hz sm {{ $besar ? 'flex-fill justify-content-center' : '' }}"><i class="fa-solid fa-play"></i> Mulai kerjakan</button></form>
    @endif
    @if($b->status === 'sedang_dikerjakan')
        <form method="POST" action="{{ route('admin.booking.aksi', $b) }}">@csrf @method('PATCH')<input type="hidden" name="aksi" value="pengecekan">
            <button class="btn-hz btn-hz-orange sm {{ $besar ? 'w-100 justify-content-center' : '' }}"><i class="fa-solid fa-clipboard-check"></i> Pengecekan akhir</button></form>
    @endif
    @if(in_array($b->status, ['sedang_dikerjakan', 'pengecekan']))
        <form method="POST" action="{{ route('admin.booking.aksi', $b) }}">@csrf @method('PATCH')<input type="hidden" name="aksi" value="selesai">
            <button class="btn-hz btn-hz-green sm {{ $besar ? 'w-100 justify-content-center' : '' }}"><i class="fa-solid fa-flag-checkered"></i> Selesai</button></form>
    @endif
    @if($besar && in_array($b->status, ['dikonfirmasi', 'menunggu_pengerjaan']))
        <form method="POST" action="{{ route('admin.booking.aksi', $b) }}" data-confirm="Batalkan booking ini?">@csrf @method('PATCH')<input type="hidden" name="aksi" value="batal">
            <button class="btn-hz-light sm w-100 justify-content-center text-hz-red">Batalkan</button></form>
    @endif
</div>
