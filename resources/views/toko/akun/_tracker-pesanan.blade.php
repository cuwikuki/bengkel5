@php
    $tahap = $pesanan->tahapanPelacakan();
    $ikon = ['menunggu_pembayaran' => 'fa-wallet', 'pembayaran_dikonfirmasi' => 'fa-circle-check', 'diproses' => 'fa-box', 'dikirim' => 'fa-truck-fast', 'siap' => 'fa-store', 'selesai' => 'fa-flag-checkered'];
    $label = ['menunggu_pembayaran' => 'Bayar', 'pembayaran_dikonfirmasi' => 'Dikonfirmasi', 'diproses' => 'Dikemas', 'dikirim' => 'Dikirim', 'siap' => 'Siap Diambil', 'selesai' => 'Selesai'];
    $idx = array_search($pesanan->status, $tahap);
    $idx = $idx === false ? -1 : $idx;
    $persen = count($tahap) > 1 ? max(0, $idx) / (count($tahap) - 1) * 88 : 0;
@endphp
@if($pesanan->status === 'dibatalkan')
    <div class="alert alert-danger alert-el mb-2"><i class="fa-solid fa-ban"></i> Pesanan ini telah dibatalkan.</div>
@else
    <div class="tracker">
        <div class="tr-progress" style="width: {{ $persen }}%"></div>
        @foreach($tahap as $i => $t)
            <div class="tr-step {{ $i <= $idx ? 'done' : '' }} {{ $i === $idx ? 'current' : '' }}">
                <div class="tr-dot"><i class="fa-solid {{ $ikon[$t] }}"></i></div>
                <div class="tr-label">{{ $label[$t] }}</div>
            </div>
        @endforeach
    </div>
@endif
