@extends('layouts.app')

@section('title', 'Meja 1: Pendaftaran & Kehadiran')

@section('content')
<div class="space-y-6">

    <!-- Header & Step Indicator -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-md">Alur Sistem 5 Meja</span>
                <h1 class="text-2xl font-black text-slate-800 mt-1">Meja 1: Pendaftaran & Presensi Balita</h1>
                <p class="text-slate-500 text-sm mt-0.5">Cek kehadiran balita terdaftar untuk perhitungan cakupan partisipasi masyarakat (D/S).</p>
            </div>
            
            <div class="flex items-center gap-2">
                <button type="button" onclick="document.getElementById('modalTambahBalita').classList.remove('hidden')" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-sm font-bold shadow-sm transition flex items-center gap-2">
                    <i class="fa-solid fa-user-plus"></i> Tambah Balita Baru
                </button>
            </div>
        </div>

        <!-- Filter & Search -->
        <div class="mt-6 pt-4 border-t border-slate-100 flex flex-col sm:flex-row gap-3 items-center justify-between">
            <form method="GET" action="{{ route('pelayanan.index') }}" class="flex-1 w-full flex gap-2">
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </span>
                    <input type="text" name="q" value="{{ $keyword }}" placeholder="Cari nama balita, 16 digit NIK, atau nama ibu..." class="w-full pl-9 pr-4 py-2 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 bg-slate-50">
                </div>
                <input type="month" name="periode" value="{{ $periode }}" class="border border-slate-300 rounded-xl px-3 py-2 text-sm bg-slate-50 text-slate-700 font-medium">
                <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 rounded-xl text-sm font-bold">Cari</button>
            </form>
        </div>
    </div>

    <!-- Tabel Daftar Balita -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="text-xs text-slate-500 uppercase bg-slate-50 border-b border-slate-200">
                        <th class="py-3 px-4">Identitas Balita</th>
                        <th class="py-3 px-4">Tanggal Lahir & Usia</th>
                        <th class="py-3 px-4">Nama Ibu & Kontak WA</th>
                        <th class="py-3 px-4">Alamat RT/RW</th>
                        <th class="py-3 px-4 text-center">Status Hadir (Bulan Ini)</th>
                        <th class="py-3 px-4 text-right">Aksi Meja Pelayanan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($balitas as $b)
                    @php
                        $timbangBulanIni = $b->penimbangan->first();
                    @endphp
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-2.5">
                                <span class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold {{ $b->jenis_kelamin == 'L' ? 'bg-blue-100 text-blue-700' : 'bg-pink-100 text-pink-700' }}">
                                    {{ $b->jenis_kelamin }}
                                </span>
                                <div>
                                    <span class="font-bold text-slate-900 block">{{ $b->nama_anak }}</span>
                                    <span class="text-xs text-slate-400 block font-mono">NIK: {{ $b->nik_anak }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-xs text-slate-600">
                            <span class="font-semibold block text-slate-800">{{ $b->tanggal_lahir->format('d/m/Y') }}</span>
                            <span class="text-emerald-700 font-bold block">{{ $b->usia_bulan }} Bulan</span>
                        </td>
                        <td class="py-3.5 px-4 text-xs">
                            <span class="font-semibold text-slate-800 block">Ibu {{ $b->nama_ibu }}</span>
                            <span class="text-slate-400 block">{{ $b->no_wa_ortu ?? '-' }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-xs text-slate-600">
                            {{ $b->alamat_rt_rw }}
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            @if($timbangBulanIni)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                    <i class="fa-solid fa-circle-check"></i> Sudah Hadir
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                    <i class="fa-solid fa-clock"></i> Belum Timbang
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <div class="flex items-center justify-end gap-1.5">
                                <a href="{{ route('pelayanan.timbang', $b->id) }}" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-emerald-600 hover:bg-emerald-700 text-white transition flex items-center gap-1 shadow-sm">
                                    <i class="fa-solid fa-weight-scale"></i> Meja 2-3
                                </a>
                                <a href="{{ route('pelayanan.meja5', $b->id) }}" class="px-2.5 py-1.5 rounded-lg text-xs font-bold bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 transition">
                                    <i class="fa-solid fa-syringe"></i> Meja 5
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-400 text-sm">
                            Tidak ada data balita yang cocok dengan pencarian.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($balitas->hasPages())
        <div class="p-4 border-t border-slate-200 bg-slate-50">
            {{ $balitas->links() }}
        </div>
        @endif
    </div>

</div>

<!-- Modal Tambah Balita Baru -->
<div id="modalTambahBalita" class="hidden fixed inset-0 z-50 bg-slate-900/60 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl max-w-lg w-full p-6 border border-slate-200 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
            <h3 class="text-lg font-black text-slate-800">Pendaftaran Balita Baru (Meja 1)</h3>
            <button type="button" onclick="document.getElementById('modalTambahBalita').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-lg font-bold">&times;</button>
        </div>

        <form method="POST" action="{{ route('pelayanan.storeBalita') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">16 Digit NIK Anak *</label>
                <input type="text" name="nik_anak" required maxlength="16" minlength="16" placeholder="Contoh: 3201011203260001" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500 font-mono">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Lengkap Anak *</label>
                <input type="text" name="nama_anak" required placeholder="Contoh: Muhammad Rayyan" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Jenis Kelamin *</label>
                    <select name="jenis_kelamin" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500">
                        <option value="L">Laki-laki (L)</option>
                        <option value="P">Perempuan (P)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Tanggal Lahir *</label>
                    <input type="date" name="tanggal_lahir" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Berat Lahir (kg)</label>
                    <input type="number" step="0.01" name="berat_lahir_kg" placeholder="3.2" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Panjang Lahir (cm)</label>
                    <input type="number" step="0.1" name="panjang_lahir_cm" placeholder="49.5" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Ibu Kandung *</label>
                    <input type="text" name="nama_ibu" required placeholder="Ibu Dewi" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">No. WhatsApp Ortu</label>
                    <input type="text" name="no_wa_ortu" placeholder="08123456789" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Alamat Domisili (RT/RW) *</label>
                <input type="text" name="alamat_rt_rw" required placeholder="RT 02 / RW 04 Dusun Melati" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Kepemilikan Buku KIA / KMS *</label>
                <select name="punya_kms" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500">
                    <option value="1">Punya Buku KIA / KMS (K)</option>
                    <option value="0">Tidak Memiliki (Belum Diberikan)</option>
                </select>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" onclick="document.getElementById('modalTambahBalita').classList.add('hidden')" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-100">Batal</button>
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded-xl text-sm font-bold shadow-sm">Simpan Balita</button>
            </div>
        </form>
    </div>
</div>
@endsection

