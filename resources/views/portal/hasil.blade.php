<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KMS Digital: {{ $balita->nama_anak }} - SIP-Posyandu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen p-4 sm:p-6 lg:p-8">

    <div class="max-w-4xl mx-auto space-y-6">

        <!-- Header Nav -->
        <div class="flex items-center justify-between">
            <a href="{{ route('portal.index') }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-900 bg-white px-3.5 py-2 rounded-xl shadow-sm border border-slate-200 flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-left"></i> Cek Balita Lain
            </a>
            <span class="text-xs text-slate-400 font-medium">Portal KMS Mandiri Masyarakat</span>
        </div>

        <!-- Kartu Identitas Balita -->
        @php
            $timbangTerakhir = $balita->penimbangan->first();
            $maskedNik = $balita->nik_anak ? (substr($balita->nik_anak, 0, 4) . '********' . substr($balita->nik_anak, -4)) : 'Belum Ada NIK';
        @endphp
        <div class="bg-white p-6 sm:p-8 rounded-3xl shadow-sm border border-slate-200">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <span class="w-16 h-16 rounded-2xl flex items-center justify-center text-2xl font-black {{ $balita->jenis_kelamin == 'L' ? 'bg-blue-100 text-blue-700' : 'bg-pink-100 text-pink-700' }}">
                        {{ $balita->jenis_kelamin }}
                    </span>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-mono font-bold text-slate-600 bg-slate-100 px-2 py-0.5 rounded">Kode: {{ $balita->kode_balita }}</span>
                            <span class="text-xs font-bold text-slate-400 uppercase font-mono">NIK: {{ $maskedNik }}</span>
                        </div>
                        <h1 class="text-2xl font-black text-slate-900 mt-1">{{ $balita->nama_anak }}</h1>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Lahir: <strong>{{ $balita->tanggal_lahir->format('d F Y') }}</strong> &bull; Usia: <strong>{{ $balita->usia_bulan }} Bulan</strong> &bull; Ibu: <strong>{{ $balita->nama_ibu }}</strong>
                        </p>
                    </div>
                </div>

                <!-- Badge Status Terakhir -->
                <div class="text-left sm:text-right">
                    @if($timbangTerakhir)
                        <span class="text-[11px] text-slate-400 block mb-1">Status Penimbangan ({{ $timbangTerakhir->tanggal_ukur->format('d/m/Y') }}):</span>
                        
                        @if($timbangTerakhir->is_2t)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-black bg-rose-600 text-white animate-pulse">
                                <i class="fa-solid fa-triangle-exclamation"></i> Kritis: Perlu Rujukan Puskesmas (2T)
                            </span>
                        @elseif($timbangTerakhir->status_stunting == 'Pendek' || $timbangTerakhir->status_stunting == 'Sangat Pendek')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-amber-100 text-amber-900 border border-amber-300">
                                <i class="fa-solid fa-triangle-exclamation"></i> Terindikasi Risiko Stunting
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                <i class="fa-solid fa-circle-check"></i> Pertumbuhan Terpantau Baik
                            </span>
                        @endif
                    @else
                        <span class="text-xs text-slate-400 italic">Belum ada rekaman penimbangan.</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Grafik KMS Digital -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl shadow-sm border border-slate-200">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
                <div>
                    <h3 class="text-base font-extrabold text-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-chart-line text-emerald-600"></i> Kurva Pertumbuhan Berat Badan (KMS Digital)
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Garis grafik titik berat badan anak dibandingkan kurva standar WHO / Permenkes RI</p>
                </div>
                <span class="text-xs font-bold px-2.5 py-1 rounded-md {{ $balita->jenis_kelamin == 'L' ? 'bg-blue-50 text-blue-800' : 'bg-pink-50 text-pink-800' }}">
                    Balita {{ $balita->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                </span>
            </div>

            <div class="relative h-64 sm:h-80 w-full">
                <canvas id="kmsChartPublic"></canvas>
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-center gap-4 text-xs text-slate-500">
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-emerald-500 inline-block"></span> Normal (Median)</span>
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-amber-400 inline-block"></span> Garis Kuning (-2 SD)</span>
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-rose-500 inline-block"></span> Bawah Garis Merah / BGM (-3 SD)</span>
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-blue-600 inline-block"></span> Titik Anak Anda</span>
            </div>
        </div>

        <!-- 2 Kolom: Riwayat Timbangan & Status Imunisasi -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Riwayat Timbangan & LILA -->
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200">
                <h3 class="text-sm font-extrabold text-slate-800 mb-3 flex items-center gap-2 pb-2 border-b border-slate-100">
                    <i class="fa-solid fa-weight-scale text-emerald-600"></i> Riwayat Timbangan & LILA
                </h3>

                <div class="space-y-2.5">
                    @forelse($balita->penimbangan as $p)
                    <div class="p-3 rounded-xl border border-slate-100 bg-slate-50/70 flex items-center justify-between text-xs">
                        <div>
                            <span class="font-bold text-slate-800 block text-sm">{{ $p->tanggal_ukur->format('d F Y') }}</span>
                            <span class="text-slate-500">
                                Usia: {{ $p->usia_bulan }} Bln &bull; LILA: {{ $p->lila_cm ? $p->lila_cm . ' cm' : '-' }}
                            </span>
                        </div>
                        <div class="text-right">
                            <span class="font-black text-slate-900 text-sm block">{{ $p->berat_badan_kg }} kg / {{ $p->tinggi_badan_cm }} cm</span>
                            @if($p->is_2t)
                                <span class="font-black text-rose-600">2T (Rujuk!)</span>
                            @elseif($p->status_kbm == 'N')
                                <span class="font-bold text-emerald-700">Naik (N)</span>
                            @elseif($p->status_kbm == 'T')
                                <span class="font-bold text-rose-600">Tidak Naik (T)</span>
                            @else
                                <span class="text-slate-500">{{ $p->status_kbm }}</span>
                            @endif
                        </div>
                    </div>
                    @empty
                    <p class="text-xs text-slate-400 py-4 text-center">Belum ada riwayat timbangan tercatat.</p>
                    @endforelse
                </div>
            </div>

            <!-- Riwayat Imunisasi -->
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200">
                <h3 class="text-sm font-extrabold text-slate-800 mb-3 flex items-center gap-2 pb-2 border-b border-slate-100">
                    <i class="fa-solid fa-syringe text-rose-600"></i> Rekam Jejak Imunisasi Dasar
                </h3>

                <div class="space-y-2 max-h-72 overflow-y-auto pr-1">
                    @foreach($masterImunisasi as $m)
                    @php
                        $isDone = in_array($m->id, $riwayatImunisasiIds);
                        $riwayat = $balita->riwayatImunisasi->firstWhere('master_imunisasi_id', $m->id);
                    @endphp
                    <div class="p-2.5 rounded-xl border border-slate-100 flex items-center justify-between text-xs {{ $isDone ? 'bg-emerald-50/50' : 'bg-slate-50/50' }}">
                        <div>
                            <span class="font-bold text-slate-800 block">{{ $m->nama_vaksin }}</span>
                            <span class="text-[11px] text-slate-400">Jadwal: {{ $m->usia_wajib_bulan }} Bulan</span>
                        </div>
                        <div>
                            @if($isDone)
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 flex items-center gap-1">
                                    <i class="fa-solid fa-check"></i> Sudah ({{ $riwayat->tanggal_suntik->format('d/m/y') }})
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-medium bg-slate-200 text-slate-600">
                                    Belum
                                </span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>

    </div>

    @php
        $riwayatData = $balita->penimbangan;
    @endphp
    <script>
        const riwayatData = @json($riwayatData);
        const labels = [0, 2, 4, 6, 8, 10, 12, 14, 16, 18, 20, 22, 24];
        
        const medianKms = [3.3, 5.6, 7.0, 7.9, 8.6, 9.2, 9.6, 10.1, 10.5, 10.9, 11.3, 11.7, 12.2];
        const sdMin2 = [2.5, 4.3, 5.6, 6.4, 7.0, 7.5, 7.8, 8.2, 8.6, 9.0, 9.3, 9.7, 10.0];
        const sdMin3 = [2.1, 3.8, 4.9, 5.7, 6.2, 6.7, 7.0, 7.4, 7.7, 8.0, 8.3, 8.7, 9.0];

        const titikBalita = labels.map(bln => {
            const item = riwayatData.find(r => r.usia_bulan === bln);
            return item ? item.berat_badan_kg : null;
        });

        const ctx = document.getElementById('kmsChartPublic').getContext('2d');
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
                        spanGaps: true,
                        tension: 0.2
                    },
                    {
                        label: 'Garis Median (+0 SD)',
                        data: medianKms,
                        borderColor: '#10b981',
                        borderWidth: 2,
                        borderDash: [4, 4],
                        pointRadius: 0
                    },
                    {
                        label: 'Batas Gizi Kurang (-2 SD)',
                        data: sdMin2,
                        borderColor: '#f59e0b',
                        borderWidth: 2,
                        borderDash: [4, 4],
                        pointRadius: 0
                    },
                    {
                        label: 'Bawah Garis Merah / BGM (-3 SD)',
                        data: sdMin3,
                        borderColor: '#ef4444',
                        borderWidth: 2,
                        pointRadius: 0
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { title: { display: true, text: 'Berat Badan (kg)' }, min: 2, max: 16 },
                    x: { title: { display: true, text: 'Usia (Bulan)' } }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    </script>
</body>
</html>
