@php
    $tahap = \App\Models\Booking::TAHAPAN;
    $ikon = ['diajukan' => 'fa-paper-plane', 'dikonfirmasi' => 'fa-calendar-check', 'menunggu_pengerjaan' => 'fa-hourglass-half', 'sedang_dikerjakan' => 'fa-screwdriver-wrench', 'pengecekan' => 'fa-clipboard-check', 'selesai' => 'fa-car-side'];
    $label = ['diajukan' => 'Diajukan', 'dikonfirmasi' => 'Dikonfirmasi', 'menunggu_pengerjaan' => 'Menunggu', 'sedang_dikerjakan' => 'Dikerjakan', 'pengecekan' => 'Pengecekan', 'selesai' => 'Siap Diambil'];
    $status = $booking->status === 'menunggu_konfirmasi' ? 'diajukan' : $booking->status;
    $idx = array_search($status, $tahap);
    $idx = $idx === false ? -1 : $idx;
    $persen = max(0, $idx) / (count($tahap) - 1) * 88;
@endphp
@if(in_array($booking->status, ['dibatalkan', 'ditolak']))
    <div class="alert alert-danger alert-el mb-2"><i class="fa-solid fa-ban"></i> Booking {{ strtolower($booking->label_status) }}.
        @if($booking->catatan_admin) Catatan: {{ $booking->catatan_admin }} @endif</div>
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
