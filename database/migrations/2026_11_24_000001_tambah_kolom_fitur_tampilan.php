<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Kolom tambahan untuk mendukung fitur pada rancangan IMK:
 * - F-03 Katalog & filter kompatibilitas kendaraan (produk.merek, jenis_kendaraan, kompatibilitas)
 * - F-04 Stok real-time + waktu pembaruan terakhir (produk.stok_diperbarui_pada, bisa_preorder)
 * - F-08 Pelacakan pengiriman online (pesanan.metode_pengiriman, kurir, nomor_resi, dst.)
 * - F-05 Pemilihan montir (montir.spesialisasi)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kategori', function (Blueprint $table) {
            $table->string('ikon', 50)->nullable()->after('deskripsi');
        });

        Schema::table('produk', function (Blueprint $table) {
            $table->string('merek', 100)->nullable()->after('nama');
            // motor | mobil | universal
            $table->string('jenis_kendaraan', 20)->default('universal')->after('merek')->index();
            // daftar merek/tipe kendaraan yang cocok, dipisah koma. Contoh: "Honda Beat, Honda Vario, Yamaha NMAX"
            $table->text('kompatibilitas')->nullable()->after('keunggulan');
            $table->string('garansi', 100)->nullable()->after('kompatibilitas');
            $table->boolean('bisa_preorder')->default(true)->after('stok_minimum');
            $table->dateTime('stok_diperbarui_pada')->nullable()->after('bisa_preorder');
        });

        Schema::table('pesanan', function (Blueprint $table) {
            // online | kasir
            $table->string('sumber', 20)->default('online')->after('pengguna_id')->index();
            // ambil_di_toko | antar_toko | ekspedisi
            $table->string('metode_pengiriman', 20)->default('ambil_di_toko')->after('metode_pemasangan');
            $table->text('alamat_pengiriman')->nullable()->after('metode_pengiriman');
            $table->decimal('ongkir', 12, 2)->default(0)->after('subtotal_jasa');
            $table->string('kurir', 50)->nullable()->after('alamat_pengiriman');
            $table->string('nomor_resi', 100)->nullable()->after('kurir');
            $table->string('nama_pembeli')->nullable()->after('nomor_resi');
        });

        Schema::table('montir', function (Blueprint $table) {
            $table->string('spesialisasi')->nullable()->after('telepon');
        });
    }

    public function down(): void
    {
        Schema::table('montir', fn (Blueprint $t) => $t->dropColumn('spesialisasi'));
        Schema::table('pesanan', function (Blueprint $table) {
            $table->dropIndex(['sumber']);
            $table->dropColumn(['sumber', 'metode_pengiriman', 'alamat_pengiriman', 'ongkir', 'kurir', 'nomor_resi', 'nama_pembeli']);
        });
        Schema::table('produk', function (Blueprint $table) {
            $table->dropIndex(['jenis_kendaraan']);
            $table->dropColumn(['merek', 'jenis_kendaraan', 'kompatibilitas', 'garansi', 'bisa_preorder', 'stok_diperbarui_pada']);
        });
        Schema::table('kategori', fn (Blueprint $t) => $t->dropColumn('ikon'));
    }
};
