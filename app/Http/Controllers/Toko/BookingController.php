<?php

namespace App\Http\Controllers\Toko;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Jasa;
use App\Models\JasaBooking;
use App\Models\KategoriJasa;
use App\Models\Pembayaran;
use App\Models\Produk;
use App\Models\RiwayatStatusBooking;
use App\Services\BookingService;
use App\Services\JadwalService;
use App\Services\Nomor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    /** F-05: form booking jadwal pemasangan & pilih montir */
    public function create(Request $request)
    {
        $kategoriJasa = KategoriJasa::with(['jasa' => fn ($q) => $q->where('tersedia', true)->orderBy('nama')])->orderBy('nama')->get();
        $tanggal = $request->filled('tanggal') ? Carbon::parse($request->tanggal) : now()->addDay();
        $montir = JadwalService::bebanMontir($tanggal);
        $kendaraan = auth()->check() && ! auth()->user()->isStaf() ? auth()->user()->kendaraan : collect();
        $produkTerkait = $request->filled('produk') ? Produk::find($request->produk) : null;

        return view('toko.booking.create', compact('kategoriJasa', 'montir', 'kendaraan', 'produkTerkait', 'tanggal'));
    }

    /** JSON slot jadwal (dipakai form booking & checkout) */
    public function slot(Request $request)
    {
        $request->validate([
            'tanggal' => ['required', 'date'],
            'durasi' => ['nullable', 'integer', 'min:15', 'max:1440'],
            'montir_id' => ['nullable', 'integer'],
        ]);
        $tanggal = Carbon::parse($request->tanggal);
        $slot = JadwalService::slot($tanggal, (int) ($request->durasi ?: 60), $request->montir_id ? (int) $request->montir_id : null);

        return response()->json([
            'libur' => JadwalService::hariLibur($tanggal),
            'slot' => collect($slot)->map(fn ($s) => ['jam' => $s['jam'], 'tersedia' => $s['tersedia'], 'montir_bebas' => $s['montir_bebas']]),
            'montir' => JadwalService::bebanMontir($tanggal)->map(fn ($m) => ['id' => $m->id, 'antrean' => $m->jumlah_antrean]),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'jasa' => ['required', 'array', 'min:1'],
            'jasa.*' => ['exists:jasa,id'],
            'kendaraan_id' => ['required', Rule::exists('kendaraan', 'id')->where('pengguna_id', auth()->id())->whereNull('deleted_at')],
            'montir_id' => ['nullable', 'exists:montir,id'],
            'tanggal' => ['required', 'date', 'after_or_equal:today'],
            'jam' => ['required', 'date_format:H:i'],
            'info_barang_pelanggan' => ['nullable', 'string', 'max:500'],
        ], [], ['kendaraan_id' => 'kendaraan', 'jam' => 'jam booking']);

        $jasa = Jasa::whereIn('id', $data['jasa'])->where('tersedia', true)->get();
        $durasi = max(30, (int) $jasa->sum('durasi_menit'));
        $mulai = Carbon::parse($data['tanggal'].' '.$data['jam']);
        $perluKonfirmasi = $jasa->contains(fn ($j) => $j->perlu_konfirmasi_harga || $j->harga === null);

        if (! JadwalService::slotTersedia($mulai, $durasi, $data['montir_id'] ?? null)) {
            throw ValidationException::withMessages(['jam' => 'Slot jadwal tersebut sudah penuh. Silakan pilih jam atau montir lain.']);
        }

        $booking = DB::transaction(function () use ($data, $jasa, $durasi, $mulai, $perluKonfirmasi) {
            $booking = Booking::create([
                'nomor_booking' => Nomor::buat('BK', 'booking', 'nomor_booking'),
                'pengguna_id' => auth()->id(),
                'jenis' => 'mandiri',
                'kendaraan_id' => $data['kendaraan_id'],
                'info_barang_pelanggan' => $data['info_barang_pelanggan'] ?? null,
                'jadwal_mulai' => $mulai,
                'jadwal_selesai' => $mulai->copy()->addMinutes($durasi),
                'montir_id' => $data['montir_id'] ?? null,
                'status' => $perluKonfirmasi ? 'menunggu_konfirmasi' : 'diajukan',
                'total_harga_jasa' => $jasa->sum('harga'),
                'perlu_konfirmasi_harga' => $perluKonfirmasi,
            ]);
            foreach ($jasa as $j) {
                JasaBooking::create([
                    'booking_id' => $booking->id, 'jasa_id' => $j->id, 'nama_jasa' => $j->nama,
                    'harga' => $j->harga ?? 0, 'durasi_menit' => $j->durasi_menit,
                ]);
            }
            RiwayatStatusBooking::create([
                'booking_id' => $booking->id, 'status_awal' => null, 'status_akhir' => $booking->status,
                'catatan' => 'Booking diajukan oleh pelanggan', 'diubah_oleh' => auth()->id(),
            ]);

            return $booking;
        });

        return redirect()->route('akun.booking.show', $booking->nomor_booking)
            ->with('sukses', "Booking <b>{$booking->nomor_booking}</b> berhasil diajukan untuk ".tgl($mulai, 'l, d M Y · H:i').'. Kami akan segera mengonfirmasi.');
    }

    public function index(Request $request)
    {
        $booking = Booking::where('pengguna_id', auth()->id())
            ->with(['jasa', 'montir', 'kendaraan'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest('jadwal_mulai')->paginate(8)->withQueryString();

        return view('toko.akun.booking-index', compact('booking'));
    }

    public function show(string $nomor)
    {
        $booking = Booking::where('pengguna_id', auth()->id())->where('nomor_booking', $nomor)
            ->with(['jasa', 'montir', 'kendaraan', 'riwayat', 'pesanan.item', 'pembayaran'])->firstOrFail();

        // posisi antrean pada hari yang sama untuk montir yang sama
        $posisi = null;
        if (in_array($booking->status, ['dikonfirmasi', 'menunggu_pengerjaan']) && $booking->montir_id) {
            $posisi = Booking::aktif()->where('montir_id', $booking->montir_id)
                ->whereDate('jadwal_mulai', $booking->jadwal_mulai->toDateString())
                ->where('jadwal_mulai', '<', $booking->jadwal_mulai)->count() + 1;
        }

        return view('toko.akun.booking-show', compact('booking', 'posisi'));
    }

    public function batal(string $nomor)
    {
        $booking = Booking::where('pengguna_id', auth()->id())->where('nomor_booking', $nomor)->firstOrFail();
        $batasJam = (int) pengaturan('batas_pembatalan_jam', 2);
        if (! $booking->bisaDibatalkanPelanggan() || now()->diffInMinutes($booking->jadwal_mulai, false) < $batasJam * 60) {
            return back()->with('error', "Booking hanya dapat dibatalkan paling lambat {$batasJam} jam sebelum jadwal dan sebelum pengerjaan dimulai.");
        }
        BookingService::ubahStatus($booking, 'dibatalkan', 'Dibatalkan oleh pelanggan');

        return back()->with('sukses', 'Booking berhasil dibatalkan.');
    }

    /** Simulasi pembayaran jasa booking mandiri */
    public function bayar(string $nomor)
    {
        $booking = Booking::where('pengguna_id', auth()->id())->where('nomor_booking', $nomor)->firstOrFail();
        abort_if($booking->jenis !== 'mandiri' || $booking->perlu_konfirmasi_harga || $booking->total_harga_jasa <= 0, 422);

        $bayar = $booking->pembayaran ?: Pembayaran::create([
            'booking_id' => $booking->id, 'metode' => 'simulasi_transfer', 'jumlah' => $booking->total_harga_jasa, 'status' => 'menunggu',
        ]);
        abort_if($bayar->status !== 'menunggu' || $bayar->dibayar_pada, 422);
        $bayar->update(['dibayar_pada' => now(), 'nomor_bukti' => 'TRF-'.strtoupper(Str::random(8)), 'catatan' => 'Simulasi transfer oleh pelanggan']);

        return back()->with('sukses', 'Bukti pembayaran simulasi terkirim, menunggu verifikasi admin.');
    }
}
