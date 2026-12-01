<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use App\Models\Penimbangan;
use App\Models\LogistikGizi;
use App\Models\DistribusiGizi;
use App\Models\MasterImunisasi;
use App\Models\RiwayatImunisasi;
use App\Services\AntropometriService;
use App\Services\LogistikService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PelayananController extends Controller
{
    /**
     * MEJA 1: Pendaftaran & Kehadiran Balita
     */
    public function index(Request $request)
    {
        $keyword = $request->get('q');
        $periode = $request->get('periode', date('Y-m'));

        $query = Balita::where('status_aktif', 'aktif');
        if ($keyword) {
            $query->where(function($q) use ($keyword) {
                $q->where('nama_anak', 'like', "%{$keyword}%")
                  ->orWhere('nik_anak', 'like', "%{$keyword}%")
                  ->orWhere('kode_balita', 'like', "%{$keyword}%")
                  ->orWhere('nama_ibu', 'like', "%{$keyword}%");
            });
        }

        $balitas = $query->with(['penimbangan' => function($q) use ($periode) {
            $q->where('periode_bulan', $periode);
        }])->paginate(10);

        return view('pelayanan.index', compact('balitas', 'keyword', 'periode'));
    }

    /**
     * Tambah Data Balita Baru di Meja 1 (Mendukung Bayi Baru Lahir Belum Punya NIK)
     */
    public function storeBalita(Request $request)
    {
        $validated = $request->validate([
            'nik_anak' => 'nullable|digits:16|unique:balita,nik_anak',
            'nama_anak' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date|before_or_equal:today',
            'berat_lahir_kg' => 'nullable|numeric|min:0.5|max:10',
            'panjang_lahir_cm' => 'nullable|numeric|min:20|max:70',
            'nama_ibu' => 'required|string|max:255',
            'no_wa_ortu' => 'nullable|string|max:20',
            'alamat_rt_rw' => 'required|string|max:255',
            'punya_kms' => 'required|boolean',
        ]);

        $balita = Balita::create($validated);

        return redirect()->route('pelayanan.timbang', ['balita_id' => $balita->id])
            ->with('success', "Balita {$balita->nama_anak} berhasil didaftarkan dengan Kode: {$balita->kode_balita}! Silakan lanjut ke Meja 2.");
    }

    /**
     * MEJA 2 & 3: Penimbangan, Pengukuran, & KMS Digital
     */
    public function timbang($balita_id)
    {
        $balita = Balita::with(['penimbangan' => function($q) {
            $q->orderBy('tanggal_ukur', 'asc');
        }])->findOrFail($balita_id);

        $usiaBulan = $balita->usia_bulan;
        $riwayatPenimbangan = $balita->penimbangan;

        return view('pelayanan.timbang', compact('balita', 'usiaBulan', 'riwayatPenimbangan'));
    }

    /**
     * Simpan Hasil Pengukuran Meja 2 & Eksekusi Kalkulasi Meja 3 (Termasuk LILA & 2T)
     */
    public function storeTimbang(Request $request, AntropometriService $antropometriService)
    {
        $validated = $request->validate([
            'balita_id' => 'required|exists:balita,id',
            'tanggal_ukur' => 'required|date',
            'usia_bulan' => 'required|integer|min:0|max:60',
            'berat_badan_kg' => 'required|numeric|min:1.5|max:35', // Hard limit validator
            'tinggi_badan_cm' => 'required|numeric|min:40|max:130',
            'lingkar_kepala_cm' => 'nullable|numeric|min:20|max:60',
            'lila_cm' => 'nullable|numeric|min:7|max:25', // Skrining LILA
            'cara_ukur' => 'required|in:telentang,berdiri',
            'jenis_kunjungan' => 'required|in:posyandu,sweeping',
            'is_edema' => 'nullable|boolean',
            'status_asi_eksklusif' => 'nullable|boolean',
            'konfirmasi_tb_valid' => 'nullable|boolean',
        ]);

        $isEdema = $request->boolean('is_edema');

        // Kalkulasi Z-Score, Status Gizi, LILA, Edema, BIV & Deteksi 2T
        $analisa = $antropometriService->analisaPengukuran(
            $validated['balita_id'],
            $validated['usia_bulan'],
            $validated['berat_badan_kg'],
            $validated['tinggi_badan_cm'],
            $validated['cara_ukur'],
            $validated['lila_cm'] ?? null,
            $isEdema
        );

        // Guard 1: Blokir Nilai Mustahil Biologis (WHO BIV +-6 SD)
        if ($analisa['is_biv']) {
            return redirect()->back()->withInput()->with('error', $analisa['biv_message']);
        }

        // Guard 2: Anomali Tinggi Badan Menyusut (TB_t < TB_{t-1})
        if ($analisa['is_height_shrinkage'] && !$request->boolean('konfirmasi_tb_valid')) {
            return redirect()->back()->withInput()->with('error', "Anomali Tinggi Badan Menyusut: TB sebelumnya {$analisa['prev_tb']} cm, sedangkan input saat ini {$validated['tinggi_badan_cm']} cm. Periksa kembali atau centang 'Konfirmasi TB Valid' jika pengukuran benar.");
        }

        $periode = date('Y-m', strtotime($validated['tanggal_ukur']));

        $penimbangan = Penimbangan::updateOrCreate(
            [
                'balita_id' => $validated['balita_id'],
                'periode_bulan' => $periode,
            ],
            [
                'tanggal_ukur' => $validated['tanggal_ukur'],
                'usia_bulan' => $validated['usia_bulan'],
                'berat_badan_kg' => $validated['berat_badan_kg'],
                'tinggi_badan_cm' => $validated['tinggi_badan_cm'],
                'lingkar_kepala_cm' => $validated['lingkar_kepala_cm'],
                'lila_cm' => $validated['lila_cm'] ?? null,
                'status_lila' => $analisa['status_lila'],
                'cara_ukur' => $validated['cara_ukur'],
                'z_score_bb_u' => $analisa['z_score_bb_u'],
                'z_score_tb_u' => $analisa['z_score_tb_u'],
                'status_stunting' => $analisa['status_stunting'],
                'status_gizi' => $analisa['status_gizi'],
                'status_kbm' => $analisa['status_kbm'],
                'is_2t' => $analisa['is_2t'],
                'is_bgm' => $analisa['is_bgm'],
                'is_edema' => $analisa['is_edema'],
                'status_asi_eksklusif' => $request->has('status_asi_eksklusif') && $request->input('status_asi_eksklusif') !== '' ? $request->boolean('status_asi_eksklusif') : null,
                'jenis_kunjungan' => $validated['jenis_kunjungan'],
                'petugas_id' => auth()->id() ?? 1,
            ]
        );

        $pesanNotif = "Pengukuran disimpan! Z-Score TB/U: {$analisa['z_score_tb_u']} ({$analisa['status_stunting']}), KBM: {$analisa['status_kbm']}.";
        if ($analisa['is_edema']) {
            $pesanNotif = "PERINGATAN DARURAT: Terdeteksi EDEMA BILATERAL (Gizi Buruk Klinis)! Balita wajib segera dirujuk ke Puskesmas/RS.";
        } elseif ($analisa['is_2t']) {
            $pesanNotif = "PERINGATAN KRITIS: Balita terdeteksi 2T (Berat Badan Tidak Naik 2 Kali Berturut-turut)! Wajib dirujuk ke Puskesmas Pembina.";
        } elseif ($analisa['is_catch_up_pending']) {
            $pesanNotif .= " Catatan: BB naik (N), namun belum kembali ke berat puncak tertinggi sebelumnya (pantau Catch-Up Weight).";
        } elseif ($analisa['is_pita_turun']) {
            $pesanNotif .= " Peringatan: Kurva Z-Score BB/U turun > 0.5 SD (pindah jalur pita KMS).";
        }

        $isAlert = $analisa['is_2t'] || $analisa['is_edema'];

        return redirect()->route('pelayanan.meja4', ['penimbangan_id' => $penimbangan->id])
            ->with($isAlert ? 'error' : 'success', $pesanNotif);
    }

    /**
     * MEJA 4: Konseling & Distribusi Logistik Gizi
     */
    public function meja4($penimbangan_id, LogistikService $logistikService)
    {
        $penimbangan = Penimbangan::with(['balita', 'distribusiGizi.logistik'])->findOrFail($penimbangan_id);
        $evaluasi = $logistikService->evaluasiPenerima($penimbangan);
        $rekomendasi = $evaluasi['items'];
        $catatanGizi = $evaluasi['catatan'];

        // Cari batch FEFO untuk masing-masing rekomendasi
        foreach ($rekomendasi as &$r) {
            $batchFefo = LogistikGizi::where('kategori', $r['kategori'])
                ->where('stok_sisa', '>', 0)
                ->where('tanggal_kedaluwarsa', '>', now())
                ->orderBy('tanggal_kedaluwarsa', 'asc')
                ->first();
            $r['batch'] = $batchFefo;
        }

        return view('pelayanan.meja4', compact('penimbangan', 'rekomendasi', 'catatanGizi'));
    }

    /**
     * Konfirmasi Distribusi Logistik Gizi FEFO (Mendukung Partial Batch Looping)
     */
    public function storeMeja4(Request $request, LogistikService $logistikService)
    {
        $validated = $request->validate([
            'penimbangan_id' => 'required|exists:penimbangan,id',
            'balita_id' => 'required|exists:balita,id',
            'kategori' => 'required|in:PMT,VIT_A_BIRU,VIT_A_MERAH',
            'alasan' => 'required|string',
            'jumlah_diberikan' => 'nullable|integer|min:1|max:10',
        ]);

        $res = $logistikService->salurkanLogistik(
            $validated['penimbangan_id'],
            $validated['balita_id'],
            $validated['kategori'],
            $validated['alasan'],
            $validated['jumlah_diberikan'] ?? 1
        );

        if ($res['success']) {
            return redirect()->back()->with('success', $res['message']);
        } else {
            return redirect()->back()->with('error', $res['message']);
        }
    }

    /**
     * MEJA 5: Pelayanan Kesehatan & Imunisasi
     */
    public function meja5($balita_id)
    {
        $balita = Balita::with('riwayatImunisasi.masterImunisasi')->findOrFail($balita_id);
        $masterImunisasi = MasterImunisasi::orderBy('usia_wajib_bulan', 'asc')->get();
        $riwayatIds = $balita->riwayatImunisasi->where('status_tindakan', 'Selesai')->pluck('master_imunisasi_id')->toArray();

        return view('pelayanan.meja5', compact('balita', 'masterImunisasi', 'riwayatIds'));
    }

    /**
     * Catat Tindakan Imunisasi Baru (Dukungan Interval 28 Hari, Batas Usia, Ditunda Sakit, & RS Luar)
     */
    public function storeImunisasi(Request $request)
    {
        $validated = $request->validate([
            'balita_id' => 'required|exists:balita,id',
            'master_imunisasi_id' => 'required|exists:master_imunisasi,id',
            'tanggal_suntik' => 'required|date',
            'nomor_batch_vaksin' => 'nullable|string|max:50',
            'lokasi_suntik' => 'nullable|in:Posyandu_Ini,Puskesmas,RS_Klinik_Luar',
            'status_tindakan' => 'nullable|in:Selesai,Ditunda_Sakit',
        ]);

        $balita = Balita::findOrFail($validated['balita_id']);
        $vaksin = MasterImunisasi::findOrFail($validated['master_imunisasi_id']);
        $statusTindakan = $validated['status_tindakan'] ?? 'Selesai';
        $lokasiSuntik = $validated['lokasi_suntik'] ?? 'Posyandu_Ini';

        if ($statusTindakan === 'Selesai') {
            // 1. Cek Batas Usia Maksimal Vaksin (misal Rotavirus max 6 bulan)
            if ($vaksin->usia_batas_maks_bulan !== null && $balita->usia_bulan > $vaksin->usia_batas_maks_bulan) {
                return redirect()->back()->with('error', "Kontraindikasi Usia untuk {$vaksin->nama_vaksin} (usia anak: {$balita->usia_bulan} bln, batas maks: {$vaksin->usia_batas_maks_bulan} bln). {$vaksin->peringatan_medis}");
            }

            // 2. Cek Interval Minimal 28 Hari antar dosis seri vaksin sejenis (DPT, OPV, PCV, RV)
            $prefixSeri = preg_replace('/[0-9]+$/', '', $vaksin->kode_vaksin);
            if ($prefixSeri !== $vaksin->kode_vaksin) {
                $dosisSebelumnya = RiwayatImunisasi::where('balita_id', $balita->id)
                    ->where('status_tindakan', 'Selesai')
                    ->where('master_imunisasi_id', '!=', $vaksin->id)
                    ->whereHas('masterImunisasi', function ($q) use ($prefixSeri) {
                        $q->where('kode_vaksin', 'like', $prefixSeri . '%');
                    })
                    ->orderBy('tanggal_suntik', 'desc')
                    ->first();

                if ($dosisSebelumnya) {
                    $selisihHari = Carbon::parse($dosisSebelumnya->tanggal_suntik)->diffInDays(Carbon::parse($validated['tanggal_suntik']), false);
                    $intervalMin = $vaksin->interval_min_hari ?? 28;
                    if ($selisihHari >= 0 && $selisihHari < $intervalMin) {
                        return redirect()->back()->with('error', "Aturan Interval Imunisasi (Permenkes 12/2017): Jarak dosis seri {$prefixSeri} minimal {$intervalMin} hari. Dosis sebelumnya baru diberikan {$selisihHari} hari lalu.");
                    }
                }
            }
        }

        RiwayatImunisasi::updateOrCreate(
            [
                'balita_id' => $validated['balita_id'],
                'master_imunisasi_id' => $validated['master_imunisasi_id'],
            ],
            [
                'tanggal_suntik' => $validated['tanggal_suntik'],
                'nomor_batch_vaksin' => $validated['nomor_batch_vaksin'],
                'lokasi_suntik' => $lokasiSuntik,
                'status_tindakan' => $statusTindakan,
                'petugas_id' => auth()->id() ?? 2,
            ]
        );

        $msg = $statusTindakan === 'Ditunda_Sakit'
            ? "Status imunisasi {$vaksin->nama_vaksin} dicatat sebagai DITUNDA (Sakit/Demam). Jadwalkan ulang bulan depan."
            : "Tindakan imunisasi {$vaksin->nama_vaksin} ({$lokasiSuntik}) berhasil dicatat di Meja 5!";

        return redirect()->back()->with($statusTindakan === 'Ditunda_Sakit' ? 'error' : 'success', $msg);
    }
}
