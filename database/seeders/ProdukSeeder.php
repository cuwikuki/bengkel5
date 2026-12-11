<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Produk;
use App\Services\StokService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProdukSeeder extends Seeder
{
    // [kategori, nama, merek, jenis, harga, modal, stok, min, kompatibilitas, garansi, spesifikasi, keunggulan, deskripsi, preorder]
    // Kolom stok adalah stok akhir yang dipakai juga oleh PenyesuaianStokSeeder.
    public const PRODUK = [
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

    public function run(): void
    {
        $kategori = Kategori::pluck('id', 'nama');

        foreach (self::PRODUK as $i => [$namaKategori, $nama, $merek, $jenis, $harga, $modal, $stok, $min, $kompatibilitas, $garansi, $spesifikasi, $keunggulan, $deskripsi, $preorder]) {
            $produk = Produk::create([
                'kategori_id' => $kategori[$namaKategori],
                'nama' => $nama,
                'slug' => Str::slug($nama),
                'merek' => $merek,
                'jenis_kendaraan' => $jenis,
                'deskripsi' => $deskripsi,
                'spesifikasi' => $spesifikasi,
                'keunggulan' => $keunggulan,
                'kompatibilitas' => $kompatibilitas,
                'garansi' => $garansi,
                'harga' => $harga,
                'harga_modal' => $modal,
                'stok' => 0,
                'stok_minimum' => $min,
                'bisa_preorder' => $preorder,
                'created_at' => now()->subDays($i < 26 ? 50 - $i : 10 - ($i - 26)),
            ]);

            // Stok awal dicatat sebagai mutasi agar riwayat stok utuh
            $mutasi = StokService::ubah($produk, $stok + 15, 'penyesuaian', null, 'Stok awal (stock opname)');
            $mutasi->forceFill(['created_at' => now()->subDays(35), 'updated_at' => now()->subDays(35)])->save();
        }
    }
}
