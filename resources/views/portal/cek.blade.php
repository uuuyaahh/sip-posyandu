<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Cek KMS Mandiri - Posyandu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-emerald-50 via-teal-50 to-cyan-50 min-h-screen flex items-center justify-center p-4">

    <div class="max-w-md w-full">
        <!-- Logo & Title -->
        <div class="text-center mb-6">
            <div class="w-16 h-16 bg-emerald-600 text-white rounded-2xl mx-auto flex items-center justify-center text-3xl shadow-lg shadow-emerald-600/20 mb-3">
                <i class="fa-solid fa-baby"></i>
            </div>
            <h1 class="text-2xl font-black text-slate-800">Portal Cek KMS Mandiri</h1>
            <p class="text-slate-500 text-xs mt-1">Pemantauan Tumbuh Kembang & Imunisasi Balita Tanpa Perlu Mendaftar Akun</p>
        </div>

        <!-- Card Form -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl shadow-xl border border-emerald-100 relative overflow-hidden">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-emerald-50 rounded-full pointer-events-none"></div>

            @if(session('error'))
                <div class="mb-5 bg-rose-50 border border-rose-200 text-rose-700 text-xs p-3.5 rounded-xl flex items-start gap-2">
                    <i class="fa-solid fa-circle-exclamation mt-0.5 text-rose-500"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('portal.cari') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5 flex items-center gap-1.5">
                        <i class="fa-solid fa-id-card text-emerald-600"></i> 16 Digit NIK / Kode Balita
                    </label>
                    <input type="text" name="identitas_anak" value="{{ old('identitas_anak') }}" required placeholder="Contoh: 3201011203260001 atau BLT-2026-0001" class="w-full px-4 py-3 border border-slate-300 rounded-xl text-sm font-mono text-slate-800 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 bg-slate-50">
                    <span class="text-[10px] text-slate-400 mt-1 block">Bayi baru lahir yang belum ada NIK dapat menggunakan Kode Balita dari kader.</span>
                    @error('identitas_anak')
                        <span class="text-[11px] text-rose-600 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5 flex items-center gap-1.5">
                        <i class="fa-solid fa-calendar-day text-emerald-600"></i> Tanggal Lahir Anak
                    </label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required class="w-full px-4 py-3 border border-slate-300 rounded-xl text-sm text-slate-800 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 bg-slate-50">
                    @error('tanggal_lahir')
                        <span class="text-[11px] text-rose-600 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold py-3.5 px-4 rounded-xl text-sm shadow-lg shadow-emerald-600/30 transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-magnifying-glass"></i> Cek KMS & Tumbuh Kembang
                    </button>
                </div>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-100 text-center">
                <span class="text-[11px] text-slate-400 block">
                    <i class="fa-solid fa-lock text-emerald-600 mr-1"></i> Data terlindungi sesuai UU Perlindungan Data Pribadi (UU PDP).
                </span>
                <a href="{{ route('dashboard') }}" class="text-xs text-emerald-700 font-bold hover:underline mt-2 inline-block">
                    &larr; Masuk ke Halaman Operasional Kader
                </a>
            </div>
        </div>

        <p class="text-center text-xs text-slate-400 mt-6">
            SIP-Posyandu Terpadu &bull; Pos Pelayanan Terpadu Dusun Melati
        </p>
    </div>

</body>
</html>
