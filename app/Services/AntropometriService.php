<?php

namespace App\Services;

use App\Models\StandarAntropometri;
use App\Models\Penimbangan;
use App\Models\Balita;

class AntropometriService
{
    /**
     * Hitung Z-Score, Klasifikasi Stunting, Skrining LILA, Deteksi Kritis 2T,
     * Guard Edema Bilateral, WHO BIV (+-6 SD), dan Anomali Tinggi Menyusut.
     */
    public function analisaPengukuran(
        $balitaId,
        $usiaBulan,
        $beratBadanKg,
        $tinggiBadanCm,
        $caraUkur = 'telentang',
        $lilaCm = null,
        $isEdema = false
    ) {
        $balita = Balita::findOrFail($balitaId);
        $jk = $balita->jenis_kelamin;

        // 1. Koreksi cara ukur (Standar WHO / Permenkes No. 2 Tahun 2020)
        $tbKoreksi = $tinggiBadanCm;
        if ($usiaBulan < 24 && $caraUkur === 'berdiri') {
            $tbKoreksi -= 0.7; // Dikurangi 0.7 cm jika anak < 2 th diukur berdiri
        } elseif ($usiaBulan >= 24 && $caraUkur === 'telentang') {
            $tbKoreksi += 0.7; // Ditambah 0.7 cm jika anak >= 2 th diukur telentang
        }

        // 2. Hitung Z-Score Asimetris BB/U & TB/U (Permenkes 2/2020)
        $zBbu = $this->hitungZScore('BB_U', $jk, $usiaBulan, $beratBadanKg);
        $zTbu = $this->hitungZScore('TB_U', $jk, $usiaBulan, $tbKoreksi);

        // 3. Guard WHO Biologically Implausible Values (BIV +-6 SD)
        $isBiv = false;
        $bivMessage = null;
        if (($zBbu !== null && abs($zBbu) > 6.0) || ($zTbu !== null && abs($zTbu) > 6.0)) {
            $isBiv = true;
            $bivMessage = "Nilai pengukuran ekstrem (Z-Score BB/U: {$zBbu}, TB/U: {$zTbu}) melampaui batas wajar biologis WHO (±6 SD). Periksa kembali kemungkinan salah ketik angka!";
        }

        // 4. Tentukan Klasifikasi Stunting (Indeks TB/U)
        $statusStunting = 'Normal';
        if ($zTbu !== null) {
            if ($zTbu < -3.0) {
                $statusStunting = 'Sangat Pendek';
            } elseif ($zTbu < -2.0) {
                $statusStunting = 'Pendek';
            } elseif ($zTbu <= 3.0) {
                $statusStunting = 'Normal';
            } else {
                $statusStunting = 'Tinggi';
            }
        }

        // 5. Tentukan Status Gizi (Indeks BB/U), Cek BGM, & Bypass Edema Bilateral (Kwashiorkor)
        $statusGizi = 'Gizi Baik';
        $isBgm = false;
        if ($isEdema) {
            // Edema bilateral menyebabkan BB tampak normal karena retensi cairan -> wajib bypass ke Gizi Buruk
            $statusGizi = 'Gizi Buruk Klinis (Edema - Wajib Rujuk)';
            $isBgm = true;
        } elseif ($zBbu !== null) {
            if ($zBbu < -3.0) {
                $statusGizi = 'Berat Badan Sangat Kurang';
                $isBgm = true;
            } elseif ($zBbu < -2.0) {
                $statusGizi = 'Berat Badan Kurang';
            } elseif ($zBbu <= 1.0) {
                $statusGizi = 'Berat Badan Normal';
            } else {
                $statusGizi = 'Risiko Berat Badan Lebih';
            }
        }

        // 6. Skrining LILA (Lingkar Lengan Atas) untuk Deteksi Wasting Akut
        $statusLila = null;
        if ($lilaCm !== null && $usiaBulan >= 6) {
            if ($lilaCm < 11.5) {
                $statusLila = 'Merah (Gizi Buruk)';
            } elseif ($lilaCm < 12.5) {
                $statusLila = 'Kuning (Gizi Kurang)';
            } else {
                $statusLila = 'Hijau (Normal)';
            }
        }

        // 7. Evaluasi KBM (N / T / B / O), 2T, Height Shrinkage, & Catch-Up Weight
        $penimbanganTerakhir = Penimbangan::where('balita_id', $balitaId)
            ->orderBy('tanggal_ukur', 'desc')
            ->first();

        $maxBbSebelumnya = Penimbangan::where('balita_id', $balitaId)->max('berat_badan_kg');

        $statusKbm = 'B'; // default baru pertama kali
        $is2t = false;
        $isHeightShrinkage = false;
        $prevTb = null;
        $isCatchUpPending = false;
        $isPitaTurun = false;

        if ($penimbanganTerakhir) {
            // Cek Anomali Tinggi Badan Menyusut (TB_t < TB_{t-1})
            if ($tinggiBadanCm < ($penimbanganTerakhir->tinggi_badan_cm - 0.5)) {
                $isHeightShrinkage = true;
                $prevTb = $penimbanganTerakhir->tinggi_badan_cm;
            }

            // Cek Pita KMS Pindah Jalur Turun (> 0.5 SD dalam 1 periode)
            if ($penimbanganTerakhir->z_score_bb_u !== null && $zBbu !== null && ($penimbanganTerakhir->z_score_bb_u - $zBbu) > 0.5) {
                $isPitaTurun = true;
            }

            $selisihBulan = now()->parse($penimbanganTerakhir->tanggal_ukur)->diffInMonths(now());
            if ($selisihBulan > 1.5) {
                $statusKbm = 'O'; // Absen bulan lalu
            } else {
                $deltaBb = $beratBadanKg - $penimbanganTerakhir->berat_badan_kg;
                $kbmMinimal = $this->getKbmMinimal($usiaBulan);
                $statusKbm = ($deltaBb >= $kbmMinimal) ? 'N' : 'T';

                // CEK ATURAN 2T: Jika bulan lalu sudah 'T' dan bulan ini juga 'T' -> KRITIS 2T!
                if ($statusKbm === 'T' && $penimbanganTerakhir->status_kbm === 'T') {
                    $is2t = true;
                }

                // Cek Catch-Up Weight: BB naik dari bulan lalu tetapi belum kembali ke puncak tertinggi sebelumnya
                if ($statusKbm === 'N' && $maxBbSebelumnya && $beratBadanKg < $maxBbSebelumnya) {
                    $isCatchUpPending = true;
                }
            }
        }

        return [
            'z_score_bb_u' => $zBbu,
            'z_score_tb_u' => $zTbu,
            'status_stunting' => $statusStunting,
            'status_gizi' => $statusGizi,
            'status_kbm' => $statusKbm,
            'status_lila' => $statusLila,
            'is_2t' => $is2t,
            'is_bgm' => $isBgm,
            'is_edema' => (bool) $isEdema,
            'is_biv' => $isBiv,
            'biv_message' => $bivMessage,
            'is_height_shrinkage' => $isHeightShrinkage,
            'prev_tb' => $prevTb,
            'is_catch_up_pending' => $isCatchUpPending,
            'is_pita_turun' => $isPitaTurun,
            'tb_koreksi' => round($tbKoreksi, 1),
        ];
    }

    private function hitungZScore($indeks, $jk, $parameterUkur, $nilaiRiil)
    {
        $ref = StandarAntropometri::where('indeks', $indeks)
            ->where('jenis_kelamin', $jk)
            ->orderByRaw("ABS(parameter_ukur - ?)", [$parameterUkur])
            ->first();

        if (!$ref) {
            return null;
        }

        $median = (float) $ref->median;
        if ($nilaiRiil >= $median) {
            $deviasi = (float) ($ref->sd_plus_1 - $median);
            if ($deviasi <= 0) return 0.0;
            return round(($nilaiRiil - $median) / $deviasi, 2);
        } else {
            $deviasi = (float) ($median - $ref->sd_min_1);
            if ($deviasi <= 0) return 0.0;
            return round(($nilaiRiil - $median) / $deviasi, 2);
        }
    }

    private function getKbmMinimal($usiaBulan)
    {
        $tabel = [
            1 => 0.8,
            2 => 0.9,
            3 => 0.8,
            4 => 0.6,
            5 => 0.5,
            6 => 0.4,
            7 => 0.3,
            8 => 0.3,
            9 => 0.3,
            10 => 0.3,
            11 => 0.3,
        ];

        return $tabel[$usiaBulan] ?? 0.2; // Usia >= 12 bulan minimal 0.2 kg
    }
}
