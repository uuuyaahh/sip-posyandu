<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use App\Models\MasterImunisasi;
use App\Models\StandarAntropometri;
use Illuminate\Http\Request;

class PortalKmsController extends Controller
{
    public function index()
    {
        return view('portal.cek');
    }

    public function cari(Request $request)
    {
        $validated = $request->validate([
            'identitas_anak' => 'required|string',
            'tanggal_lahir' => 'required|date',
        ], [
            'identitas_anak.required' => 'Nomor NIK Anak (16 digit) atau Kode Unik Balita wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir anak wajib diisi sesuai dokumen.',
        ]);

        $identitas = trim($validated['identitas_anak']);

        // Cari berdasarkan NIK ATAU Kode Balita (untuk bayi baru lahir)
        $balita = Balita::where(function($q) use ($identitas) {
                $q->where('nik_anak', $identitas)
                  ->orWhere('kode_balita', $identitas);
            })
            ->whereDate('tanggal_lahir', $validated['tanggal_lahir'])
            ->with([
                'penimbangan' => function($q) {
                    $q->orderBy('tanggal_ukur', 'asc');
                },
                'riwayatImunisasi.masterImunisasi'
            ])
            ->first();

        if (!$balita) {
            return redirect()->back()->withInput()->with('error', 'Data balita dengan NIK/Kode Balita dan Tanggal Lahir tersebut tidak ditemukan di Posyandu. Silakan periksa kembali atau hubungi kader Posyandu.');
        }

        // Siapkan referensi standar KMS WHO untuk kurva grafik
        $standarBbu = StandarAntropometri::where('indeks', 'BB_U')
            ->where('jenis_kelamin', $balita->jenis_kelamin)
            ->where('parameter_ukur', '<=', 24)
            ->orderBy('parameter_ukur', 'asc')
            ->get();

        $masterImunisasi = MasterImunisasi::orderBy('usia_wajib_bulan', 'asc')->get();
        $riwayatImunisasiIds = $balita->riwayatImunisasi->pluck('master_imunisasi_id')->toArray();

        return view('portal.hasil', compact('balita', 'standarBbu', 'masterImunisasi', 'riwayatImunisasiIds'));
    }
}
