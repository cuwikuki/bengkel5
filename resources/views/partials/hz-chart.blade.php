{{-- Grafik batang bertumpuk SVG (online + kasir) tanpa library eksternal. $data = [['label','online','kasir'], ...] --}}
@php
    $data = collect($data);
    $w = 700; $h = 250; $pl = 54; $pb = 26; $pt = 10;
    $maks = max(1, $data->max(fn ($d) => $d['online'] + $d['kasir']));
    $langkah = pow(10, max(0, floor(log10($maks)) ));
    $atas = ceil($maks / $langkah) * $langkah;
    $n = max(1, $data->count());
    $lebarKolom = ($w - $pl) / $n;
    $lebarBatang = min(26, $lebarKolom * 0.55);
    $tinggi = fn ($v) => ($h - $pb - $pt) * $v / $atas;
    $fmt = fn ($v) => $v >= 1000000 ? round($v / 1000000, 1).'jt' : ($v >= 1000 ? round($v / 1000).'rb' : $v);
@endphp
<svg viewBox="0 0 {{ $w }} {{ $h }}" class="hz-chart" preserveAspectRatio="none" role="img" aria-label="Grafik pendapatan">
    @for($g = 0; $g <= 4; $g++)
        @php $y = $h - $pb - ($h - $pb - $pt) * $g / 4; @endphp
        <line x1="{{ $pl }}" x2="{{ $w }}" y1="{{ $y }}" y2="{{ $y }}" stroke="#E9EDF7" stroke-dasharray="4 4"/>
        <text x="{{ $pl - 8 }}" y="{{ $y + 4 }}" text-anchor="end">{{ $fmt($atas * $g / 4) }}</text>
    @endfor
    @foreach($data as $i => $d)
        @php
            $x = $pl + $lebarKolom * $i + ($lebarKolom - $lebarBatang) / 2;
            $hk = $tinggi($d['kasir']); $ho = $tinggi($d['online']);
            $yk = $h - $pb - $hk; $yo = $yk - $ho;
        @endphp
        <g>
            <title>{{ $d['label'] }} — Online {{ rupiah($d['online']) }} · Kasir {{ rupiah($d['kasir']) }}</title>
            @if($hk > 0)<rect x="{{ $x }}" y="{{ $yk }}" width="{{ $lebarBatang }}" height="{{ $hk }}" fill="#6AD2FF" rx="{{ $ho > 0 ? 0 : 6 }}"/>@endif
            @if($ho > 0)<rect x="{{ $x }}" y="{{ $yo }}" width="{{ $lebarBatang }}" height="{{ $ho }}" fill="#4318FF" rx="6"/>@endif
            @if($n <= 16 || $i % ceil($n / 12) == 0)
                <text x="{{ $x + $lebarBatang / 2 }}" y="{{ $h - 8 }}" text-anchor="middle">{{ $d['label'] }}</text>
            @endif
        </g>
    @endforeach
</svg>
<div class="hz-legend mt-1"><span style="--c:#4318FF">Online</span><span style="--c:#6AD2FF">Kasir (toko)</span></div>
