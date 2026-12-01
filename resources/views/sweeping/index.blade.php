@extends('layouts.app')

@section('title', 'Target Sweeping Balita Absen')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-amber-600 bg-amber-50 px-2.5 py-1 rounded-md">Kunjungan Rumah Kader</span>
                <h1 class="text-2xl font-black text-slate-800 mt-1">Daftar Sasaran Sweeping (Balita Absen)</h1>
                <p class="text-slate-500 text-sm mt-0.5">
                    Otomatisasi selisih himpunan (S &setminus; D): Balita aktif terdaftar yang belum melakukan penimbangan pada periode <strong>{{ $periode }}</strong>.
                </p>
            </div>
            
            <form method="GET" action="{{ route('sweeping.index') }}" class="flex items-center gap-2">
                <input type="month" name="periode" value="{{ $periode }}" onchange="this.form.submit()" class="border border-slate-300 rounded-xl px-3 py-2 text-sm bg-slate-50 text-slate-700 font-medium">
            </form>
        </div>
    </div>

    <!-- Alert Edukasi Sweeping -->
    <div class="bg-amber-50 border border-amber-200 p-4 rounded-2xl flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-lg font-bold">
                <i class="fa-solid fa-person-walking"></i>
            </div>
            <div>
                <h4 class="text-sm font-bold text-amber-900">Total Sasaran Sweeping: {{ $targetSweeping->count() }} Balita</h4>
                <p class="text-xs text-amber-800 mt-0.5">
                    Lakukan kunjungan rumah bersama kader dan bidan desa. Hasil penimbangan sweeping tetap dapat diinput dan akan otomatis dihitung dalam capaian D/S bulan berjalan!
                </p>
            </div>
        </div>
    </div>

    <!-- Tabel Sasaran Sweeping -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="text-xs text-slate-500 uppercase bg-slate-50 border-b border-slate-200">
                        <th class="py-3 px-4">Nama Balita</th>
                        <th class="py-3 px-4">Usia</th>
                        <th class="py-3 px-4">Nama Ibu & Kontak</th>
                        <th class="py-3 px-4">Alamat Rumah (RT/RW)</th>
                        <th class="py-3 px-4">Status Timbangan Terakhir</th>
                        <th class="py-3 px-4 text-right">Aksi Sweeping</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($targetSweeping as $balita)
                    @php
                        $penimbanganTerakhir = $balita->penimbangan->first();
                    @endphp
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3.5 px-4">
                            <span class="font-bold text-slate-900 block">{{ $balita->nama_anak }}</span>
                            <span class="text-xs text-slate-400 font-mono">NIK: {{ $balita->nik_anak }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-xs font-semibold text-slate-700">
                            {{ $balita->usia_bulan }} Bulan
                        </td>
                        <td class="py-3.5 px-4 text-xs">
                            <span class="font-bold text-slate-800 block">Ibu {{ $balita->nama_ibu }}</span>
                            <span class="text-slate-500 font-mono">{{ $balita->no_wa_ortu ?? 'Tanpa No. HP' }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-xs text-slate-600 font-medium">
                            <i class="fa-solid fa-location-dot text-slate-400 mr-1"></i> {{ $balita->alamat_rt_rw }}
                        </td>
                        <td class="py-3.5 px-4 text-xs">
                            @if($penimbanganTerakhir)
                                <span class="text-slate-800 font-semibold block">{{ $penimbanganTerakhir->berat_badan_kg }} kg ({{ $penimbanganTerakhir->tanggal_ukur->format('d/m/Y') }})</span>
                                <span class="text-[11px] text-slate-500">KBM: {{ $penimbanganTerakhir->status_kbm }} &bull; {{ $penimbanganTerakhir->status_stunting }}</span>
                            @else
                                <span class="text-slate-400 italic">Belum pernah ditimbang</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                @if($balita->wa_link)
                                    <a href="{{ $balita->wa_link }}" target="_blank" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 transition flex items-center gap-1">
                                        <i class="fa-brands fa-whatsapp text-sm"></i> {{ $balita->is_sibling_merged ? 'WA (Gabung Saudara)' : 'WhatsApp' }}
                                    </a>
                                @endif
                                <a href="{{ route('pelayanan.timbang', $balita->id) }}" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-amber-500 hover:bg-amber-600 text-white shadow-sm transition flex items-center gap-1">
                                    <i class="fa-solid fa-house-chimney-medical"></i> Input Sweeping
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-slate-400">
                            <i class="fa-solid fa-circle-check text-4xl text-emerald-500 mb-2 block"></i>
                            <h4 class="font-bold text-slate-800 text-base">Cakupan Penimbangan 100%!</h4>
                            <p class="text-xs text-slate-500 mt-1">Seluruh balita terdaftar telah hadir dan ditimbang pada periode {{ $periode }}.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

