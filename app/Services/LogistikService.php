<?php

namespace App\Services;

use App\Models\LogistikGizi;
use App\Models\DistribusiGizi;
use App\Models\Penimbangan;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LogistikService
{
    /**
     * Evaluasi kelayakan balita menerima PMT & Vitamin A
     * Dilengkapi cek interval minimal 6 bulan Vitamin A & evaluasi Before-After PMT.
     */
    public function evaluasiPenerima(Penimbangan $penimbangan)
    {
        $rekomendasi = [];
        $catatan = [];

        // 1. Rekomendasi PMT Pemulihan (Dipicu oleh: Edema, 2T, Status T, LILA Kurang/Buruk, BB/U Kurang, atau Stunting)
        $alasanPmt = [];
        if ($penimbangan->is_edema) {
            $alasanPmt[] = 'EDEMA BILATERAL (Gizi Buruk Klinis - Prioritas Rujuk)';
        }
        if ($penimbangan->is_2t) {
            $alasanPmt[] = 'KASUS 2T (Berat Badan Tidak Naik 2 Kali Berturut-turut)';
        }
        if ($penimbangan->status_kbm === 'T' && !$penimbangan->is_2t) {
            $alasanPmt[] = 'Kenaikan BB Tidak Memenuhi KBM (T)';
        }
        if ($penimbangan->lila_cm && $penimbangan->lila_cm < 12.5) {
            $alasanPmt[] = 'Skrining LILA Rendah (' . $penimbangan->lila_cm . ' cm - ' . $penimbangan->status_lila . ')';
        }
        if (in_array($penimbangan->status_gizi, ['Berat Badan Kurang', 'Berat Badan Sangat Kurang'])) {
            $alasanPmt[] = 'Status Gizi ' . $penimbangan->status_gizi;
        }
        if (in_array($penimbangan->status_stunting, ['Pendek', 'Sangat Pendek'])) {
            $alasanPmt[] = 'Terindikasi Stunting (' . $penimbangan->status_stunting . ')';
        }

        if (!empty($alasanPmt)) {
            $rekomendasi[] = [
                'kategori' => 'PMT',
                'nama' => 'Paket Biskuit PMT Pemulihan Balita (Kemenkes)',
                'alasan' => implode(' &bull; ', $alasanPmt),
            ];
        }

        // 2. Cek Evaluasi Efektivitas Intervensi PMT Sebelumnya (Before-After Tracking)
        $pmtSebelumnya = DistribusiGizi::where('balita_id', $penimbangan->balita_id)
            ->whereDate('tanggal_distribusi', '<', $penimbangan->tanggal_ukur)
            ->whereHas('logistik', function ($q) {
                $q->where('kategori', 'PMT');
            })
            ->orderBy('tanggal_distribusi', 'desc')
            ->first();

        if ($pmtSebelumnya) {
            if ($penimbangan->status_kbm === 'N' && !$penimbangan->is_edema) {
                $catatan['evaluasi_pmt'] = [
                    'status' => 'berhasil',
                    'pesan' => 'Intervensi PMT Sebelumnya Berhasil: Balita menerima PMT pada ' . $pmtSebelumnya->tanggal_distribusi->format('d/m/Y') . ' dan bulan ini berat badan NAIK (N).',
                ];
            } else {
                $catatan['evaluasi_pmt'] = [
                    'status' => 'gagal',
                    'pesan' => 'Evaluasi PMT Sebelumnya (' . $pmtSebelumnya->tanggal_distribusi->format('d/m/Y') . '): Berat badan belum naik sesuai KBM. Pertimbangkan konsultasi gizi lanjutan / rujuk Puskesmas.',
                ];
            }
        }

        // 3. Rekomendasi Vitamin A dengan Cek Interval Minimal 6 Bulan (Anti-Hipervitaminosis)
        $usia = $penimbangan->usia_bulan;
        $batasEnamBulan = Carbon::parse($penimbangan->tanggal_ukur)->subMonths(6);

        $vitATerakhir = DistribusiGizi::where('balita_id', $penimbangan->balita_id)
            ->whereDate('tanggal_distribusi', '>', $batasEnamBulan)
            ->whereHas('logistik', function ($q) {
                $q->whereIn('kategori', ['VIT_A_BIRU', 'VIT_A_MERAH']);
            })
            ->orderBy('tanggal_distribusi', 'desc')
            ->first();

        if ($vitATerakhir) {
            $catatan['vit_a_skip'] = 'Suplemen Vitamin A dilewati: balita sudah menerima dosis pada ' . $vitATerakhir->tanggal_distribusi->format('d/m/Y') . ' (interval minimal 6 bulan untuk mencegah toksisitas).';
        } else {
            if ($usia >= 6 && $usia <= 11) {
                $rekomendasi[] = [
                    'kategori' => 'VIT_A_BIRU',
                    'nama' => 'Kapsul Vitamin A Biru (100.000 IU)',
                    'alasan' => 'Balita usia 6-11 bulan (Belum menerima Vit A dalam 6 bulan terakhir)',
                ];
            } elseif ($usia >= 12 && $usia <= 59) {
                $rekomendasi[] = [
                    'kategori' => 'VIT_A_MERAH',
                    'nama' => 'Kapsul Vitamin A Merah (200.000 IU)',
                    'alasan' => 'Balita usia 12-59 bulan (Belum menerima Vit A dalam 6 bulan terakhir)',
                ];
            }
        }

        return [
            'items' => $rekomendasi,
            'catatan' => $catatan,
        ];
    }

    /**
     * Potong stok logistik berdasarkan algoritma FEFO (First Expired, First Out)
     * Mendukung Partial Batch Looping Deduction lintas batch dalam DB Transaction + lockForUpdate.
     */
    public function salurkanLogistik($penimbanganId, $balitaId, $kategori, $alasan, $jumlah = 1)
    {
        $jumlah = max(1, (int) $jumlah);

        return DB::transaction(function () use ($penimbanganId, $balitaId, $kategori, $alasan, $jumlah) {
            $batches = LogistikGizi::where('kategori', $kategori)
                ->where('stok_sisa', '>', 0)
                ->where('tanggal_kedaluwarsa', '>', now())
                ->orderBy('tanggal_kedaluwarsa', 'asc')
                ->lockForUpdate()
                ->get();

            $totalStokTersedia = $batches->sum('stok_sisa');
            if ($totalStokTersedia < $jumlah) {
                return [
                    'success' => false,
                    'message' => "Stok aktif untuk kategori {$kategori} tidak mencukupi (tersisa {$totalStokTersedia}, dibutuhkan {$jumlah}).",
                ];
            }

            $sisaKebutuhan = $jumlah;
            $batchTerpakai = [];
            $lastDistribusi = null;

            // Partial Batch Looping Deduction: habiskan batch kedaluwarsa terdekat terlebih dahulu
            foreach ($batches as $batch) {
                if ($sisaKebutuhan <= 0) break;

                $ambil = min($batch->stok_sisa, $sisaKebutuhan);
                $batch->stok_sisa -= $ambil;
                $batch->save();

                $lastDistribusi = DistribusiGizi::create([
                    'penimbangan_id' => $penimbanganId,
                    'balita_id' => $balitaId,
                    'logistik_id' => $batch->id,
                    'jumlah_diberikan' => $ambil,
                    'tanggal_distribusi' => now()->toDateString(),
                    'alasan_pemberian' => $alasan,
                ]);

                $batchTerpakai[] = "{$batch->nomor_batch} ({$ambil} {$batch->satuan}, ED: {$batch->tanggal_kedaluwarsa->format('d/m/Y')})";
                $sisaKebutuhan -= $ambil;
            }

            return [
                'success' => true,
                'message' => 'Distribusi FEFO berhasil disalurkan dari batch: ' . implode('; ', $batchTerpakai),
                'data' => $lastDistribusi,
            ];
        });
    }
}
