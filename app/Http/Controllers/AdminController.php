<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Catatan;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
class AdminController extends Controller
{
    public function dashboard()
{
    // Di sini nanti kamu tambahkan kode untuk menghitung statistik
    // Misalnya:
    $totalCatatan = Catatan::count();
    $totalUser = User::count();
    $catatanTerbaru = Catatan::latest()->first();

    return view('admin.dashboard', compact('totalCatatan', 'totalUser', 'catatanTerbaru'));
}
    /**
     * Menampilkan dashboard admin dengan semua catatan.
     */
    public function catatanIndex()
    {
        $catatan = Catatan::with('user')->get();
        return view('admin.catatan.index', compact('catatan'));
    }

    /**
     * Menampilkan daftar semua user.
     */
    public function users()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    /**
     * Menghapus akun user.
     */
    public function destroyUser(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Akun user berhasil dihapus!');
    }
    public function downloadPdf()
{
    $catatan = Catatan::all();
    $pdf = Pdf::loadView('pdf.catatan_admin', compact('catatan'));
    return $pdf->download('semua-catatan-perjalanan.pdf');
}

public function approve(Catatan $catatan, $status)
{
    if (!in_array($status, ['diterima', 'ditolak'])) {
        return redirect()->back()->with('error', 'Status tidak valid.');
    }

    $catatan->update(['status' => $status]);
    return redirect()->back()->with('success', 'Status catatan diperbarui menjadi ' . $status);
}
}
