@extends('layouts.app')

@section('title', 'Manajemen Logistik Gizi FEFO')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-purple-600 bg-purple-50 px-2.5 py-1 rounded-md">Manajemen Rantai Pasok Gizi</span>
                <h1 class="text-2xl font-black text-slate-800 mt-1">Gudang Logistik Gizi & Peringatan FEFO</h1>
                <p class="text-slate-500 text-sm mt-0.5">Sistem memprioritaskan penyaluran stok berdasarkan tanggal kedaluwarsa terdekat (First Expired, First Out).</p>
            </div>
            
            <button type="button" onclick="document.getElementById('modalTambahStok').classList.remove('hidden')" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-xl text-sm font-bold shadow-sm transition flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> Input Batch Logistik Baru
            </button>
        </div>
    </div>

    <!-- 3 Kartu Saldo Stok -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase">Stok PMT Pemulihan</span>
                <span class="text-3xl font-black text-amber-600 mt-1 block">{{ $totalPmt }}</span>
                <span class="text-xs text-slate-500 mt-0.5 block">Kotak biskuit tersedia</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-cookie-bite"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase">Vit A Biru (100.000 IU)</span>
                <span class="text-3xl font-black text-blue-600 mt-1 block">{{ $totalVitABiru }}</span>
                <span class="text-xs text-slate-500 mt-0.5 block">Kapsul (Bayi 6-11 Bulan)</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-capsules"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase">Vit A Merah (200.000 IU)</span>
                <span class="text-3xl font-black text-rose-600 mt-1 block">{{ $totalVitAMerah }}</span>
                <span class="text-xs text-slate-500 mt-0.5 block">Kapsul (Balita 12-59 Bulan)</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-pills"></i>
            </div>
        </div>
    </div>

    <!-- Tabel Batch Logistik & Status FEFO -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-base font-extrabold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-boxes-stacked text-purple-600"></i> Daftar Batch Barang (Urutan Prioritas Distribusi FEFO)
            </h3>
            <span class="text-xs text-slate-400">Diurutkan berdasarkan tanggal kedaluwarsa terdekat</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="text-xs text-slate-500 uppercase bg-slate-50 border-b border-slate-200">
                        <th class="py-3 px-4">Nama Komoditas</th>
                        <th class="py-3 px-4">Nomor Batch</th>
                        <th class="py-3 px-4">Sisa Stok / Awal</th>
                        <th class="py-3 px-4">Tgl Masuk</th>
                        <th class="py-3 px-4">Tgl Kedaluwarsa</th>
                        <th class="py-3 px-4 text-center">Status FEFO</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($logistik as $item)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3.5 px-4 font-bold text-slate-800">
                            {{ $item->nama_item }}
                            <span class="block text-xs font-normal text-slate-400">Kategori: {{ $item->kategori }}</span>
                        </td>
                        <td class="py-3.5 px-4 font-mono font-semibold text-xs text-slate-700">
                            {{ $item->nomor_batch }}
                        </td>
                        <td class="py-3.5 px-4 font-semibold text-slate-800 text-xs">
                            <span class="text-purple-700 font-bold text-sm">{{ $item->stok_sisa }}</span> / {{ $item->stok_awal }} {{ $item->satuan }}
                        </td>
                        <td class="py-3.5 px-4 text-xs text-slate-600">
                            {{ $item->tanggal_masuk->format('d/m/Y') }}
                        </td>
                        <td class="py-3.5 px-4 text-xs font-semibold text-slate-800">
                            {{ $item->tanggal_kedaluwarsa->format('d/m/Y') }}
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            @if($item->status_expired == 'expired')
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-slate-200 text-slate-700">
                                    <i class="fa-solid fa-lock"></i> Kedaluwarsa (Terkunci)
                                </span>
                            @elseif($item->status_expired == 'merah')
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 animate-pulse">
                                    <i class="fa-solid fa-triangle-exclamation"></i> Kritis (&le; 7 Hari)
                                </span>
                            @elseif($item->status_expired == 'kuning')
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-900 border border-amber-300">
                                    <i class="fa-solid fa-circle-exclamation"></i> Perhatian (&le; 30 Hari)
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                    <i class="fa-solid fa-circle-check"></i> Aman (&gt; 30 Hari)
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-400">Belum ada stok barang yang tercatat.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Modal Tambah Batch Logistik -->
<div id="modalTambahStok" class="hidden fixed inset-0 z-50 bg-slate-900/60 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6 border border-slate-200">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
            <h3 class="text-lg font-black text-slate-800">Pencatatan Batch Logistik Baru</h3>
            <button type="button" onclick="document.getElementById('modalTambahStok').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-lg font-bold">&times;</button>
        </div>

        <form method="POST" action="{{ route('logistik.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Item Logistik *</label>
                <input type="text" name="nama_item" required placeholder="Biskuit PMT Pemulihan Kemenkes" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Kategori *</label>
                    <select name="kategori" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500">
                        <option value="PMT">PMT Pemulihan</option>
                        <option value="VIT_A_BIRU">Vitamin A Biru (100k IU)</option>
                        <option value="VIT_A_MERAH">Vitamin A Merah (200k IU)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nomor Batch *</label>
                    <input type="text" name="nomor_batch" required placeholder="BATCH-2026-X" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500 font-mono">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Jumlah Stok Awal *</label>
                    <input type="number" name="stok_awal" required min="1" placeholder="100" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Satuan *</label>
                    <input type="text" name="satuan" required placeholder="kotak / kapsul" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Tanggal Masuk *</label>
                    <input type="date" name="tanggal_masuk" value="{{ date('Y-m-d') }}" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Tanggal Kedaluwarsa *</label>
                    <input type="date" name="tanggal_kedaluwarsa" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-purple-500">
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" onclick="document.getElementById('modalTambahStok').classList.add('hidden')" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-100">Batal</button>
                <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-5 py-2 rounded-xl text-sm font-bold shadow-sm">Simpan Batch</button>
            </div>
        </form>
    </div>
</div>
@endsection

