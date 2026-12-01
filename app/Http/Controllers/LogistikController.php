<?php

namespace App\Http\Controllers;

use App\Models\LogistikGizi;
use Illuminate\Http\Request;

class LogistikController extends Controller
{
    public function index()
    {
        $logistik = LogistikGizi::orderBy('tanggal_kedaluwarsa', 'asc')->get();

        // Statistik
        $totalPmt = LogistikGizi::where('kategori', 'PMT')->sum('stok_sisa');
        $totalVitABiru = LogistikGizi::where('kategori', 'VIT_A_BIRU')->sum('stok_sisa');
        $totalVitAMerah = LogistikGizi::where('kategori', 'VIT_A_MERAH')->sum('stok_sisa');

        return view('logistik.index', compact('logistik', 'totalPmt', 'totalVitABiru', 'totalVitAMerah'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_item' => 'required|string|max:255',
            'kategori' => 'required|in:PMT,VIT_A_BIRU,VIT_A_MERAH',
            'nomor_batch' => 'required|string|max:50',
            'stok_awal' => 'required|integer|min:1',
            'satuan' => 'required|string|max:50',
            'tanggal_masuk' => 'required|date',
            'tanggal_kedaluwarsa' => 'required|date|after:today',
        ]);

        $validated['stok_sisa'] = $validated['stok_awal'];
        LogistikGizi::create($validated);

        return redirect()->back()->with('success', 'Batch logistik baru berhasil dicatat dalam sistem!');
    }
}

