@extends('layouts.app')

@section('title', 'Laporan Bulanan SKDN Posyandu')

@section('content')
<div class="space-y-6">

    <!-- Header & Action Buttons -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 print:hidden">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-md">Pelaporan Wajib Puskesmas</span>
                <h1 class="text-2xl font-black text-slate-800 mt-1">Laporan Bulanan SKDN & Status Gizi Balita</h1>
                <p class="text-slate-500 text-sm mt-0.5">Rekapitulasi otomatis data penimbangan, liputan program, dan keberhasilan penimbangan.</p>
            </div>
            
            <div class="flex items-center gap-2">
                <form method="GET" action="{{ route('laporan.skdn') }}" class="flex items-center gap-2">
                    <input type="month" name="periode" value="{{ $periode }}" onchange="this.form.submit()" class="border border-slate-300 rounded-xl px-3 py-2 text-sm bg-slate-50 text-slate-700 font-medium">
                </form>
                <button type="button" onclick="window.print()" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-sm font-bold shadow-sm transition flex items-center gap-2">
                    <i class="fa-solid fa-print"></i> Cetak / Simpan PDF
                </button>
            </div>
        </div>
    </div>

    <!-- Area Dokumen Resmi SKDN (Printable) -->
    <div class="bg-white p-8 sm:p-10 rounded-2xl border border-slate-200 shadow-sm print:border-none print:shadow-none print:p-0">
        
        <!-- KOP Surat Resmi -->
        <div class="text-center pb-6 border-b-2 border-slate-800 mb-6">
            <h3 class="text-xs font-bold uppercase tracking-widest text-slate-500">Pemerintah Kabupaten / Kota &bull; Dinas Kesehatan &bull; UPTD Puskesmas</h3>
            <h2 class="text-xl font-black text-slate-900 uppercase mt-1">POS PELAYANAN TERPADU (POSYANDU) DUSUN MELATI</h2>
            <p class="text-xs text-slate-600 mt-0.5">Alamat: Jl. Melati Raya No. 12, RW 04, Desa Sejahtera &bull; Kode Pos: 40123</p>
            <h4 class="text-sm font-black text-emerald-800 uppercase mt-4 tracking-wide bg-emerald-50 py-1.5 rounded-lg border border-emerald-200">
                REKAPITULASI LAPORAN BULANAN HASIL PENIMBANGAN (SKDN) & STATUS GIZI
            </h4>
            <p class="text-xs text-slate-500 mt-1">Periode Penimbangan: <strong>{{ Carbon\Carbon::parse($periode . '-01')->translatedFormat('F Y') }}</strong></p>
        </div>

        <!-- 4 Kotak Indikator Utama SKDN -->
        <div class="grid grid-cols-4 gap-4 mb-6">
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 text-center">
                <span class="text-xs font-bold text-slate-500 block uppercase">Sasaran Total (S)</span>
                <span class="text-3xl font-black text-slate-800 mt-1 block">{{ $skdn['S'] }}</span>
                <span class="text-[11px] text-slate-400 mt-0.5 block">Balita Terdaftar</span>
            </div>
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 text-center">
                <span class="text-xs font-bold text-slate-500 block uppercase">Punya KMS (K)</span>
                <span class="text-3xl font-black text-slate-800 mt-1 block">{{ $skdn['K'] }}</span>
                <span class="text-[11px] text-emerald-700 font-bold mt-0.5 block">K/S: {{ $skdn['rasio']['K_S'] }}%</span>
            </div>
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 text-center">
                <span class="text-xs font-bold text-slate-500 block uppercase">Ditimbang (D)</span>
                <span class="text-3xl font-black text-emerald-700 mt-1 block">{{ $skdn['D'] }}</span>
                <span class="text-[11px] text-emerald-700 font-bold mt-0.5 block">D/S: {{ $skdn['rasio']['D_S'] }}%</span>
            </div>
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 text-center">
                <span class="text-xs font-bold text-slate-500 block uppercase">Berat Naik (N)</span>
                <span class="text-3xl font-black text-blue-700 mt-1 block">{{ $skdn['N'] }}</span>
                <span class="text-[11px] text-blue-700 font-bold mt-0.5 block">N/D: {{ $skdn['rasio']['N_D'] }}%</span>
            </div>
        </div>

        <!-- Tabel Rincian Data SKDN & Indikator Gizi -->
        <div class="mb-6">
            <h5 class="text-xs font-extrabold text-slate-800 uppercase tracking-wider mb-2">Tabel 1: Indikator Evaluasi Kinerja Posyandu</h5>
            <table class="w-full text-left text-xs border border-slate-300">
                <thead class="bg-slate-100 border-b border-slate-300">
                    <tr>
                        <th class="p-2.5 border-r border-slate-300">Indikator Kinerja</th>
                        <th class="p-2.5 border-r border-slate-300 text-center">Formula Perhitungan</th>
                        <th class="p-2.5 border-r border-slate-300 text-center">Target Nasional</th>
                        <th class="p-2.5 text-center">Hasil Capaian (%)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    <tr>
                        <td class="p-2.5 border-r border-slate-200 font-semibold">Liputan Kepemilikan KMS (K/S)</td>
                        <td class="p-2.5 border-r border-slate-200 text-center font-mono">(K / S) &times; 100%</td>
                        <td class="p-2.5 border-r border-slate-200 text-center">&ge; 80%</td>
                        <td class="p-2.5 text-center font-bold {{ $skdn['rasio']['K_S'] >= 80 ? 'text-emerald-700' : 'text-rose-600' }}">{{ $skdn['rasio']['K_S'] }}%</td>
                    </tr>
                    <tr>
                        <td class="p-2.5 border-r border-slate-200 font-semibold">Tingkat Partisipasi Masyarakat (D/S)</td>
                        <td class="p-2.5 border-r border-slate-200 text-center font-mono">(D / S) &times; 100%</td>
                        <td class="p-2.5 border-r border-slate-200 text-center">&ge; 80%</td>
                        <td class="p-2.5 text-center font-bold {{ $skdn['rasio']['D_S'] >= 80 ? 'text-emerald-700' : 'text-rose-600' }}">{{ $skdn['rasio']['D_S'] }}%</td>
                    </tr>
                    <tr>
                        <td class="p-2.5 border-r border-slate-200 font-semibold">Tingkat Keberhasilan Penimbangan (N/D)</td>
                        <td class="p-2.5 border-r border-slate-200 text-center font-mono">(N / D) &times; 100%</td>
                        <td class="p-2.5 border-r border-slate-200 text-center">&ge; 80%</td>
                        <td class="p-2.5 text-center font-bold {{ $skdn['rasio']['N_D'] >= 80 ? 'text-emerald-700' : 'text-rose-600' }}">{{ $skdn['rasio']['N_D'] }}%</td>
                    </tr>
                    <tr>
                        <td class="p-2.5 border-r border-slate-200 font-semibold">Capaian Program Total (N/S)</td>
                        <td class="p-2.5 border-r border-slate-200 text-center font-mono">(N / S) &times; 100%</td>
                        <td class="p-2.5 border-r border-slate-200 text-center">&ge; 60%</td>
                        <td class="p-2.5 text-center font-bold text-slate-800">{{ $skdn['rasio']['N_S'] }}%</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Tabel Rincian Status Tambahan -->
        <div class="grid grid-cols-2 gap-4 mb-8">
            <div class="p-3 border border-slate-200 rounded-xl text-xs">
                <span class="font-bold text-slate-800 block mb-1">Rincian Hasil Penimbangan:</span>
                <ul class="space-y-1 text-slate-600">
                    <li>&bull; Tidak Naik (T): <strong>{{ $skdn['T'] }} Balita</strong></li>
                    <li>&bull; Balita Baru (B): <strong>{{ $skdn['B'] }} Balita</strong></li>
                    <li>&bull; Absen Bulan Lalu (O): <strong>{{ $skdn['O'] }} Balita</strong></li>
                </ul>
            </div>
            <div class="p-3 border border-slate-200 rounded-xl text-xs">
                <span class="font-bold text-slate-800 block mb-1">Status Kesehatan & Risiko:</span>
                <ul class="space-y-1 text-slate-600">
                    <li>&bull; Bawah Garis Merah (BGM): <strong class="text-rose-600">{{ $skdn['BGM'] }} Balita</strong></li>
                    <li>&bull; Indikasi Risiko Stunting: <strong class="text-rose-600">{{ $skdn['Stunting'] }} Balita</strong></li>
                    <li>&bull; Kunjungan Sweeping: <strong>{{ $daftarPenimbangan->where('jenis_kunjungan', 'sweeping')->count() }} Balita</strong></li>
                </ul>
            </div>
        </div>

        <!-- Lembar Tanda Tangan Resmi -->
        <div class="mt-12 pt-6 flex justify-between text-xs text-center">
            <div class="w-48">
                <p class="text-slate-500 mb-16">Mengetahui,<br><strong>Bidan Desa / Puskesmas Pembina</strong></p>
                <p class="font-bold text-slate-900 border-b border-slate-800 pb-1">Bidan Nurul, S.Tr.Keb</p>
                <p class="text-[10px] text-slate-500 mt-0.5">NIP: 19880415 201201 2 003</p>
            </div>

            <div class="w-48">
                <p class="text-slate-500 mb-16">Dusun Melati, {{ date('d F Y') }}<br><strong>Ketua Kader Posyandu</strong></p>
                <p class="font-bold text-slate-900 border-b border-slate-800 pb-1">Siti Aminah</p>
                <p class="text-[10px] text-slate-500 mt-0.5">Kader Pelaksana Posyandu</p>
            </div>
        </div>

    </div>

</div>
@endsection

