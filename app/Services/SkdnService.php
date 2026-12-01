<?php

namespace App\Services;

use App\Models\Balita;
use App\Models\Penimbangan;

class SkdnService
{
    /**
     * Hitung indikator agregat bulanan SKDN
     */
    public function hitungLaporan($periodeBulan)
    {
        // S = Semua balita aktif di wilayah
        $s = Balita::where('status_aktif', 'aktif')->count();

        // K = Balita yang memiliki KMS / Buku KIA
        $k = Balita::where('status_aktif', 'aktif')->where('punya_kms', true)->count();

        // Ambil data penimbangan pada periode bulan terpilih
        $penimbanganBulanIni = Penimbangan::where('periode_bulan', $periodeBulan)->get();

        // D = Balita yang datang dan ditimbang (Posyandu + Sweeping)
        $d = $penimbanganBulanIni->unique('balita_id')->count();

        // N = Berat badan Naik sesuai KBM
        $n = $penimbanganBulanIni->where('status_kbm', 'N')->count();

        // T = Berat badan Tidak Naik
        $t = $penimbanganBulanIni->where('status_kbm', 'T')->count();

        // B = Balita Baru pertama kali ditimbang
        $b = $penimbanganBulanIni->where('status_kbm', 'B')->count();

        // O = Absen bulan lalu
        $o = $penimbanganBulanIni->where('status_kbm', 'O')->count();

        // BGM = Balita di Bawah Garis Merah (Z-Score BB/U < -3)
        $bgm = $penimbanganBulanIni->where('is_bgm', true)->count();

        // Stunting = TB/U di bawah -2 SD
        $stunting = $penimbanganBulanIni->whereIn('status_stunting', ['Pendek', 'Sangat Pendek'])->count();

        // Persentase Kinerja Program Posyandu
        $persenKs = ($s > 0) ? round(($k / $s) * 100, 1) : 0; // Liputan program KMS (target >= 80%)
        $persenDs = ($s > 0) ? round(($d / $s) * 100, 1) : 0; // Partisipasi masyarakat D/S (target >= 80%)
        $persenNd = ($d > 0) ? round(($n / $d) * 100, 1) : 0; // Keberhasilan penimbangan N/D (target >= 80%)
        $persenNs = ($s > 0) ? round(($n / $s) * 100, 1) : 0; // Hasil capaian total N/S

        return [
            'periode' => $periodeBulan,
            'S' => $s,
            'K' => $k,
            'D' => $d,
            'N' => $n,
            'T' => $t,
            'B' => $b,
            'O' => $o,
            'BGM' => $bgm,
            'Stunting' => $stunting,
            'rasio' => [
                'K_S' => $persenKs,
                'D_S' => $persenDs,
                'N_D' => $persenNd,
                'N_S' => $persenNs,
            ]
        ];
    }
}

