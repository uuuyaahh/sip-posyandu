@extends('layouts.app')

@section('title', 'Meja 5: Pelayanan Imunisasi')

@section('content')
<div class="space-y-6">

    <!-- Header Balita & Step -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-rose-600 bg-rose-50 px-2.5 py-1 rounded-md">Alur Sistem 5 Meja</span>
                <h1 class="text-2xl font-black text-slate-800 mt-1">Meja 5: Pelayanan Kesehatan & Imunisasi Rutin</h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Balita: <strong>{{ $balita->nama_anak }}</strong> &bull; Usia Saat Ini: <strong>{{ $balita->usia_bulan }} Bulan</strong> &bull; Ibu: <strong>{{ $balita->nama_ibu }}</strong>
                </p>
            </div>

            <div class="flex items-center gap-2">
                @php
                    $noWa = preg_replace('/[^0-9]/', '', $balita->no_wa_ortu ?? '');
                    if (str_starts_with($noWa, '0')) $noWa = '62' . substr($noWa, 1);
                    $pesanWa = "Halo Bunda {$balita->nama_ibu}, kami menginformasikan jadwal imunisasi ananda {$balita->nama_anak} di Posyandu. Jangan lupa membawa buku KIA ya!";
                    $waLink = $noWa ? "https://wa.me/{$noWa}?text=" . rawurlencode($pesanWa) : null;
                @endphp

                @if($waLink)
                <a href="{{ $waLink }}" target="_blank" class="px-3.5 py-2 rounded-xl text-xs font-bold bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm transition flex items-center gap-1.5">
                    <i class="fa-brands fa-whatsapp text-sm"></i> Kirim Pengingat WA
                </a>
                @endif

                <a href="{{ route('pelayanan.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">
                    Selesai Layanan &rarr;
                </a>
            </div>
        </div>
    </div>

    <!-- Matriks Jadwal Imunisasi Dasar Lengkap -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-extrabold text-slate-800 flex items-center gap-2">
                    <i class="fa-solid fa-calendar-check text-rose-600"></i> Matriks Imunisasi Rutin Lengkap (Permenkes No. 12/2017)
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Pantau kelengkapan imunisasi wajib balita berdasarkan kelompok usia.</p>
            </div>

            <div class="flex items-center gap-3 text-xs">
                <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Lengkap/Sudah</span>
                <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> Jadwal Bulan Ini</span>
                <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span> Terlewat/Drop-Out</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="text-xs text-slate-500 uppercase bg-slate-50 border-b border-slate-200">
                        <th class="py-3 px-4">Usia Wajib</th>
                        <th class="py-3 px-4">Nama Vaksin</th>
                        <th class="py-3 px-4">Keterangan Penyakit yang Dicegah</th>
                        <th class="py-3 px-4">Status Imunisasi</th>
                        <th class="py-3 px-4 text-right">Aksi Tindakan Nakes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($masterImunisasi as $m)
                    @php
                        $sudahSuntik = in_array($m->id, $riwayatIds);
                        $riwayatItem = $balita->riwayatImunisasi->firstWhere('master_imunisasi_id', $m->id);
                        $usiaSekarang = $balita->usia_bulan;
                    @endphp
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3 px-4 font-bold text-slate-700 text-xs">
                            {{ $m->usia_wajib_bulan }} Bulan
                        </td>
                        <td class="py-3 px-4">
                            <span class="font-bold text-slate-800 text-sm block">{{ $m->nama_vaksin }}</span>
                            <span class="text-xs text-slate-400 font-mono">Kode: {{ $m->kode_vaksin }}</span>
                            @if($m->peringatan_medis && $usiaSekarang > ($m->usia_batas_maks_bulan ?? 99))
                                <span class="block mt-1 text-[10px] font-bold text-rose-700 bg-rose-50 border border-rose-200 px-1.5 py-0.5 rounded">
                                    <i class="fa-solid fa-triangle-exclamation"></i> {{ $m->peringatan_medis }}
                                </span>
                            @elseif($m->peringatan_medis)
                                <span class="block mt-1 text-[10px] text-amber-700 font-semibold">
                                    Info: {{ $m->peringatan_medis }}
                                </span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-xs text-slate-600 max-w-xs">
                            {{ $m->keterangan }}
                        </td>
                        <td class="py-3 px-4">
                            @if($sudahSuntik)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                    <i class="fa-solid fa-check"></i> Sudah ({{ $riwayatItem->tanggal_suntik->format('d/m/y') }})
                                </span>
                                <span class="block text-[10px] text-slate-400 mt-0.5">{{ str_replace('_', ' ', $riwayatItem->lokasi_suntik ?? 'Posyandu Ini') }}</span>
                            @elseif($riwayatItem && $riwayatItem->status_tindakan === 'Ditunda_Sakit')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-900">
                                    <i class="fa-solid fa-pause"></i> Ditunda (Sakit)
                                </span>
                            @elseif($usiaSekarang == $m->usia_wajib_bulan)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 animate-pulse">
                                    <i class="fa-solid fa-bullhorn"></i> Jadwal Bulan Ini
                                </span>
                            @elseif($usiaSekarang > $m->usia_wajib_bulan)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800">
                                    <i class="fa-solid fa-exclamation"></i> Belum (Terlewat)
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600">
                                    Akan Datang
                                </span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-right">
                            @if(!$sudahSuntik)
                            <form method="POST" action="{{ route('pelayanan.storeImunisasi') }}" class="inline-flex flex-wrap items-center gap-1.5 justify-end">
                                @csrf
                                <input type="hidden" name="balita_id" value="{{ $balita->id }}">
                                <input type="hidden" name="master_imunisasi_id" value="{{ $m->id }}">
                                <input type="hidden" name="tanggal_suntik" value="{{ date('Y-m-d') }}">
                                <select name="lokasi_suntik" class="px-2 py-1 text-[11px] border border-slate-300 rounded-lg bg-slate-50">
                                    <option value="Posyandu_Ini">Posyandu Ini</option>
                                    <option value="Puskesmas">Puskesmas</option>
                                    <option value="RS_Klinik_Luar">RS / Klinik Luar</option>
                                </select>
                                <select name="status_tindakan" class="px-2 py-1 text-[11px] border border-slate-300 rounded-lg bg-slate-50">
                                    <option value="Selesai">Suntik</option>
                                    <option value="Ditunda_Sakit">Tunda Sakit</option>
                                </select>
                                <input type="text" name="nomor_batch_vaksin" placeholder="Batch (Opsional)" class="px-2 py-1 text-xs border border-slate-300 rounded-lg w-24">
                                <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-bold px-3 py-1 rounded-lg text-xs shadow-sm transition">
                                    Simpan
                                </button>
                            </form>
                            @else
                            <span class="text-xs text-slate-400 font-semibold">Tercatat di Sistem</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

