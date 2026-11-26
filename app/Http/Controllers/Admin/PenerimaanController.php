<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetailPenerimaanBarang;
use App\Models\Pemasok;
use App\Models\PenerimaanBarang;
use App\Models\Produk;
use App\Services\Aktivitas;
use App\Services\StokService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** A3: pencatatan penerimaan barang dari nota distributor → stok bertambah otomatis */
class PenerimaanController extends Controller
{
    public function index(Request $request)
    {
        $penerimaan = PenerimaanBarang::with(['pemasok', 'pembuat'])->withCount('detail')->withSum('detail', 'jumlah')
            ->when($request->filled('dari'), fn ($q) => $q->whereDate('tanggal_terima', '>=', $request->dari))
            ->when($request->filled('sampai'), fn ($q) => $q->whereDate('tanggal_terima', '<=', $request->sampai))
            ->when($request->filled('pemasok'), fn ($q) => $q->where('pemasok_id', $request->pemasok))
            ->latest('tanggal_terima')->latest('id')->paginate(15)->withQueryString();
        $pemasok = Pemasok::orderBy('nama')->get();

        return view('admin.penerimaan.index', compact('penerimaan', 'pemasok'));
    }

    public function create()
    {
        $pemasok = Pemasok::orderBy('nama')->get();
        $produk = Produk::with('kategori')->orderBy('nama')->get(['id', 'nama', 'merek', 'stok', 'harga_modal', 'kategori_id', 'stok_minimum']);

        return view('admin.penerimaan.create', compact('pemasok', 'produk'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pemasok_id' => ['required', 'exists:pemasok,id'],
            'tanggal_terima' => ['required', 'date', 'before_or_equal:today'],
            'nomor_nota' => ['nullable', 'string', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'item' => ['required', 'array', 'min:1'],
            'item.*.produk_id' => ['required', 'exists:produk,id'],
            'item.*.jumlah' => ['required', 'integer', 'min:1'],
            'item.*.harga_modal' => ['nullable', 'numeric', 'min:0'],
            'item.*.catatan_pemeriksaan' => ['nullable', 'string', 'max:200'],
            'perbarui_modal' => ['nullable', 'boolean'],
        ]);

        $pb = DB::transaction(function () use ($data, $request) {
            $pb = PenerimaanBarang::create(collect($data)->only(['pemasok_id', 'tanggal_terima', 'nomor_nota', 'catatan'])->all() + ['dibuat_oleh' => auth()->id()]);
            foreach ($data['item'] as $i) {
                $produk = Produk::withTrashed()->findOrFail($i['produk_id']);
                DetailPenerimaanBarang::create([
                    'penerimaan_barang_id' => $pb->id, 'produk_id' => $produk->id, 'jumlah' => $i['jumlah'],
                    'harga_modal' => $i['harga_modal'] ?? 0, 'catatan_pemeriksaan' => $i['catatan_pemeriksaan'] ?? null,
                ]);
                StokService::ubah($produk, (int) $i['jumlah'], 'masuk', $pb, 'Penerimaan '.($pb->nomor_nota ?: '#'.$pb->id));
                if ($request->boolean('perbarui_modal') && ! empty($i['harga_modal'])) {
                    $produk->update(['harga_modal' => $i['harga_modal']]);
                }
            }

            return $pb;
        });
        Aktivitas::catat('penerimaan_barang', 'Mencatat penerimaan barang dari '.$pb->pemasok->nama.' ('.count($data['item']).' item)', $pb);

        return redirect()->route('admin.penerimaan.show', $pb)->with('sukses', 'Penerimaan barang tersimpan dan stok otomatis bertambah.');
    }

    public function show(PenerimaanBarang $penerimaan)
    {
        $penerimaan->load(['pemasok', 'pembuat', 'detail.produk']);

        return view('admin.penerimaan.show', compact('penerimaan'));
    }
}
