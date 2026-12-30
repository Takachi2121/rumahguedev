<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * DATA CONTOH untuk simulasi RAB. Harga dan rasionya perkiraan,
 * bukan harga resmi. Sesuaikan sebelum dipakai sungguhan.
 */
class SimulasiSeeder extends Seeder
{
    public function run(): void
    {
        // kategori, item, nama, rasio per m2, harga (Rp)
        $material = [
            ['genteng', 'genteng', 'Genteng metal pasir', 1.3, 95000],
            ['pintu_jendela', 'kusen', 'Kusen aluminium', 0.35, 110000],
            ['pintu_jendela', 'daun_pintu', 'Daun pintu engineering', 0.05, 850000],
            ['pintu_jendela', 'daun_pintu_wc', 'Daun pintu PVC kamar mandi', 0.02, 450000],
            ['pintu_jendela', 'daun_jendela', 'Daun jendela aluminium kaca 5 mm', 0.07, 400000],
            ['pintu_jendela', 'tangga', 'Pelapis tangga dan railing', 0.05, 650000],
            ['lantai', 'keramik', 'Keramik lantai 60 x 60', 1, 165000],
            ['lantai', 'lantai', 'Keramik teras motif kasar', 0.12, 150000],
            ['lantai', 'plint', 'Plint keramik', 0.1, 120000],
            ['lantai', 'keramik_wc', 'Keramik lantai kamar mandi 30 x 30', 1.05, 150000],
            ['lantai', 'keramik_dinding', 'Keramik dinding kamar mandi 30 x 60', 0.35, 165000],
            ['cat', 'cat_dalam', 'Cat tembok interior', 2.2, 28000],
            ['cat', 'cat_luar', 'Cat tembok eksterior tahan cuaca', 0.9, 38000],
            ['cat', 'cat_plafond', 'Cat plafon', 1, 25000],
            ['cat', 'cat_kayu', 'Cat kayu dan besi', 0.25, 45000],
            ['listrik', 'daya', 'Pemasangan daya 1300 VA', 1, 1800000],
            ['sanitasi', 'kloset', 'Kloset duduk', 0.015, 1600000],
            ['sanitasi', 'kran', 'Kran air', 0.04, 95000],
            ['sanitasi', 'westafel', 'Wastafel', 0.01, 750000],
            ['sanitasi', 'shower', 'Shower set', 0.012, 350000],
            ['kunci', 'kunci', 'Kunci pintu tanam', 1, 185000],
        ];

        foreach ($material as [$kategori, $item, $nama, $rasio, $harga]) {
            DB::table('material')->updateOrInsert(compact('kategori', 'item'), compact('nama', 'rasio', 'harga'));
        }

        // Teras sampai ruang cuci berjumlah sama dengan luas_optimal; kamar mandi dihitung terpisah.
        // type 0 = tanpa ruang cuci. Bangunan 2 lantai (mulai 47 m2) wajib type di atas 0.
        $kolom = ['type', 'luas_optimal', 'teras', 'r_tamu', 'r_keluarga', 'k_tidur_utama', 'k_tidur', 'dapur', 'r_cuci', 'k_mandi', 'tangga', 'balkon'];
        $ruang = [
            [0, 36, 4, 6, 7.5, 8, 6.5, 4, 0, 2.25, 0, 0],
            [1, 45, 4, 7, 9, 9, 7.5, 5, 3.5, 3, 4, 3],
            [2, 54, 5, 8.5, 11, 10.5, 8.5, 6, 4.5, 3, 4.5, 4],
            [3, 70, 6, 11, 15, 13, 11, 8, 6, 3.5, 5, 5],
            [4, 90, 8, 14, 20, 16, 14, 11, 7, 4, 5, 6],
            [5, 120, 10, 19, 28, 21, 18, 15, 9, 4.5, 6, 7],
            [6, 150, 12, 24, 36, 26, 23, 18, 11, 5, 6, 8],
            [7, 200, 15, 32, 50, 35, 30, 24, 14, 5, 7, 10],
            [8, 300, 20, 48, 78, 54, 46, 34, 20, 6, 8, 14],
            [9, 500, 30, 80, 135, 90, 75, 55, 35, 7, 9, 20],
        ];

        foreach ($ruang as $baris) {
            $data = array_combine($kolom, $baris);
            DB::table('recomend_ruang')->updateOrInsert(['luas_optimal' => $data['luas_optimal']], $data);
        }
    }
}
