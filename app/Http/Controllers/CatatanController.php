<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Catatan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // Impor DB facade untuk query raw
use Carbon\Carbon; // Impor Carbon untuk tanggal

class CatatanController extends Controller
{
    /**
     * Menampilkan dashboard statistik user.
     */
    public function dashboard()
    {
        // Mengambil total catatan untuk user yang sedang login
        $totalCatatan = Auth::user()->catatan()->count();

        // MENGAMBIL JUMLAH CATATAN UNTUK BULAN INI SECARA OTOMATIS
        $catatanBulanIni = Auth::user()->catatan()
                                      ->whereMonth('tanggal', Carbon::now()->month) // Asumsi kolom tanggal adalah 'tanggal'
                                      ->whereYear('tanggal', Carbon::now()->year)
                                      ->count();

        // MENGAMBIL TUJUAN PALING POPULER SECARA OTOMATIS
        // Kita menggunakan query builder untuk GROUP BY dan COUNT
        $tujuanPopuler = Auth::user()->catatan()
                                     ->select('tujuan', DB::raw('count(*) as total'))
                                     ->groupBy('tujuan')
                                     ->orderByDesc('total')
                                     ->first(); // Ambil hanya satu tujuan teratas

        return view('dashboard', compact('totalCatatan', 'catatanBulanIni', 'tujuanPopuler'));
    }

    /**
     * Menampilkan semua catatan.
     */
    public function index()
{
    if (Auth::user()->role === 'admin') {
        // Admin lihat semua catatan
        $catatan = \App\Models\Catatan::with('user')->get();
    } else {
        // User lihat catatan miliknya sendiri
        $catatan = Auth::user()->catatan()->get();
    }

    return view('catatan.index', compact('catatan'));
}


    /**
     * Menampilkan form untuk membuat catatan baru.
     */
    public function create()
    {
        return view('catatan.create');
    }

    /**
     * Menyimpan catatan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'asal' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'tujuan' => 'required|string|max:255',
            'catatan' => 'required|string',
        ]);

        $validated['status'] = 'pending';
        Auth::user()->catatan()->create($validated);

        return redirect()->route('catatan.index')->with('success', 'Catatan berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail catatan.
     */
    public function show(Catatan $catatan)
{
    if (auth()->user()->role !== 'admin' && $catatan->user_id !== auth()->id()) {
        abort(403, 'Anda tidak punya akses ke catatan ini.');
    }

    return view('catatan.show', compact('catatan'));
}


    /**
     * Menampilkan form untuk mengedit catatan.
     */
    public function edit(Catatan $catatan)
    {
        return view('catatan.edit', compact('catatan'));
    }

    /**
     * Memperbarui catatan.
     */
    public function update(Request $request, Catatan $catatan)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'asal' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'tujuan' => 'required|string|max:255',
            'catatan' => 'required|string',
        ]);

        $catatan->update($validated);

        return redirect()->route('catatan.index')->with('success', 'Catatan berhasil diperbarui!');
    }

    /**
     * Menghapus catatan.
     */
    public function destroy(Catatan $catatan)
    {
        $catatan->delete();
        return redirect()->route('catatan.index')->with('success', 'Catatan berhasil dihapus!');
    }

    public function downloadPdf()
    {
        $catatan = Auth::user()->catatan;
        $pdf = Pdf::loadView('pdf.catatan_user', compact('catatan'));
        return $pdf->download('catatan-perjalanan-'.Auth::user()->name.'.pdf');
    }
}