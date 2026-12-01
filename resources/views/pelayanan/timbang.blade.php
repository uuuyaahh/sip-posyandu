@extends('layouts.app')

@section('title', 'Meja 2 & 3: Timbang & KMS Digital')

@section('content')
<div class="space-y-6">

    <!-- Header Balita & Step -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="flex items-center gap-4">
                <span class="w-14 h-14 rounded-2xl flex items-center justify-center text-xl font-black {{ $balita->jenis_kelamin == 'L' ? 'bg-blue-100 text-blue-700' : 'bg-pink-100 text-pink-700' }}">
                    {{ $balita->jenis_kelamin }}
                </span>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded">Meja 2 & 3</span>
                        <span class="text-xs text-slate-500 font-mono font-bold bg-slate-100 px-2 py-0.5 rounded">Kode: {{ $balita->kode_balita }}</span>
                        <span class="text-xs text-slate-400 font-mono">NIK: {{ $balita->nik_anak ?? '(Belum Terbit)' }}</span>
                    </div>
                    <h1 class="text-2xl font-black text-slate-800 mt-0.5">{{ $balita->nama_anak }}</h1>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Lahir: {{ $balita->tanggal_lahir->format('d M Y') }} &bull; Usia: <strong>{{ $usiaBulan }} Bulan</strong> &bull; Ibu: <strong>{{ $balita->nama_ibu }}</strong>
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('pelayanan.meja5', $balita->id) }}" class="px-3.5 py-2 rounded-xl text-xs font-bold bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 transition flex items-center gap-1.5">
                    <i class="fa-solid fa-syringe"></i> Ke Meja 5 (Imunisasi)
                </a>
                <a href="{{ route('pelayanan.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">
                    &larr; Kembali
                </a>
            </div>
        </div>
    </div>

    <!-- Peringatan Kritis Medis 2T jika terdeteksi -->
    @php
        $latestRecord = $riwayatPenimbangan->last();
    @endphp
    @if($latestRecord && $latestRecord->is_2t)
    <div class="bg-rose-50 border-2 border-rose-500 p-4 rounded-2xl flex items-start gap-3 shadow-sm animate-pulse">
        <i class="fa-solid fa-triangle-exclamation text-rose-600 text-2xl mt-0.5"></i>
        <div>
            <h4 class="text-sm font-black text-rose-900 uppercase tracking-wide">PERINGATAN KRITIS MEDIS: KASUS 2T (TIDAK NAIK 2 KALI BERTURUT-TURUT)</h4>
            <p class="text-xs text-rose-800 mt-0.5">
                Berdasarkan Pedoman Tata Laksana Gagal Tumbuh IDAI & Kemenkes RI, balita ananda <strong>{{ $balita->nama_anak }}</strong> mengalami berat badan tidak naik selama 2 bulan berturut-turut. Segera lakukan rujukan ke Dokter/Puskesmas Pembina dan berikan intervensi PMT Pemulihan di Meja 4!
            </p>
        </div>
    </div>
    @endif

    <!-- Grid Form Input & Grafik KMS -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Form Input Pengukuran Meja 2 -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <h3 class="text-base font-extrabold text-slate-800 mb-4 flex items-center gap-2 pb-3 border-b border-slate-100">
                <i class="fa-solid fa-weight-scale text-emerald-600"></i> Input Pengukuran Antropometri
            </h3>

            <form method="POST" action="{{ route('pelayanan.storeTimbang') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="balita_id" value="{{ $balita->id }}">
                <input type="hidden" name="usia_bulan" value="{{ $usiaBulan }}">

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Tanggal Pengukuran *</label>
                    <input type="date" name="tanggal_ukur" value="{{ date('Y-m-d') }}" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">
                        Berat Badan (kg) *
                        <span class="text-slate-400 font-normal lowercase">(rentang 1.5 - 35 kg)</span>
                    </label>
                    <input type="number" step="0.01" min="1.5" max="35" name="berat_badan_kg" value="{{ old('berat_badan_kg') }}" required placeholder="Contoh: 8.5" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm font-bold text-slate-800 focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">
                        Panjang / Tinggi Badan (cm) *
                        <span class="text-slate-400 font-normal lowercase">(rentang 40 - 130 cm)</span>
                    </label>
                    <input type="number" step="0.1" min="40" max="130" name="tinggi_badan_cm" value="{{ old('tinggi_badan_cm') }}" required placeholder="Contoh: 70.5" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm font-bold text-slate-800 focus:ring-2 focus:ring-emerald-500">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Lingkar Kepala (cm)</label>
                        <input type="number" step="0.1" name="lingkar_kepala_cm" value="{{ old('lingkar_kepala_cm') }}" placeholder="44.0" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">
                            LILA (cm)
                            <span class="text-emerald-700 lowercase font-bold">(&ge;6 bln)</span>
                        </label>
                        <input type="number" step="0.1" min="7" max="25" name="lila_cm" value="{{ old('lila_cm') }}" placeholder="13.0" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-sm font-bold text-slate-800 focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Posisi Ukur *</label>
                        <select name="cara_ukur" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-xs font-medium focus:ring-2 focus:ring-emerald-500">
                            <option value="telentang" {{ old('cara_ukur', $usiaBulan < 24 ? 'telentang' : 'berdiri') === 'telentang' ? 'selected' : '' }}>Telentang (&lt; 2 th)</option>
                            <option value="berdiri" {{ old('cara_ukur', $usiaBulan < 24 ? 'telentang' : 'berdiri') === 'berdiri' ? 'selected' : '' }}>Berdiri (&ge; 2 th)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Kunjungan *</label>
                        <select name="jenis_kunjungan" required class="w-full px-3 py-2 border border-slate-300 rounded-xl text-xs font-medium focus:ring-2 focus:ring-emerald-500">
                            <option value="posyandu" {{ old('jenis_kunjungan') === 'posyandu' ? 'selected' : '' }}>Posyandu</option>
                            <option value="sweeping" {{ old('jenis_kunjungan') === 'sweeping' ? 'selected' : '' }}>Sweeping</option>
                        </select>
                    </div>
                </div>

                @if($usiaBulan <= 6)
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Status ASI Eksklusif (0–6 Bulan)</label>
                    <select name="status_asi_eksklusif" class="w-full px-3 py-2 border border-slate-300 rounded-xl text-xs font-medium focus:ring-2 focus:ring-emerald-500">
                        <option value="">-- Pilih Status ASI --</option>
                        <option value="1" {{ old('status_asi_eksklusif') === '1' ? 'selected' : '' }}>Ya (ASI Eksklusif Penuh)</option>
                        <option value="0" {{ old('status_asi_eksklusif') === '0' ? 'selected' : '' }}>Tidak (Sudah Susu Formula / MP-ASI)</option>
                    </select>
                </div>
                @endif

                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 space-y-2 text-xs">
                    <label class="flex items-start gap-2 cursor-pointer">
                        <input type="checkbox" name="is_edema" value="1" {{ old('is_edema') ? 'checked' : '' }} class="mt-0.5 rounded text-rose-600 focus:ring-rose-500">
                        <span>
                            <strong class="text-rose-700 block">Terdapat Edema Bilateral (Bengkak Punggung Kaki)</strong>
                            <span class="text-slate-500 text-[11px]">Jika dicentang, sistem otomatis menetapkan Gizi Buruk Klinis (Kwashiorkor).</span>
                        </span>
                    </label>
                    <label class="flex items-start gap-2 cursor-pointer">
                        <input type="checkbox" name="konfirmasi_tb_valid" value="1" {{ old('konfirmasi_tb_valid') ? 'checked' : '' }} class="mt-0.5 rounded text-emerald-600 focus:ring-emerald-500">
                        <span class="text-slate-600 text-[11px]">Konfirmasi ulang bila tinggi badan lebih pendek dari bulan lalu.</span>
                    </label>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-4 rounded-xl text-sm shadow-sm transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-calculator"></i> Simpan, Cek 2T & Z-Score (Meja 3)
                    </button>
                </div>
            </form>
        </div>

        <!-- Visualisasi Grafik KMS Digital & Riwayat Pertumbuhan -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Card Grafik KMS -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-100">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-800 flex items-center gap-2">
                            <i class="fa-solid fa-chart-line text-emerald-600"></i> Kurva Pertumbuhan Berat Badan (KMS Digital)
                        </h3>
                        <p class="text-xs text-slate-400 mt-0.5">Standar Rujukan Asimetris Permenkes RI No. 2 Tahun 2020</p>
                    </div>
                    <span class="text-xs font-bold px-2.5 py-1 rounded-md {{ $balita->jenis_kelamin == 'L' ? 'bg-blue-100 text-blue-800' : 'bg-pink-100 text-pink-800' }}">
                        KMS Balita {{ $balita->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                    </span>
                </div>

                <div class="relative h-64 w-full">
                    <canvas id="kmsChart"></canvas>
                </div>

                <div class="mt-4 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-center gap-4 text-[11px] text-slate-500">
                    <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-emerald-500 inline-block"></span> Normal (Median s.d +1 SD)</span>
                    <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-amber-400 inline-block"></span> Garis Kuning (-2 SD)</span>
                    <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-rose-500 inline-block"></span> Bawah Garis Merah / BGM (-3 SD)</span>
                    <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-blue-600 inline-block"></span> Titik Timbangan Balita</span>
                </div>
            </div>

            <!-- Tabel Riwayat Penimbangan Balita Ini -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                <h3 class="text-base font-extrabold text-slate-800 mb-3 flex items-center gap-2">
                    <i class="fa-solid fa-list-check text-emerald-600"></i> Rekam Jejak Penimbangan (KBM, LILA, & Deteksi 2T)
                </h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="text-slate-400 uppercase bg-slate-50 border-b border-slate-200">
                                <th class="py-2.5 px-3">Periode</th>
                                <th class="py-2.5 px-3">Usia</th>
                                <th class="py-2.5 px-3">BB / TB</th>
                                <th class="py-2.5 px-3">LILA</th>
                                <th class="py-2.5 px-3">KBM & 2T</th>
                                <th class="py-2.5 px-3">Status Gizi</th>
                                <th class="py-2.5 px-3 text-right">Aksi Meja 4</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($riwayatPenimbangan as $r)
                            <tr class="hover:bg-slate-50">
                                <td class="py-2.5 px-3 font-semibold text-slate-800">{{ $r->periode_bulan }}</td>
                                <td class="py-2.5 px-3">{{ $r->usia_bulan }} bln</td>
                                <td class="py-2.5 px-3 font-bold text-slate-700">{{ $r->berat_badan_kg }} kg / {{ $r->tinggi_badan_cm }} cm</td>
                                <td class="py-2.5 px-3">
                                    @if($r->lila_cm)
                                        <span class="font-bold {{ $r->lila_cm < 11.5 ? 'text-rose-600' : ($r->lila_cm < 12.5 ? 'text-amber-600' : 'text-emerald-700') }}">
                                            {{ $r->lila_cm }} cm
                                        </span>
                                        <span class="block text-[10px] text-slate-400">{{ $r->status_lila }}</span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="py-2.5 px-3">
                                    @if($r->is_2t)
                                        <span class="px-2 py-0.5 rounded font-black bg-rose-600 text-white animate-pulse">
                                            2T (Rujuk!)
                                        </span>
                                    @elseif($r->status_kbm == 'N')
                                        <span class="px-2 py-0.5 rounded font-bold bg-emerald-100 text-emerald-800">Naik (N)</span>
                                    @elseif($r->status_kbm == 'T')
                                        <span class="px-2 py-0.5 rounded font-bold bg-rose-100 text-rose-800">Tdk Naik (T)</span>
                                    @elseif($r->status_kbm == 'B')
                                        <span class="px-2 py-0.5 rounded font-bold bg-blue-100 text-blue-800">Baru (B)</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded font-bold bg-slate-100 text-slate-700">Absen (O)</span>
                                    @endif
                                </td>
                                <td class="py-2.5 px-3 font-medium text-slate-700">
                                    {{ $r->status_gizi }}
                                    @if($r->status_stunting == 'Pendek' || $r->status_stunting == 'Sangat Pendek')
                                        <span class="block text-[10px] text-rose-600 font-bold">&bull; {{ $r->status_stunting }}</span>
                                    @endif
                                </td>
                                <td class="py-2.5 px-3 text-right">
                                    <a href="{{ route('pelayanan.meja4', $r->id) }}" class="text-xs font-bold text-purple-700 bg-purple-50 hover:bg-purple-100 px-2.5 py-1 rounded transition border border-purple-200">
                                        Logistik &rarr;
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="py-4 text-center text-slate-400">Belum ada riwayat penimbangan sebelumnya.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>

</div>

@push('scripts')
<script>
    const riwayatData = @json($riwayatPenimbangan);
    const labels = [0, 2, 4, 6, 8, 10, 12, 14, 16, 18, 20, 22, 24];
    
    const medianKms = [3.3, 5.6, 7.0, 7.9, 8.6, 9.2, 9.6, 10.1, 10.5, 10.9, 11.3, 11.7, 12.2];
    const sdMin2 = [2.5, 4.3, 5.6, 6.4, 7.0, 7.5, 7.8, 8.2, 8.6, 9.0, 9.3, 9.7, 10.0];
    const sdMin3 = [2.1, 3.8, 4.9, 5.7, 6.2, 6.7, 7.0, 7.4, 7.7, 8.0, 8.3, 8.7, 9.0];

    const titikBalita = labels.map(bln => {
        const item = riwayatData.find(r => r.usia_bulan === bln);
        return item ? item.berat_badan_kg : null;
    });

    const ctx = document.getElementById('kmsChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels.map(l => l + ' Bln'),
            datasets: [
                {
                    label: 'Berat Badan Anak (kg)',
                    data: titikBalita,
                    borderColor: '#2563eb',
                    backgroundColor: '#2563eb',
                    borderWidth: 3,
                    pointRadius: 6,
                    pointHoverRadius: 8,
                    spanGaps: true,
                    tension: 0.2
                },
                {
                    label: 'Garis Median (+0 SD)',
                    data: medianKms,
                    borderColor: '#10b981',
                    borderWidth: 2,
                    borderDash: [4, 4],
                    pointRadius: 0,
                    fill: false
                },
                {
                    label: 'Batas Gizi Kurang (-2 SD)',
                    data: sdMin2,
                    borderColor: '#f59e0b',
                    borderWidth: 2,
                    borderDash: [4, 4],
                    pointRadius: 0,
                    fill: false
                },
                {
                    label: 'Bawah Garis Merah / BGM (-3 SD)',
                    data: sdMin3,
                    borderColor: '#ef4444',
                    borderWidth: 2,
                    pointRadius: 0,
                    fill: false
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    title: { display: true, text: 'Berat Badan (kg)', font: { size: 11, weight: 'bold' } },
                    min: 2,
                    max: 16
                },
                x: {
                    title: { display: true, text: 'Usia (Bulan)', font: { size: 11, weight: 'bold' } }
                }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });
</script>
@endpush
@endsection
