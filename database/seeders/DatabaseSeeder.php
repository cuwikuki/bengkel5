<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\DetailPenerimaanBarang;
use App\Models\Jasa;
use App\Models\JasaBooking;
use App\Models\Kategori;
use App\Models\KategoriJasa;
use App\Models\ItemPesanan;
use App\Models\LogAktivitas;
use App\Models\Montir;
use App\Models\MutasiStok;
use App\Models\Pemasok;
use App\Models\Pembayaran;
use App\Models\PenerimaanBarang;
use App\Models\PengaturanBisnis;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\RiwayatStatusBooking;
use App\Models\RiwayatStatusPesanan;
use App\Models\User;
use App\Services\StokService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(2611);

        PengaturanBisnis::simpan(PengaturanBisnis::BAWAAN);

        // ---------------- Pengguna ----------------
        $owner = User::create(['name' => 'Om Naf', 'email' => 'owner@rifki.test', 'password' => 'password', 'telepon' => '081276001234', 'peran' => 'owner']);
        $admin = User::create(['name' => 'Rafif Admin', 'email' => 'admin@rifki.test', 'password' => 'password', 'telepon' => '081276005678', 'peran' => 'admin']);
        User::create(['name' => 'Nayla Kasir', 'email' => 'kasir@rifki.test', 'password' => 'password', 'telepon' => '081276009999', 'peran' => 'admin']);
        $umum = User::create(['name' => 'Pelanggan Umum (Kasir)', 'email' => 'umum@rifki.test', 'password' => Str::random(24), 'peran' => 'pelanggan', 'aktif' => false]);

        $dimas = User::create(['name' => 'Dimas Pratama', 'email' => 'pelanggan@rifki.test', 'password' => 'password', 'telepon' => '081365551234', 'alamat' => 'Jl. Sudirman No. 45, Pekanbaru', 'peran' => 'pelanggan']);
        $vario = $dimas->kendaraan()->create(['merek' => 'Honda', 'model' => 'Vario 160', 'tahun' => 2023, 'plat_nomor' => 'BM 3412 AJ']);
        $avanza = $dimas->kendaraan()->create(['merek' => 'Toyota', 'model' => 'Avanza', 'tahun' => 2019, 'plat_nomor' => 'BM 1877 KD']);

        $pelanggan = collect([$dimas]);
        foreach ([
            ['Siti Rahmawati', 'Yamaha', 'NMAX', 2022], ['Budi Santoso', 'Toyota', 'Innova', 2018], ['Rizky Fadillah', 'Honda', 'Beat', 2021],
            ['Ahmad Fauzi', 'Daihatsu', 'Xenia', 2020], ['Putri Aulia', 'Honda', 'Brio', 2022], ['Fikri Hidayat', 'Yamaha', 'Aerox', 2023],
            ['Indah Permata', 'Suzuki', 'Ertiga', 2021], ['Yoga Saputra', 'Honda', 'PCX', 2024],
        ] as $i => [$nama, $merek, $model, $tahun]) {
            $u = User::create(['name' => $nama, 'email' => Str::slug($nama, '.').'@mail.test', 'password' => 'password', 'telepon' => '0812'.str_pad((string) (7000000 + $i * 3131), 8, '0', STR_PAD_LEFT), 'alamat' => 'Pekanbaru, Riau', 'peran' => 'pelanggan', 'created_at' => now()->subDays(40 - $i * 3)]);
            $u->kendaraan()->create(['merek' => $merek, 'model' => $model, 'tahun' => $tahun, 'plat_nomor' => 'BM '.(1000 + $i * 517).' '.chr(65 + $i).'X']);
            $pelanggan->push($u);
        }

        // ---------------- Kategori & Produk ----------------
        $kat = [];
        foreach ([
            ['Lampu & Kelistrikan', 'fa-solid fa-lightbulb', 'Lampu LED, projector, fog lamp, relay & kelistrikan.'],
            ['Audio & Multimedia', 'fa-solid fa-volume-high', 'Head unit, speaker, subwoofer, kamera mundur.'],
            ['Interior & Jok', 'fa-solid fa-couch', 'Cover jok, karpet, setir, aksesoris kabin.'],
            ['Eksterior & Body Kit', 'fa-solid fa-car-side', 'Spoiler, body kit, talang air, garnish.'],
            ['Velg & Ban', 'fa-solid fa-dharmachakra', 'Velg racing mobil & motor, ban, dop roda.'],
            ['Aksesoris Motor', 'fa-solid fa-motorcycle', 'Spion, handgrip, footstep, windshield motor.'],
            ['Keamanan & Alarm', 'fa-solid fa-shield-halved', 'Alarm, immobilizer, kunci tambahan, GPS tracker.'],
            ['Perawatan & Detailing', 'fa-solid fa-spray-can-sparkles', 'Wax, coating, pembersih, pengharum.'],
        ] as [$nama, $ikon, $desk]) {
            $kat[$nama] = Kategori::create(['nama' => $nama, 'slug' => Str::slug($nama), 'deskripsi' => $desk, 'ikon' => $ikon, 'created_at' => now()->subDays(60)]);
        }

        $dataProduk = [
            // [kategori, nama, merek, jenis, harga, modal, stok, min, kompatibilitas, garansi, spesifikasi, keunggulan, deskripsi, preorder]
            ['Lampu & Kelistrikan', 'Lampu LED H4 Hi/Lo 6000K', 'Philips', 'mobil', 285000, 200000, 24, 5, 'Toyota Avanza, Daihatsu Xenia, Suzuki Ertiga, Honda Brio, Toyota Innova', '1 tahun',
                "Tipe soket: H4 Hi/Lo\nDaya: 2 x 25 Watt\nWarna cahaya: 6000K putih\nTegangan: 12V\nUmur lampu: ± 30.000 jam", "Terang 2x lipat dari halogen\nHemat daya, tidak membebani aki\nPlug & play tanpa potong kabel\nDilengkapi kipas pendingin", 'Lampu utama LED pengganti halogen dengan cahaya putih terang dan sorotan rapi, tidak menyilaukan pengendara lawan.', true],
            ['Lampu & Kelistrikan', 'Lampu LED Motor H6 Hi/Lo', 'RTD', 'motor', 95000, 60000, 40, 8, 'Honda Beat, Honda Vario 125, Honda Scoopy, Yamaha Mio, Suzuki Nex', '6 bulan',
                "Tipe soket: H6 / M5\nDaya: 12 Watt\nWarna cahaya: 6000K\nTegangan: 12V DC/AC", "Bisa AC & DC\nCahaya fokus\nTahan getaran", 'Lampu depan LED untuk motor matic populer, langsung pasang tanpa modifikasi.', true],
            ['Lampu & Kelistrikan', 'Projector Biled 2.5 inch Matrix', 'Aozoom', 'universal', 1450000, 1050000, 6, 3, 'Universal, Toyota Avanza, Honda Brio, Honda Vario 160, Yamaha NMAX', '1 tahun',
                "Ukuran lensa: 2.5 inch\nDaya: 45 Watt\nCut-off: tajam & rata\nWarna: 5500K\nFitur: Hi/Lo dalam satu lensa", "Cut-off tajam, tidak silau\nJarak sorot jauh\nCocok untuk retrofit mobil & motor", 'Projector Biled kualitas premium untuk retrofit lampu utama. Disarankan dipasang oleh montir kelistrikan.', true],
            ['Lampu & Kelistrikan', 'Fog Lamp LED Bulat 3 Warna', 'Autovision', 'mobil', 375000, 250000, 3, 4, 'Toyota Avanza, Daihatsu Xenia, Toyota Innova, Suzuki Ertiga', '6 bulan',
                "Diameter: 3 inch\nWarna: putih, kuning, kombinasi\nDaya: 20 Watt\nRating: IP67 tahan air", "3 mode warna dalam satu lampu\nTahan air & debu\nTembus kabut dan hujan", 'Lampu kabut LED dengan 3 pilihan warna, meningkatkan visibilitas saat hujan deras.', true],
            ['Lampu & Kelistrikan', 'Relay Set Lampu Utama + Soket', 'Hella', 'universal', 85000, 50000, 18, 5, 'Universal', '3 bulan',
                "Arus: 30A / 40A\nTegangan: 12V\nIsi: relay, soket, kabel 1.5mm, sekring", "Lampu lebih terang karena arus langsung dari aki\nMelindungi saklar bawaan", 'Paket relay untuk lampu utama agar nyala maksimal dan saklar awet.', true],

            ['Audio & Multimedia', 'Head Unit Android 9 inch 2/32GB', 'Skeleton', 'mobil', 1850000, 1350000, 9, 3, 'Toyota Avanza, Daihatsu Xenia, Honda Brio, Suzuki Ertiga, Toyota Innova', '1 tahun',
                "Layar: 9 inch IPS\nRAM/ROM: 2GB / 32GB\nOS: Android 12\nKonektivitas: WiFi, Bluetooth, GPS\nFitur: Mirror link, kamera mundur", "Navigasi & YouTube langsung di layar\nBisa kontrol setir\nSuara jernih dengan DSP", 'Head unit Android layar besar untuk hiburan dan navigasi. Termasuk frame sesuai tipe mobil.', true],
            ['Audio & Multimedia', 'Speaker Coaxial 6.5 inch (sepasang)', 'JBL', 'mobil', 650000, 470000, 12, 4, 'Universal', '1 tahun',
                "Ukuran: 6.5 inch 2-way\nDaya maks: 270 Watt\nImpedansi: 3 Ohm\nRespon frekuensi: 35Hz–21kHz", "Bass lebih padat\nTweeter terintegrasi\nPas di lubang speaker standar", 'Upgrade speaker pintu standar dengan suara lebih jernih dan bertenaga.', true],
            ['Audio & Multimedia', 'Subwoofer Kolong Aktif 10 inch', 'Kenwood', 'mobil', 1750000, 1300000, 4, 2, 'Universal', '1 tahun',
                "Ukuran: 10 inch\nDaya maks: 250 Watt\nAmplifier: built-in\nDimensi: 34 x 24 x 7 cm", "Hemat tempat, pas di bawah jok\nBass dalam tanpa box besar\nAda remote pengatur bass", 'Subwoofer aktif tipis untuk dentuman bass tanpa memakan ruang bagasi.', true],
            ['Audio & Multimedia', 'Kamera Mundur HD + Sensor Parkir', 'Autovision', 'mobil', 325000, 210000, 15, 5, 'Universal', '6 bulan',
                "Resolusi: AHD 720p\nSudut pandang: 170°\nSensor: 4 titik ultrasonik\nFitur: night vision, garis bantu", "Parkir lebih aman\nGambar jelas di malam hari\nBuzzer peringatan jarak", 'Paket kamera mundur dan sensor parkir, cocok dihubungkan ke head unit Android.', true],

            ['Interior & Jok', 'Cover Jok MBtech Kulit Sintetis', 'MBtech', 'mobil', 1250000, 850000, 7, 3, 'Toyota Avanza, Daihatsu Xenia, Suzuki Ertiga, Toyota Innova', '6 bulan',
                "Bahan: kulit sintetis premium\nIsi: 3 baris (full set)\nWarna: hitam list merah\nJahitan: double stitch", "Tidak panas & mudah dibersihkan\nPola sesuai jok asli\nTahan sobek", 'Sarung jok full set dengan pola khusus per tipe mobil, terlihat seperti jok bawaan pabrik.', true],
            ['Interior & Jok', 'Karpet Mobil 5D Premium', 'Comfort', 'mobil', 950000, 650000, 5, 2, 'Toyota Avanza, Honda Brio, Suzuki Ertiga, Daihatsu Xenia', '6 bulan',
                "Bahan: kulit PVC + mie bihun\nIsi: baris 1–3 + bagasi\nAnti air & anti slip", "Menahan kotoran & air\nMudah dicuci\nPresisi sesuai lantai mobil", 'Karpet 5D presisi yang menutup lantai kabin dengan rapi.', true],
            ['Interior & Jok', 'Sarung Setir Kulit Jahit', 'Momo', 'mobil', 145000, 90000, 22, 6, 'Universal', '-',
                "Diameter: 37–38 cm\nBahan: kulit microfiber\nMetode: jahit tangan", "Genggaman lebih mantap\nTidak licin saat berkeringat", 'Sarung setir jahit manual untuk tampilan sporty dan nyaman.', false],
            ['Interior & Jok', 'Jok Motor Custom Model Thailook', 'Daytona', 'motor', 425000, 280000, 0, 2, 'Honda Beat, Honda Vario 125, Honda Vario 160, Yamaha Mio', '3 bulan',
                "Bahan: busa padat + kulit MB\nModel: Thailook ramping\nDudukan: plug & play", "Lebih ramping & ergonomis\nKaki lebih menapak", 'Jok custom gaya Thailook untuk matic, siap pasang tanpa modifikasi rangka.', true],

            ['Eksterior & Body Kit', 'Spoiler Belakang dengan Lampu Rem', 'Garuda Kit', 'mobil', 850000, 560000, 3, 2, 'Toyota Avanza, Daihatsu Xenia, Honda Brio', '3 bulan',
                "Bahan: ABS / fiber\nKondisi: belum cat (primer)\nLampu: LED third brake light", "Tampilan lebih sporty\nLampu rem tambahan meningkatkan keamanan", 'Spoiler belakang model OEM look. Pengecatan sesuai warna mobil dapat dikonfirmasi admin.', true],
            ['Eksterior & Body Kit', 'Talang Air Slim Chrome (4 pcs)', 'Garuda Kit', 'mobil', 225000, 140000, 14, 4, 'Toyota Avanza, Daihatsu Xenia, Suzuki Ertiga, Toyota Innova', '-',
                "Isi: 4 pcs (depan & belakang)\nBahan: akrilik + list chrome\nPemasangan: double tape 3M", "Kaca bisa dibuka saat hujan\nSirkulasi udara lebih baik", 'Talang air model slim dengan list chrome yang elegan.', false],
            ['Eksterior & Body Kit', 'Garnish Lampu Depan Chrome', 'JSL', 'mobil', 185000, 110000, 9, 3, 'Toyota Avanza, Daihatsu Xenia', '-',
                "Bahan: ABS chrome\nIsi: kiri & kanan", "Mempercantik fascia depan\nPresisi, tinggal tempel", 'Garnish chrome untuk mempertegas tampilan lampu depan.', false],
            ['Eksterior & Body Kit', 'Kaca Film 3M Crystalline (Full Set)', '3M', 'mobil', 3500000, 2600000, 2, 1, 'Universal', '5 tahun',
                "Tipe: Crystalline CR40 / CR70\nTolak panas: hingga 60%\nTolak UV: 99%", "Kabin jauh lebih sejuk\nTidak mengganggu sinyal GPS & HP\nGaransi resmi", 'Kaca film premium penolak panas. Harga pemasangan menyesuaikan tipe mobil.', true],

            ['Velg & Ban', 'Velg Racing R15 HSR Ring 4x100', 'HSR Wheel', 'mobil', 4800000, 3900000, 2, 1, 'Honda Brio, Toyota Agya, Daihatsu Ayla, Honda Jazz', '1 tahun',
                "Ukuran: R15 x 6.5\nPCD: 4 x 100\nOffset: ET 40\nWarna: hitam polish", "Ringan & kuat (aluminium alloy)\nDesain sporty multi-spoke", 'Velg racing ring 15 (set 4 pcs) untuk city car. Termasuk jasa balancing bila dipasang di bengkel.', true],
            ['Velg & Ban', 'Velg Motor Palang 5 Ring 14', 'RCB', 'motor', 1650000, 1250000, 3, 2, 'Honda Vario 125, Honda Vario 160, Honda Beat, Honda Scoopy', '6 bulan',
                "Ukuran: 14 x 1.85 / 14 x 2.15\nModel: palang 5\nWarna: hitam doff list merah", "Tampilan racing\nBobot ringan, akselerasi lebih responsif", 'Velg palang untuk matic Honda, sepasang depan belakang.', true],
            ['Velg & Ban', 'Ban Tubeless 90/80-14 Sport', 'IRC', 'motor', 265000, 195000, 26, 6, 'Honda Vario 125, Honda Vario 160, Honda Beat, Yamaha Mio', '-',
                "Ukuran: 90/80-14\nTipe: tubeless\nPola: sport touring", "Cengkraman mantap di jalan basah\nTidak mudah bocor", 'Ban belakang tubeless untuk matic 14 inch.', true],

            ['Aksesoris Motor', 'Spion Tomok Lipat CNC', 'Rizoma Style', 'motor', 165000, 95000, 17, 5, 'Universal, Honda Vario 160, Yamaha NMAX, Yamaha Aerox, Honda PCX', '-',
                "Bahan: CNC aluminium\nKaca: cembung anti silau\nDrat: 10mm (Honda) / 10mm (Yamaha)", "Bisa dilipat\nKokoh & tidak goyang", 'Spion tomok model CNC yang sporty, tersedia adaptor Honda & Yamaha.', false],
            ['Aksesoris Motor', 'Windshield Visor NMAX Model Tinggi', 'Nemo', 'motor', 235000, 150000, 5, 3, 'Yamaha NMAX', '-',
                "Bahan: akrilik 3mm\nTinggi: 45 cm\nWarna: smoke", "Mengurangi terpaan angin\nNyaman untuk touring", 'Visor tinggi khusus Yamaha NMAX untuk perjalanan jauh.', false],
            ['Aksesoris Motor', 'Footstep Variasi Vario 160', 'KTC', 'motor', 185000, 115000, 1, 3, 'Honda Vario 160', '-',
                "Bahan: aluminium CNC\nWarna: silver/merah/biru", "Anti slip\nPlug & play", 'Footstep variasi khusus Honda Vario 160.', true],
            ['Aksesoris Motor', 'Handgrip Racing + Jalu Stang', 'Domino', 'motor', 75000, 45000, 30, 8, 'Universal', '-',
                "Panjang: 120 mm\nBahan: karet + CNC", "Genggaman empuk\nMengurangi getaran", 'Handgrip gaya racing lengkap dengan jalu stang CNC.', false],
            ['Aksesoris Motor', 'Box Motor Belakang 45 Liter', 'Kappa', 'motor', 650000, 470000, 0, 2, 'Universal, Yamaha NMAX, Honda PCX, Honda Vario 160', '1 tahun',
                "Kapasitas: 45 L (muat 1 helm full face)\nBahan: polypropylene\nKunci: dilengkapi 2 kunci", "Tahan air\nBisa dilepas pasang", 'Top box kapasitas besar untuk harian maupun touring.', false],

            ['Keamanan & Alarm', 'Alarm Mobil + Central Lock', 'Steelmate', 'mobil', 650000, 430000, 8, 3, 'Universal', '1 tahun',
                "Isi: 2 remote, sirene, modul, aktuator 4 pintu\nFitur: shock sensor, auto lock", "Mobil terkunci otomatis\nSirene saat ada guncangan", 'Paket alarm dan central lock lengkap untuk mobil yang belum dilengkapi.', true],
            ['Keamanan & Alarm', 'Alarm Motor Keyless Remote', 'Scorpio', 'motor', 275000, 170000, 11, 4, 'Honda Beat, Honda Vario 125, Honda Vario 160, Yamaha Mio, Yamaha NMAX', '6 bulan',
                "Fitur: answer back, anti maling, cari motor\nJarak remote: ± 30 m", "Starter tanpa kunci\nMesin tidak bisa dinyalakan tanpa remote", 'Alarm motor dengan fitur keyless dan immobilizer.', true],
            ['Keamanan & Alarm', 'GPS Tracker Realtime', 'Concox', 'universal', 450000, 300000, 6, 2, 'Universal', '1 tahun',
                "Jaringan: 4G\nAplikasi: Android & iOS\nFitur: matikan mesin jarak jauh", "Pantau posisi kendaraan dari HP\nNotifikasi saat kendaraan bergerak", 'GPS tracker untuk mobil dan motor dengan fitur cut-off mesin.', true],

            ['Perawatan & Detailing', 'Nano Ceramic Coating 9H 50ml', 'Kaizen', 'universal', 195000, 110000, 20, 5, 'Universal', '-',
                "Isi: 50 ml\nKekerasan: 9H\nDaya tahan: ± 1 tahun", "Cat mengkilap seperti baru\nEfek daun talas (hydrophobic)", 'Coating keramik untuk melindungi cat dari jamur dan goresan halus.', false],
            ['Perawatan & Detailing', 'Pengharum Mobil Gel Premium', 'Carall', 'mobil', 45000, 25000, 48, 10, 'Universal', '-',
                "Isi: 160 g\nAroma: Squash / Bubble Gum / Lemon", "Aroma tahan lama hingga 60 hari", 'Pengharum kabin bentuk gel dengan aroma segar.', false],
            ['Perawatan & Detailing', 'Paket Detailing Shampoo + Wax', 'Meguiar\'s', 'universal', 165000, 100000, 4, 5, 'Universal', '-',
                "Isi: shampoo 473 ml + carnauba wax 311 g + lap microfiber", "Bersih & mengkilap dalam satu paket", 'Paket perawatan cat lengkap untuk dipakai di rumah.', false],
        ];

        $produk = collect();
        $targetStok = [];
        foreach ($dataProduk as $i => [$k, $nama, $merek, $jenis, $harga, $modal, $stok, $min, $komp, $garansi, $spek, $unggul, $desk, $po]) {
            $p = Produk::create([
                'kategori_id' => $kat[$k]->id, 'nama' => $nama, 'slug' => Str::slug($nama), 'merek' => $merek, 'jenis_kendaraan' => $jenis,
                'deskripsi' => $desk, 'spesifikasi' => $spek, 'keunggulan' => $unggul, 'kompatibilitas' => $komp, 'garansi' => $garansi,
                'harga' => $harga, 'harga_modal' => $modal, 'stok' => 0, 'stok_minimum' => $min, 'bisa_preorder' => $po,
                'created_at' => now()->subDays($i < 26 ? 50 - $i : 10 - ($i - 26)),
            ]);
            // stok awal dicatat sebagai mutasi agar riwayat stok utuh
            $m = StokService::ubah($p, $stok + 15, 'penyesuaian', null, 'Stok awal (stock opname)');
            $m->forceFill(['created_at' => now()->subDays(35), 'updated_at' => now()->subDays(35)])->save();
            $targetStok[$p->id] = $stok;
            $produk->push($p->fresh());
        }

        // ---------------- Pemasok & Penerimaan Barang ----------------
        $pemasok = collect([
            Pemasok::create(['nama' => 'CV Sinar Variasi Jakarta', 'telepon' => '021-5553311', 'alamat' => 'Jl. Kenari, Jakarta Pusat']),
            Pemasok::create(['nama' => 'PT Audio Mandiri Sejahtera', 'telepon' => '061-7774412', 'alamat' => 'Jl. Gatot Subroto, Medan']),
            Pemasok::create(['nama' => 'Toko Lampu Terang Abadi', 'telepon' => '0761-889201', 'alamat' => 'Jl. Riau, Pekanbaru']),
        ]);
        foreach ([[20, 0, [0, 1, 4, 5]], [12, 1, [6, 7, 8]], [5, 2, [1, 2, 3, 26]]] as $n => [$hari, $ip, $idx]) {
            $pb = PenerimaanBarang::create([
                'pemasok_id' => $pemasok[$ip]->id, 'tanggal_terima' => now()->subDays($hari)->toDateString(),
                'nomor_nota' => 'NOTA/'.now()->subDays($hari)->format('ymd').'/'.(101 + $n), 'catatan' => 'Barang diterima via ekspedisi, dicek sesuai nota.',
                'dibuat_oleh' => $admin->id, 'created_at' => now()->subDays($hari),
            ]);
            foreach ($idx as $x) {
                $jml = [6, 10, 4, 8][$x % 4];
                DetailPenerimaanBarang::create(['penerimaan_barang_id' => $pb->id, 'produk_id' => $produk[$x]->id, 'jumlah' => $jml, 'harga_modal' => $produk[$x]->harga_modal, 'catatan_pemeriksaan' => 'Sesuai']);
                $m = StokService::ubah($produk[$x], $jml, 'masuk', $pb, "Penerimaan {$pb->nomor_nota}");
                $m->forceFill(['created_at' => now()->subDays($hari), 'dibuat_oleh' => $admin->id])->save();
            }
        }

        // ---------------- Montir & Jasa ----------------
        $montir = collect([
            Montir::create(['nama' => 'Udin Saputra', 'telepon' => '081371110001', 'spesialisasi' => 'Kelistrikan & Lampu']),
            Montir::create(['nama' => 'Rahmat Hidayat', 'telepon' => '081371110002', 'spesialisasi' => 'Audio & Multimedia']),
            Montir::create(['nama' => 'Andi Pratama', 'telepon' => '081371110003', 'spesialisasi' => 'Body, Interior & Kaca Film']),
            Montir::create(['nama' => 'Fajar Ramadhan', 'telepon' => '081371110004', 'spesialisasi' => 'Motor & Velg']),
        ]);

        $kj = [];
        foreach (['Pemasangan Kelistrikan & Lampu', 'Pemasangan Audio & Multimedia', 'Body, Interior & Kaca Film', 'Variasi Motor & Velg'] as $n) {
            $kj[$n] = KategoriJasa::create(['nama' => $n]);
        }
        $jasa = collect();
        foreach ([
            ['Pemasangan Kelistrikan & Lampu', 'Pasang Lampu LED Utama', 75000, 45, false, 'Penggantian bohlam halogen ke LED termasuk pengecekan arah sorot.'],
            ['Pemasangan Kelistrikan & Lampu', 'Retrofit Projector Biled', 350000, 180, false, 'Bongkar reflektor, pasang projector, seal ulang lampu agar tidak berembun.'],
            ['Pemasangan Kelistrikan & Lampu', 'Pasang Fog Lamp + Saklar', 120000, 60, false, 'Pemasangan lampu kabut lengkap dengan relay dan saklar dashboard.'],
            ['Pemasangan Audio & Multimedia', 'Instalasi Head Unit Android', 150000, 90, false, 'Pasang head unit + frame, setting kontrol setir & kamera.'],
            ['Pemasangan Audio & Multimedia', 'Pasang Speaker / Subwoofer', 100000, 60, false, 'Pemasangan speaker pintu atau subwoofer kolong beserta kabel.'],
            ['Pemasangan Audio & Multimedia', 'Pasang Kamera Mundur + Sensor', 125000, 75, false, 'Bor bumper untuk sensor, rapikan kabel kamera ke head unit.'],
            ['Body, Interior & Kaca Film', 'Pasang Cover Jok Full Set', 100000, 120, false, 'Pemasangan sarung jok 3 baris agar rapi dan kencang.'],
            ['Body, Interior & Kaca Film', 'Pasang Spoiler / Body Kit', null, 180, true, 'Harga menyesuaikan jenis body kit dan perlu/tidaknya pengecatan.'],
            ['Body, Interior & Kaca Film', 'Pasang Kaca Film', null, 240, true, 'Harga tergantung tipe mobil & jenis kaca film.'],
            ['Body, Interior & Kaca Film', 'Pasang Alarm & Central Lock', 175000, 120, false, 'Instalasi modul alarm, sirene, dan aktuator di setiap pintu.'],
            ['Variasi Motor & Velg', 'Ganti Velg + Balancing', 80000, 60, false, 'Bongkar pasang velg dan balancing roda.'],
            ['Variasi Motor & Velg', 'Pasang Aksesoris Motor', 40000, 30, false, 'Spion, footstep, handgrip, visor, box, dan sejenisnya.'],
            ['Variasi Motor & Velg', 'Pasang Alarm Motor Keyless', 85000, 60, false, 'Instalasi modul alarm keyless pada kelistrikan motor.'],
        ] as [$k, $nama, $harga, $durasi, $konfirm, $desk]) {
            $jasa->push(Jasa::create(['kategori_jasa_id' => $kj[$k]->id, 'nama' => $nama, 'harga' => $harga, 'durasi_menit' => $durasi, 'perlu_konfirmasi_harga' => $konfirm, 'deskripsi' => $desk]));
        }

        // ---------------- Riwayat Pesanan (30 hari terakhir) ----------------
        $urutPesanan = 0;
        $buatPesanan = function (User $u, array $items, Carbon $waktu, string $status, string $sumber = 'online', array $extra = []) use (&$urutPesanan, $admin) {
            $urutPesanan++;
            $prefix = $sumber === 'kasir' ? 'KS' : 'RV';
            $subtotal = collect($items)->sum(fn ($x) => $x[0]->harga * $x[1]);
            $ongkir = ($extra['metode_pengiriman'] ?? 'ambil_di_toko') === 'ekspedisi' ? 25000 : (($extra['metode_pengiriman'] ?? '') === 'antar_toko' ? 15000 : 0);
            $lunas = ! in_array($status, ['menunggu_pembayaran', 'dibatalkan']);
            $p = Pesanan::create(array_merge([
                'nomor_pesanan' => $prefix.'-'.$waktu->format('ym').'-'.str_pad((string) $urutPesanan, 4, '0', STR_PAD_LEFT),
                'pengguna_id' => $u->id, 'sumber' => $sumber, 'nama_pembeli' => $u->name,
                'subtotal_produk' => $subtotal, 'ongkir' => $ongkir, 'total_bayar' => $subtotal + $ongkir,
                'status_pembayaran' => $lunas ? 'lunas' : ($status === 'dibatalkan' ? 'gagal' : 'menunggu'),
                'status' => $status, 'stok_sudah_dikurangi' => $status !== 'dibatalkan',
                'created_at' => $waktu, 'updated_at' => $waktu,
            ], $extra));
            foreach ($items as [$prod, $jml]) {
                ItemPesanan::create(['pesanan_id' => $p->id, 'produk_id' => $prod->id, 'nama_produk' => $prod->nama, 'harga_satuan' => $prod->harga, 'jumlah' => $jml, 'subtotal' => $prod->harga * $jml, 'created_at' => $waktu]);
                if ($status !== 'dibatalkan') {
                    $m = StokService::ubah($prod, -$jml, $sumber === 'kasir' ? 'keluar' : 'pesanan', $p, ($sumber === 'kasir' ? 'Penjualan kasir ' : 'Pesanan online ').$p->nomor_pesanan, true);
                    $m->forceFill(['created_at' => $waktu, 'dibuat_oleh' => $sumber === 'kasir' ? $admin->id : null])->save();
                }
            }
            Pembayaran::create([
                'pesanan_id' => $p->id, 'metode' => $sumber === 'kasir' ? 'tunai' : 'simulasi_transfer', 'jumlah' => $p->total_bayar,
                'status' => $p->status_pembayaran, 'nomor_bukti' => $lunas ? 'TRF-'.strtoupper(Str::random(8)) : null,
                'dibayar_pada' => $lunas ? $waktu->copy()->addMinutes(20) : null,
                'diverifikasi_oleh' => $lunas ? $admin->id : null, 'diverifikasi_pada' => $lunas ? $waktu->copy()->addHour() : null, 'created_at' => $waktu,
            ]);
            $alur = $sumber === 'kasir' ? ['selesai'] : array_slice(
                ['menunggu_pembayaran', 'pembayaran_dikonfirmasi', 'diproses', ($extra['metode_pengiriman'] ?? 'ambil_di_toko') === 'ambil_di_toko' ? 'siap' : 'dikirim', 'selesai'],
                0, max(1, array_search($status, ['menunggu_pembayaran', 'pembayaran_dikonfirmasi', 'diproses', 'siap', 'selesai', 'dikirim']) + 1)
            );
            if ($status === 'dikirim') {
                $alur = ['menunggu_pembayaran', 'pembayaran_dikonfirmasi', 'diproses', 'dikirim'];
            }
            if ($status === 'dibatalkan') {
                $alur = ['menunggu_pembayaran', 'dibatalkan'];
            }
            $sebelum = null;
            foreach ($alur as $j => $s) {
                RiwayatStatusPesanan::create(['pesanan_id' => $p->id, 'status_awal' => $sebelum, 'status_akhir' => $s, 'catatan' => $j === 0 ? ($sumber === 'kasir' ? 'Transaksi kasir' : 'Pesanan dibuat') : null,
                    'diubah_oleh' => $j === 0 ? $u->id : $admin->id, 'created_at' => $waktu->copy()->addHours($j * 3), 'updated_at' => $waktu->copy()->addHours($j * 3)]);
                $sebelum = $s;
            }

            return $p;
        };

        $laris = [0, 1, 5, 6, 8, 11, 14, 19, 20, 23, 26, 27, 28, 29];
        for ($h = 29; $h >= 1; $h--) {
            $jumlahTransaksi = mt_rand(1, 3);
            for ($t = 0; $t < $jumlahTransaksi; $t++) {
                $waktu = now()->subDays($h)->setTime(mt_rand(8, 16), mt_rand(0, 59));
                $items = [];
                foreach ((array) array_rand(array_flip($laris), mt_rand(1, 2)) as $idx) {
                    $items[] = [$produk[$idx], mt_rand(1, 2)];
                }
                $kasir = mt_rand(0, 1) === 1;
                $u = $kasir ? $umum : $pelanggan->random();
                $buatPesanan($u, $items, $waktu, 'selesai', $kasir ? 'kasir' : 'online', $kasir ? ['nama_pembeli' => 'Pelanggan Umum'] : ['metode_pengiriman' => ['ambil_di_toko', 'antar_toko', 'ekspedisi'][mt_rand(0, 2)]]);
            }
        }
        // pesanan yang sedang berjalan (untuk demo pelacakan)
        $buatPesanan($dimas, [[$produk[1], 1], [$produk[22], 1]], now()->subDays(2)->setTime(10, 15), 'dikirim', 'online', ['metode_pengiriman' => 'ekspedisi', 'alamat_pengiriman' => $dimas->alamat, 'kurir' => 'JNE REG', 'nomor_resi' => 'JNE0102938475']);
        $buatPesanan($dimas, [[$produk[8], 1]], now()->subDay()->setTime(14, 5), 'diproses', 'online', ['metode_pengiriman' => 'antar_toko', 'alamat_pengiriman' => $dimas->alamat]);
        $buatPesanan($pelanggan[2], [[$produk[6], 1]], now()->subHours(20), 'pembayaran_dikonfirmasi', 'online', ['metode_pengiriman' => 'ambil_di_toko']);
        $pMenunggu = $buatPesanan($pelanggan[3], [[$produk[26], 1]], now()->subHours(5), 'menunggu_pembayaran', 'online', ['metode_pengiriman' => 'ambil_di_toko']);
        $pMenunggu->pembayaran->update(['dibayar_pada' => now()->subHours(4), 'nomor_bukti' => 'TRF-'.strtoupper(Str::random(8))]);
        $buatPesanan($pelanggan[4], [[$produk[11], 2]], now()->subDays(3), 'dibatalkan', 'online');

        // ---------------- Booking ----------------
        $urutBooking = 0;
        $buatBooking = function (User $u, $kendaraan, $montirB, array $jasaB, Carbon $mulai, string $status, ?Pesanan $pesanan = null, ?string $info = null) use (&$urutBooking, $admin) {
            $urutBooking++;
            $durasi = collect($jasaB)->sum('durasi_menit');
            $konfirm = collect($jasaB)->contains(fn ($j) => $j->harga === null);
            $b = Booking::create([
                'nomor_booking' => 'BK-'.$mulai->format('ym').'-'.str_pad((string) $urutBooking, 4, '0', STR_PAD_LEFT),
                'pengguna_id' => $u->id, 'pesanan_id' => $pesanan?->id, 'jenis' => $pesanan ? 'bersama_pesanan' : 'mandiri',
                'kendaraan_id' => $kendaraan?->id, 'info_barang_pelanggan' => $info,
                'jadwal_mulai' => $mulai, 'jadwal_selesai' => $mulai->copy()->addMinutes($durasi), 'montir_id' => $montirB?->id,
                'status' => $status, 'total_harga_jasa' => collect($jasaB)->sum('harga'),
                'perlu_konfirmasi_harga' => $konfirm && in_array($status, ['menunggu_konfirmasi']),
                'waktu_mulai' => in_array($status, ['sedang_dikerjakan', 'pengecekan', 'selesai']) ? $mulai->copy()->addMinutes(5) : null,
                'estimasi_selesai' => in_array($status, ['sedang_dikerjakan', 'pengecekan', 'selesai']) ? $mulai->copy()->addMinutes($durasi + 5) : null,
                'waktu_selesai' => $status === 'selesai' ? $mulai->copy()->addMinutes($durasi) : null,
                'created_at' => $mulai->copy()->subDay(),
            ]);
            foreach ($jasaB as $j) {
                JasaBooking::create(['booking_id' => $b->id, 'jasa_id' => $j->id, 'nama_jasa' => $j->nama, 'harga' => $j->harga ?? 0, 'durasi_menit' => $j->durasi_menit]);
            }
            $alur = match ($status) {
                'selesai' => ['diajukan', 'dikonfirmasi', 'menunggu_pengerjaan', 'sedang_dikerjakan', 'pengecekan', 'selesai'],
                'sedang_dikerjakan' => ['diajukan', 'dikonfirmasi', 'menunggu_pengerjaan', 'sedang_dikerjakan'],
                'pengecekan' => ['diajukan', 'dikonfirmasi', 'menunggu_pengerjaan', 'sedang_dikerjakan', 'pengecekan'],
                'menunggu_pengerjaan' => ['diajukan', 'dikonfirmasi', 'menunggu_pengerjaan'],
                'dikonfirmasi' => ['diajukan', 'dikonfirmasi'],
                'dibatalkan' => ['diajukan', 'dibatalkan'],
                default => [$status],
            };
            $sebelum = null;
            foreach ($alur as $i => $s) {
                $w = $i === 0 ? $mulai->copy()->subDay() : $mulai->copy()->addMinutes(($i - 2) * 30);
                RiwayatStatusBooking::create(['booking_id' => $b->id, 'status_awal' => $sebelum, 'status_akhir' => $s,
                    'catatan' => $i === 0 ? 'Booking diajukan oleh pelanggan' : null, 'diubah_oleh' => $i === 0 ? $u->id : $admin->id, 'created_at' => $w, 'updated_at' => $w]);
                $sebelum = $s;
            }

            return $b;
        };

        // Riwayat booking selesai (beberapa hari lalu)
        for ($h = 20; $h >= 2; $h -= 2) {
            $u = $pelanggan->random();
            $j = $jasa->whereNotNull('harga')->random(mt_rand(1, 2))->all();
            $buatBooking($u, $u->kendaraan()->first(), $montir->random(), $j, now()->subDays($h)->setTime(mt_rand(8, 14), 0), 'selesai');
        }

        // Hari ini & mendatang — untuk demo antrean montir
        $hariIni = now()->isSunday() ? now()->addDay() : now();
        $buatBooking($pelanggan[1], $pelanggan[1]->kendaraan()->first(), $montir[3], [$jasa[11]], $hariIni->copy()->setTime(8, 0), 'selesai', null, 'Windshield visor NMAX');
        $buatBooking($pelanggan[2], $pelanggan[2]->kendaraan()->first(), $montir[1], [$jasa[3], $jasa[5]], $hariIni->copy()->setTime(9, 0), 'sedang_dikerjakan', null, 'Head unit Android + kamera (beli di toko)');
        $buatBooking($dimas, $vario, $montir[0], [$jasa[0]], $hariIni->copy()->setTime(10, 0), 'menunggu_pengerjaan', null, 'Lampu LED H6 (sudah beli)');
        $buatBooking($pelanggan[4], $pelanggan[4]->kendaraan()->first(), $montir[2], [$jasa[6]], $hariIni->copy()->setTime(13, 0), 'dikonfirmasi', null, 'Cover jok MBtech');
        $buatBooking($pelanggan[6], $pelanggan[6]->kendaraan()->first(), $montir[0], [$jasa[1]], $hariIni->copy()->setTime(13, 0), 'dikonfirmasi');
        $buatBooking($pelanggan[5], $pelanggan[5]->kendaraan()->first(), null, [$jasa[7]], $hariIni->copy()->addDay()->setTime(10, 0), 'menunggu_konfirmasi', null, 'Spoiler belakang belum cat');
        $buatBooking($dimas, $avanza, $montir[1], [$jasa[3]], $hariIni->copy()->addDays(2)->setTime(14, 0), 'diajukan', null, 'Head unit Android 9 inch');
        $buatBooking($pelanggan[7], $pelanggan[7]->kendaraan()->first(), $montir[3], [$jasa[10]], $hariIni->copy()->addDay()->setTime(9, 0), 'diajukan');

        // Log aktivitas contoh
        foreach ([
            [$admin, 'tambah_produk', 'Menambahkan produk Pengharum Mobil Gel Premium', 10],
            [$admin, 'penerimaan_barang', 'Mencatat penerimaan barang dari Toko Lampu Terang Abadi', 5],
            [$owner, 'masuk', 'Om Naf masuk ke panel owner', 1],
            [$admin, 'konfirmasi_booking', 'Mengonfirmasi booking pemasangan cover jok', 0],
        ] as [$u, $aksi, $desk, $hari]) {
            LogAktivitas::create(['pengguna_id' => $u->id, 'aksi' => $aksi, 'deskripsi' => $desk, 'created_at' => now()->subDays($hari)->subMinutes(30)]);
        }

        // Pastikan stok akhir sesuai skenario demo (ada yang menipis, pre-order, habis)
        foreach ($produk as $p) {
            $p->refresh();
            $selisih = $targetStok[$p->id] - $p->stok;
            if ($selisih !== 0) {
                $m = StokService::ubah($p, $selisih, 'penyesuaian', null, 'Penyesuaian hasil stock opname', true);
                $m->forceFill(['created_at' => now()->subHours(mt_rand(2, 48)), 'dibuat_oleh' => $admin->id])->save();
            }
        }
    }
}
