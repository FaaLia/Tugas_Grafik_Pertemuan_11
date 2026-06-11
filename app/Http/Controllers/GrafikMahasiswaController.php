<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa; 

class GrafikMahasiswaController extends Controller
{
    public function index()
    {
        // 1. Ambil semua data mahasiswa dari database
        $dataset = Mahasiswa::all();

        if ($dataset->isEmpty()) {
            return "Dataset di database kosong. Sila isi tabel mahasiswa terlebih dahulu.";
        }

        $sksData = $dataset->pluck('sks_lulus')->toArray();
        $n = count($sksData);

        // 2. HITUNG RUMUS STATISTIK SESUAI PAPAN TULIS DOSEN
        $xMax = max($sksData);
        $xMin = min($sksData);
        
        // Rumus Jangkauan: R = Xmax - Xmin
        $R = $xMax - $xMin; 
        
        // Rumus Banyak Kelas (Sturges): K = 1 + 3.3 * log10(n)
        $K = (int) ceil(1 + (3.3 * log10($n))); 
        
        // Rumus Panjang Kelas: P = R / K
        $P = (int) ceil($R / $K);

        // 3. PROSES PENGELOMPOKAN INTERVAL FREKUENSI
        $categories = [];
        $freqTepatWaktu = [];
        $freqBelakangan = [];
        
        $currentMin = $xMin;

        for ($i = 0; $i < $K; $i++) {
            $currentMax = $currentMin + $P - 1;
            
            // Membuat label interval (contoh: "80 - 89")
            $label = $currentMin . " - " . $currentMax;
            $categories[] = $label;

            // Hitung mahasiswa yang Lulus Tepat Waktu (Ya) di interval ini
            $countYa = $dataset->whereBetween('sks_lulus', [$currentMin, $currentMax])
                               ->where('tepat_waktu', 'Ya')
                               ->count();
            
            // Hitung mahasiswa yang Lulus Belakangan (Tidak) di interval ini
            $countTidak = $dataset->whereBetween('sks_lulus', [$currentMin, $currentMax])
                                 ->where('tepat_waktu', 'Tidak')
                                 ->count();

            $freqTepatWaktu[] = $countYa;
            $freqBelakangan[] = $countTidak;

            // Naikkan batas bawah untuk interval kelas berikutnya
            $currentMin += $P;
        }

        // Menghitung korelasi total sederhana antara IPK dan SKS Lulus sebagai pelengkap EDA bawaan bapaknya
        $r = $this->calculateCorrelation($dataset);

        // Mengirimkan semua data ke Blade View
        return view('eda', compact(
            'dataset', 'categories', 'freqTepatWaktu', 'freqBelakangan', 
            'n', 'R', 'K', 'P', 'r'
        ));
    }

    private function calculateCorrelation($collection)
    {
        $n = $collection->count();
        if ($n === 0) return 0;
        $sumX = $collection->sum('sks_lulus');
        $sumY = $collection->sum('ipk');
        $sumXY = $collection->reduce(function ($carry, $item) { return $carry + ($item->sks_lulus * $item->ipk); }, 0);
        $sumX2 = $collection->reduce(function ($carry, $item) { return $carry + pow($item->sks_lulus, 2); }, 0);
        $sumY2 = $collection->reduce(function ($carry, $item) { return $carry + pow($item->ipk, 2); }, 0);
        $numerator = ($n * $sumXY) - ($sumX * $sumY);
        $denominator = sqrt((($n * $sumX2) - pow($sumX, 2)) * (($n * $sumY2) - pow($sumY, 2)));
        return $denominator == 0 ? 0 : round($numerator / $denominator, 4);
    }
}