<?php

namespace App\Http\Controllers\Toko;

use App\Http\Controllers\Controller;
use App\Models\ItemKeranjang;
use App\Models\Keranjang;
use App\Models\Produk;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    private function keranjang(): Keranjang
    {
        return Keranjang::firstOrCreate(['pengguna_id' => auth()->id()]);
    }

    public function index()
    {
        $keranjang = $this->keranjang()->load(['item.produk.kategori', 'item.produk.gambarUtama']);
        $item = $keranjang->item->filter(fn ($i) => $i->produk);
        $total = $item->sum(fn ($i) => $i->jumlah * $i->produk->harga);

        return view('toko.keranjang', compact('item', 'total'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'produk_id' => ['required', 'exists:produk,id'],
            'jumlah' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);
        $produk = Produk::aktif()->findOrFail($data['produk_id']);
        $jumlah = $data['jumlah'] ?? 1;

        if ($produk->status_stok === 'habis') {
            return back()->with('error', "Maaf, {$produk->nama} sedang habis.");
        }

        $item = ItemKeranjang::firstOrNew(['keranjang_id' => $this->keranjang()->id, 'produk_id' => $produk->id]);
        $baru = ($item->exists ? $item->jumlah : 0) + $jumlah;
        if (! $produk->bisa_preorder && $baru > $produk->stok) {
            return back()->with('error', "Stok {$produk->nama} hanya tersisa {$produk->stok} unit.");
        }
        $item->jumlah = $baru;
        $item->save();

        if ($request->input('lanjut') === 'checkout') {
            return redirect()->route('checkout.index');
        }

        return back()->with('sukses', "<b>{$produk->nama}</b> masuk ke keranjang. <a href='".route('keranjang.index')."' class='fw-bold text-red'>Lihat keranjang →</a>");
    }

    public function update(Request $request, ItemKeranjang $item)
    {
        abort_unless($item->keranjang_id === $this->keranjang()->id, 403);
        $data = $request->validate(['jumlah' => ['required', 'integer', 'min:1', 'max:99']]);
        if (! $item->produk->bisa_preorder && $data['jumlah'] > $item->produk->stok) {
            return back()->with('error', "Stok {$item->produk->nama} hanya tersisa {$item->produk->stok} unit.");
        }
        $item->update($data);

        return back();
    }

    public function destroy(ItemKeranjang $item)
    {
        abort_unless($item->keranjang_id === $this->keranjang()->id, 403);
        $item->delete();

        return back()->with('sukses', 'Produk dihapus dari keranjang.');
    }
}
