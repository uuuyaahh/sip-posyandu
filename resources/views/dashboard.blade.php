@extends('layouts.app')

@section('title', 'Dashboard Posyandu')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800 flex items-center gap-2">
                <span>Dashboard Pelayanan Posyandu</span>
                <span class="bg-emerald-100 text-emerald-800 text-xs px-2.5 py-1 rounded-full font-bold">Periode: {{ $periode }}</span>
            </h1>
            <p class="text-slate-500 text-sm mt-1">Pemantauan Tumbuh Kembang, Deteksi Dini Stunting, Logistik FEFO, & Rekapitulasi SKDN</p>
        </div>
        <div class="flex items-center gap-2">
            <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2">
                <input type="month" name="periode" value="{{ $periode }}" onchange="this.form.submit()" class="border border-slate-300 rounded-lg px-3 py-1.5 text-sm bg-slate-50 text-slate-700 font-medium focus:ring-2 focus:ring-emerald-500">
            </form>
            <a href="{{ route('pelayanan.index') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-sm font-bold shadow-sm transition flex items-center gap-2">
                <i class="fa-solid fa-play"></i> Buka Layanan Hari Ini
            </a>
        </div>
    </div>

    <!-- Alert Logistik Kritis FEFO jika ada -->
    @if($logistikKritis->count() > 0)
    <div class="bg-amber-50 border-l-4 border-amber-500 p-4 rounded-xl shadow-sm flex items-start justify-between">
        <div class="flex items-start gap-3">
            <i class="fa-solid fa-triangle-exclamation text-amber-500 text-xl mt-0.5"></i>
            <div>
                <h4 class="text-sm font-bold text-amber-900">Peringatan Manajemen Logistik (FEFO Alert):</h4>
                <p class="text-xs text-amber-800 mt-0.5">
                    Terdapat <strong>{{ $logistikKritis->count() }} batch barang</strong> yang mendekati masa kedaluwarsa (&le; 30 hari). Prioritaskan distribusi segera!
                </p>
                <div class="mt-2 flex flex-wrap gap-2">
                    @foreach($logistikKritis as $lk)
                        <span class="text-xs bg-white text-amber-900 border border-amber-300 px-2.5 py-1 rounded-md font-semibold">
                            {{ $lk->nama_item }} (Batch: {{ $lk->nomor_batch }}) - ED: {{ $lk->tanggal_kedaluwarsa->format('d M Y') }} (Sisa: {{ $lk->stok_sisa }} {{ $lk->satuan }})
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
        <a href="{{ route('logistik.index') }}" class="text-xs font-bold text-amber-900 underline hover:text-amber-700">Lihat Gudang</a>
    </div>
    @endif

    <!-- 4 Kartu Metrik Utama -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Balita (S) -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Total Sasaran (S)</span>
                <span class="text-3xl font-black text-slate-800 mt-1 block">{{ $totalBalita }}</span>
                <span class="text-xs text-slate-500 mt-1 block">Balita aktif terdaftar</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-children"></i>
            </div>
        </div>

        <!-- Hadir Ditimbang (D) -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Ditimbang (D)</span>
                <span class="text-3xl font-black text-emerald-600 mt-1 block">{{ $ditimbangBulanIni }}</span>
                <span class="text-xs text-emerald-700 font-semibold mt-1 block">
                    Partisipasi D/S: {{ $skdn['rasio']['D_S'] }}%
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-scale-balanced"></i>
            </div>
        </div>

        <!-- Risiko Stunting -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Indikasi Stunting</span>
                <span class="text-3xl font-black text-rose-600 mt-1 block">{{ $balitaStunting }}</span>
                <span class="text-xs text-rose-700 font-semibold mt-1 block">TB/U &lt; -2 SD</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-ruler-vertical"></i>
            </div>
        </div>

        <!-- Target Sweeping -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Target Sweeping (S-D)</span>
                <span class="text-3xl font-black text-amber-600 mt-1 block">{{ $targetSweeping }}</span>
                <span class="text-xs text-amber-700 font-semibold mt-1 block">Belum hadir bulan ini</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-house-user"></i>
            </div>
        </div>
    </div>

    <!-- Pintasan Sistem 5 Meja Operasional -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <h3 class="text-base font-extrabold text-slate-800 mb-4 flex items-center gap-2">
            <i class="fa-solid fa-route text-emerald-600"></i> Alur Kerja 5 Meja Posyandu Terintegrasi
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-5 gap-3">
            <a href="{{ route('pelayanan.index') }}" class="p-4 rounded-xl border border-emerald-200 bg-emerald-50/50 hover:bg-emerald-100/50 transition group">
                <span class="text-xs font-bold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-full inline-block mb-2">Meja 1</span>
                <h4 class="font-bold text-slate-800 text-sm group-hover:text-emerald-700">Pendaftaran</h4>
                <p class="text-xs text-slate-500 mt-1">Cek kehadiran & input balita baru</p>
            </a>
            <a href="{{ route('pelayanan.index') }}" class="p-4 rounded-xl border border-blue-200 bg-blue-50/50 hover:bg-blue-100/50 transition group">
                <span class="text-xs font-bold text-blue-700 bg-blue-100 px-2 py-0.5 rounded-full inline-block mb-2">Meja 2</span>
                <h4 class="font-bold text-slate-800 text-sm group-hover:text-blue-700">Penimbangan</h4>
                <p class="text-xs text-slate-500 mt-1">Ukur BB, TB/PB, Lingkar Kepala</p>
            </a>
            <a href="{{ route('pelayanan.index') }}" class="p-4 rounded-xl border border-indigo-200 bg-indigo-50/50 hover:bg-indigo-100/50 transition group">
                <span class="text-xs font-bold text-indigo-700 bg-indigo-100 px-2 py-0.5 rounded-full inline-block mb-2">Meja 3</span>
                <h4 class="font-bold text-slate-800 text-sm group-hover:text-indigo-700">KMS Digital</h4>
                <p class="text-xs text-slate-500 mt-1">Otomasi Z-Score & Deteksi Stunting</p>
            </a>
            <a href="{{ route('logistik.index') }}" class="p-4 rounded-xl border border-purple-200 bg-purple-50/50 hover:bg-purple-100/50 transition group">
                <span class="text-xs font-bold text-purple-700 bg-purple-100 px-2 py-0.5 rounded-full inline-block mb-2">Meja 4</span>
                <h4 class="font-bold text-slate-800 text-sm group-hover:text-purple-700">Logistik Gizi</h4>
                <p class="text-xs text-slate-500 mt-1">Seleksi PMT & Vit A metode FEFO</p>
            </a>
            <a href="{{ route('pelayanan.index') }}" class="p-4 rounded-xl border border-rose-200 bg-rose-50/50 hover:bg-rose-100/50 transition group">
                <span class="text-xs font-bold text-rose-700 bg-rose-100 px-2 py-0.5 rounded-full inline-block mb-2">Meja 5</span>
                <h4 class="font-bold text-slate-800 text-sm group-hover:text-rose-700">Imunisasi</h4>
                <p class="text-xs text-slate-500 mt-1">Matriks jadwal vaksin dasar anak</p>
            </a>
        </div>
    </div>

    <!-- Grid: SKDN Report Snapshot & Data Penimbangan Terkini -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Snapshot SKDN -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-extrabold text-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-file-waveform text-emerald-600"></i> Rekap SKDN Bulan Ini
                    </h3>
                    <a href="{{ route('laporan.skdn', ['periode' => $periode]) }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-800">Detail & Export &rarr;</a>
                </div>

                <div class="space-y-3">
                    <div class="flex items-center justify-between text-sm py-1.5 border-b border-slate-100">
                        <span class="text-slate-600 font-medium">Semua Sasaran (S)</span>
                        <span class="font-black text-slate-800">{{ $skdn['S'] }} Anak</span>
                    </div>
                    <div class="flex items-center justify-between text-sm py-1.5 border-b border-slate-100">
                        <span class="text-slate-600 font-medium">Memiliki KMS (K)</span>
                        <span class="font-black text-slate-800">{{ $skdn['K'] }} ({{ $skdn['rasio']['K_S'] }}%)</span>
                    </div>
                    <div class="flex items-center justify-between text-sm py-1.5 border-b border-slate-100">
                        <span class="text-slate-600 font-medium">Datang Ditimbang (D)</span>
                        <span class="font-black text-emerald-700">{{ $skdn['D'] }} ({{ $skdn['rasio']['D_S'] }}%)</span>
                    </div>
                    <div class="flex items-center justify-between text-sm py-1.5 border-b border-slate-100">
                        <span class="text-slate-600 font-medium">Berat Badan Naik (N)</span>
                        <span class="font-black text-blue-700">{{ $skdn['N'] }} (N/D: {{ $skdn['rasio']['N_D'] }}%)</span>
                    </div>
                    <div class="flex items-center justify-between text-sm py-1.5 border-b border-slate-100">
                        <span class="text-slate-600 font-medium">Tidak Naik (T) / BGM</span>
                        <span class="font-bold text-amber-600">{{ $skdn['T'] }} T / {{ $skdn['BGM'] }} BGM</span>
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-4 border-t border-slate-100 bg-slate-50 p-3 rounded-xl text-center">
                <span class="text-xs text-slate-500 block">Tingkat Keberhasilan Penimbangan (N/D)</span>
                <span class="text-2xl font-black text-emerald-600">{{ $skdn['rasio']['N_D'] }}%</span>
                <span class="text-[10px] text-slate-400 block mt-0.5">Standar Kementerian Kesehatan &ge; 80%</span>
            </div>
        </div>

        <!-- Tabel Aktivitas Penimbangan Terbaru -->
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-extrabold text-slate-800 flex items-center gap-2">
                    <i class="fa-solid fa-clock-rotate-left text-emerald-600"></i> Transaksi Penimbangan Terkini
                </h3>
                <a href="{{ route('pelayanan.index') }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-800">Lihat Semua Balita &rarr;</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="text-xs text-slate-400 uppercase border-b border-slate-200 bg-slate-50/50">
                            <th class="py-2.5 px-3">Nama Balita</th>
                            <th class="py-2.5 px-3">Tgl Timbang</th>
                            <th class="py-2.5 px-3">BB / TB</th>
                            <th class="py-2.5 px-3">KBM</th>
                            <th class="py-2.5 px-3">Status Gizi</th>
                            <th class="py-2.5 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($penimbanganTerbaru as $p)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3 px-3">
                                <span class="font-bold text-slate-800 block">{{ $p->balita->nama_anak }}</span>
                                <span class="text-xs text-slate-400 block">Ibu: {{ $p->balita->nama_ibu }}</span>
                            </td>
                            <td class="py-3 px-3 text-slate-600 text-xs">
                                {{ $p->tanggal_ukur->format('d/m/Y') }}
                            </td>
                            <td class="py-3 px-3 font-semibold text-slate-700 text-xs">
                                {{ $p->berat_badan_kg }} kg / {{ $p->tinggi_badan_cm }} cm
                            </td>
                            <td class="py-3 px-3">
                                @if($p->status_kbm == 'N')
                                    <span class="px-2 py-0.5 rounded text-xs font-bold bg-emerald-100 text-emerald-800">Naik (N)</span>
                                @elseif($p->status_kbm == 'T')
                                    <span class="px-2 py-0.5 rounded text-xs font-bold bg-rose-100 text-rose-800">Tdk Naik (T)</span>
                                @elseif($p->status_kbm == 'B')
                                    <span class="px-2 py-0.5 rounded text-xs font-bold bg-blue-100 text-blue-800">Baru (B)</span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-xs font-bold bg-slate-100 text-slate-800">Absen (O)</span>
                                @endif
                            </td>
                            <td class="py-3 px-3">
                                @if($p->status_stunting == 'Pendek' || $p->status_stunting == 'Sangat Pendek')
                                    <span class="px-2 py-0.5 rounded text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        <i class="fa-solid fa-triangle-exclamation mr-1"></i> {{ $p->status_stunting }}
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-xs font-bold bg-emerald-50 text-emerald-700">Normal</span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-right">
                                <a href="{{ route('pelayanan.timbang', $p->balita_id) }}" class="text-xs bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold px-2.5 py-1 rounded transition">
                                    KMS &rarr;
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-slate-400 text-xs">Belum ada transaksi penimbangan pada periode ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>
@endsection

