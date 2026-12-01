<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use App\Models\Penimbangan;
use Illuminate\Http\Request;

class SweepingController extends Controller
{
    public function index(Request $request)
    {
        $periode = $request->get('periode', date('Y-m'));

        // ID balita yang sudah ditimbang pada bulan ini (Himpunan D)
        $ditimbangIds = Penimbangan::where('periode_bulan', $periode)
            ->pluck('balita_id')
            ->toArray();

        // Balita aktif yang BELUM ditimbang (Target Sweeping = S \ D), diurutkan per rute RT/RW
        $targetSweeping = Balita::where('status_aktif', 'aktif')
            ->whereNotIn('id', $ditimbangIds)
            ->with(['penimbangan' => function($q) {
                $q->orderBy('tanggal_ukur', 'desc')->take(1);
            }])
            ->orderBy('alamat_rt_rw', 'asc')
            ->orderBy('nama_anak', 'asc')
            ->get();

        // Kelompokkan kakak-adik berdasarkan nomor WA ibu untuk penggabungan pesan WA
        $groupedByPhone = [];
        foreach ($targetSweeping as $balita) {
            $noWa = preg_replace('/[^0-9]/', '', $balita->no_wa_ortu ?? '');
            if (str_starts_with($noWa, '0')) {
                $noWa = '62' . substr($noWa, 1);
            }
            $balita->wa_normalized = $noWa;

            if ($noWa) {
                $groupedByPhone[$noWa]['nama_ibu'] = $balita->nama_ibu;
                $groupedByPhone[$noWa]['anak'][] = $balita->nama_anak;
            }
        }

        // Buat tautan WhatsApp personal atau gabungan kakak-adik
        foreach ($targetSweeping as $balita) {
            $noWa = $balita->wa_normalized;
            if ($noWa) {
                $daftarAnak = $groupedByPhone[$noWa]['anak'];
                $teksAnak = count($daftarAnak) > 1
                    ? 'ananda ' . implode(' dan ', $daftarAnak)
                    : 'ananda ' . $balita->nama_anak;

                $pesan = "Halo Bunda {$balita->nama_ibu}, kami dari Posyandu ingin menginformasikan bahwa {$teksAnak} belum melakukan penimbangan dan pemantauan tumbuh kembang untuk periode bulan {$periode}. Kader kami berencana melakukan kunjungan rumah (sweeping). Mohon konfirmasi kesediaan Bunda ya. Terima kasih.";
                $balita->wa_link = "https://wa.me/{$noWa}?text=" . rawurlencode($pesan);
                $balita->is_sibling_merged = count($daftarAnak) > 1;
            } else {
                $balita->wa_link = null;
                $balita->is_sibling_merged = false;
            }
        }

        return view('sweeping.index', compact('targetSweeping', 'periode'));
    }
}
