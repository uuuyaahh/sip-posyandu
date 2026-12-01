@extends('layouts.app')

@section('title', 'Meja 4: Distribusi Logistik Gizi FEFO')

@section('content')
<div class="space-y-6">

    <!-- Header Balita & Step -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-purple-600 bg-purple-50 px-2.5 py-1 rounded-md">Alur Sistem 5 Meja</span>
                <h1 class="text-2xl font-black text-slate-800 mt-1">Meja 4: Konseling & Distribusi Logistik Gizi</h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Balita: <strong>{{ $penimbangan->balita->nama_anak }}</strong> ({{ $penimbangan->usia_bulan }} Bulan) &bull; Kode: <strong>{{ $penimbangan->balita->kode_balita }}</strong> &bull; Ibu: <strong>{{ $penimbangan->balita->nama_ibu }}</strong>
                </p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('pelayanan.meja5', $penimbangan->balita_id) }}" class="px-4 py-2 rounded-xl text-xs font-bold bg-rose-600 hover:bg-rose-700 text-white shadow-sm transition flex items-center gap-1.5">
                    Lanjut ke Meja 5 (Imunisasi) &rarr;
                </a>
            </div>
        </div>
    </div>

    <!-- Peringatan Rujukan 2T atau Edema Bilateral jika terjadi -->
    @if($penimbangan->is_edema)
    <div class="bg-rose-50 border-2 border-rose-600 p-4 rounded-2xl flex items-start gap-3 shadow-sm">
        <i class="fa-solid fa-hospital-user text-rose-600 text-2xl mt-0.5"></i>
        <div>
            <h4 class="text-sm font-black text-rose-900 uppercase">DARURAT MEDIS: TERDETEKSI EDEMA BILATERAL (KWASHIORKOR)</h4>
            <p class="text-xs text-rose-800 mt-0.5">
                Status BB/U di-bypass ke <strong>Gizi Buruk Klinis</strong>. Segera rujuk ke Puskesmas/RS dan berikan PMT Pemulihan hari ini.
            </p>
        </div>
    </div>
    @elseif($penimbangan->is_2t)
    <div class="bg-rose-50 border-2 border-rose-500 p-4 rounded-2xl flex items-start gap-3 shadow-sm animate-pulse">
        <i class="fa-solid fa-triangle-exclamation text-rose-600 text-2xl mt-0.5"></i>
        <div>
            <h4 class="text-sm font-black text-rose-900 uppercase">PERINGATAN RUJUKAN: BALITA 2T (TIDAK NAIK 2 KALI BERTURUT-TURUT)</h4>
            <p class="text-xs text-rose-800 mt-0.5">
                Balita wajib dirujuk ke Puskesmas Pembina untuk investigasi medis kemungkinan penyakit penyerta/infeksi kronis. Berikan paket PMT Pemulihan hari ini sebagai intervensi awal.
            </p>
        </div>
    </div>
    @endif

    <!-- Evaluasi Efektivitas PMT Before-After -->
    @if(!empty($catatanGizi['evaluasi_pmt']))
    <div class="p-4 rounded-2xl border {{ $catatanGizi['evaluasi_pmt']['status'] === 'berhasil' ? 'bg-emerald-50 border-emerald-300 text-emerald-900' : 'bg-amber-50 border-amber-300 text-amber-900' }} flex items-center gap-3 text-xs">
        <i class="fa-solid {{ $catatanGizi['evaluasi_pmt']['status'] === 'berhasil' ? 'fa-circle-check text-emerald-600' : 'fa-clipboard-question text-amber-600' }} text-lg"></i>
        <div>
            <strong class="block uppercase tracking-wide text-[11px]">Evaluasi Efektivitas PMT (Before-After Tracking)</strong>
            <span>{{ $catatanGizi['evaluasi_pmt']['pesan'] }}</span>
        </div>
    </div>
    @endif

    <!-- Hasil Penimbangan & Peringatan Medis -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="p-3 bg-slate-100 rounded-xl">
                <i class="fa-solid fa-stethoscope text-slate-600 text-2xl"></i>
            </div>
            <div>
                <span class="text-xs text-slate-400 font-bold uppercase block">Hasil Analisa Meja 3:</span>
                <div class="flex flex-wrap items-center gap-2 mt-1">
                    <span class="text-sm font-bold text-slate-800">BB: {{ $penimbangan->berat_badan_kg }} kg &bull; TB: {{ $penimbangan->tinggi_badan_cm }} cm</span>
                    
                    @if($penimbangan->lila_cm)
                        <span class="text-xs font-bold px-2.5 py-0.5 rounded-full {{ $penimbangan->lila_cm < 11.5 ? 'bg-rose-100 text-rose-800 border border-rose-300' : ($penimbangan->lila_cm < 12.5 ? 'bg-amber-100 text-amber-900 border border-amber-300' : 'bg-emerald-100 text-emerald-800') }}">
                            LILA: {{ $penimbangan->lila_cm }} cm ({{ $penimbangan->status_lila }})
                        </span>
                    @endif

                    @if($penimbangan->is_2t)
                        <span class="text-xs font-black px-2.5 py-0.5 rounded-full bg-rose-600 text-white">
                            KASUS 2T (RUJUK!)
                        </span>
                    @elseif($penimbangan->status_kbm == 'T')
                        <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-800">
                            BB Tidak Naik (T)
                        </span>
                    @elseif($penimbangan->status_kbm == 'N')
                        <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800">
                            BB Naik Sesuai KBM (N)
                        </span>
                    @endif

                    @if($penimbangan->status_stunting == 'Pendek' || $penimbangan->status_stunting == 'Sangat Pendek')
                        <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-rose-50 text-rose-700 border border-rose-300">
                            Stunting ({{ $penimbangan->status_stunting }})
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div>
            <span class="text-xs text-slate-500 font-medium">Status Gizi (BB/U):</span>
            <span class="font-bold text-slate-800 block text-sm">{{ $penimbangan->status_gizi }}</span>
        </div>
    </div>

    <!-- Rekomendasi Distribusi Logistik Gizi -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Kartu Rekomendasi Sistem -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <h3 class="text-base font-extrabold text-slate-800 mb-4 flex items-center gap-2 pb-2 border-b border-slate-100">
                <i class="fa-solid fa-wand-magic-sparkles text-purple-600"></i> Rekomendasi Intervensi Gizi Otomatis
            </h3>

            @if(count($rekomendasi) > 0)
                <div class="space-y-4">
                    @foreach($rekomendasi as $r)
                    <div class="p-4 rounded-xl border {{ $r['kategori'] == 'PMT' ? 'border-amber-200 bg-amber-50/50' : 'border-blue-200 bg-blue-50/50' }}">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <span class="text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded {{ $r['kategori'] == 'PMT' ? 'bg-amber-200 text-amber-900' : 'bg-blue-200 text-blue-900' }}">
                                    {{ $r['kategori'] }}
                                </span>
                                <h4 class="font-extrabold text-slate-800 text-sm mt-1">{{ $r['nama'] }}</h4>
                                <p class="text-xs text-slate-600 mt-1 leading-relaxed">{!! $r['alasan'] !!}</p>
                            </div>
                        </div>

                        <!-- Info Batch FEFO dengan Concurrency Lock Guard -->
                        <div class="mt-3 pt-3 border-t border-slate-200/60 text-xs">
                            @if($r['batch'])
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-slate-400 block text-[10px] uppercase font-bold">Batch Terpilih (Metode FEFO):</span>
                                        <span class="font-bold text-slate-800">{{ $r['batch']->nomor_batch }}</span>
                                        <span class="text-slate-500 block text-[11px]">Kedaluwarsa: {{ $r['batch']->tanggal_kedaluwarsa->format('d/m/Y') }} (Stok sisa: {{ $r['batch']->stok_sisa }})</span>
                                    </div>
                                    <form method="POST" action="{{ route('pelayanan.storeMeja4') }}" class="flex items-center gap-1.5">
                                        @csrf
                                        <input type="hidden" name="penimbangan_id" value="{{ $penimbangan->id }}">
                                        <input type="hidden" name="balita_id" value="{{ $penimbangan->balita_id }}">
                                        <input type="hidden" name="kategori" value="{{ $r['kategori'] }}">
                                        <input type="hidden" name="alasan" value="{{ strip_tags($r['alasan']) }}">
                                        <input type="number" name="jumlah_diberikan" value="1" min="1" max="10" title="Jumlah item (mendukung Partial Batch FEFO)" class="w-12 px-2 py-1.5 border border-slate-300 rounded-lg text-xs font-bold text-center">
                                        <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-bold px-3 py-1.5 rounded-lg text-xs shadow-sm transition flex items-center gap-1.5">
                                            <i class="fa-solid fa-hand-holding-heart"></i> Salurkan (FEFO)
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span class="text-rose-600 font-semibold block">
                                    <i class="fa-solid fa-circle-exclamation mr-1"></i> Stok barang kategori ini sedang habis di gudang!
                                </span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="py-8 text-center text-slate-400 text-xs">
                    <i class="fa-solid fa-shield-heart text-3xl text-emerald-400 mb-2 block"></i>
                    Pertumbuhan balita terpantau normal dan naik sesuai KBM. Tidak ada indikasi khusus untuk pemberian PMT pemulihan saat ini.
                </div>
            @endif

            @if(!empty($catatanGizi['vit_a_skip']))
                <div class="mt-4 p-3 rounded-xl bg-blue-50 border border-blue-200 text-blue-800 text-xs flex items-start gap-2">
                    <i class="fa-solid fa-circle-info mt-0.5 text-blue-600"></i>
                    <span>{{ $catatanGizi['vit_a_skip'] }}</span>
                </div>
            @endif
        </div>

        <!-- Kartu Logistik yang Sudah Disalurkan Hari Ini -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <h3 class="text-base font-extrabold text-slate-800 mb-4 flex items-center gap-2 pb-2 border-b border-slate-100">
                <i class="fa-solid fa-clipboard-check text-emerald-600"></i> Riwayat Logistik Disalurkan Hari Ini
            </h3>

            <div class="space-y-3">
                @forelse($penimbangan->distribusiGizi as $dg)
                <div class="p-3 rounded-xl border border-slate-200 bg-slate-50 flex items-center justify-between text-xs">
                    <div>
                        <span class="font-bold text-slate-800 block text-sm">{{ $dg->logistik->nama_item }}</span>
                        <span class="text-slate-500 block">Batch: {{ $dg->logistik->nomor_batch }} &bull; ED: {{ $dg->logistik->tanggal_kedaluwarsa->format('d/m/Y') }}</span>
                        <span class="text-purple-700 font-semibold block mt-0.5">Alasan: {{ $dg->alasan_pemberian }}</span>
                    </div>
                    <div class="text-right">
                        <span class="font-black text-slate-800 text-sm block">1 {{ $dg->logistik->satuan }}</span>
                        <span class="text-emerald-600 font-bold flex items-center gap-1 text-[11px]">
                            <i class="fa-solid fa-check"></i> Tersalurkan
                        </span>
                    </div>
                </div>
                @empty
                <div class="py-8 text-center text-slate-400 text-xs">
                    Belum ada logistik gizi yang disalurkan untuk balita ini pada penimbangan hari ini.
                </div>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection
