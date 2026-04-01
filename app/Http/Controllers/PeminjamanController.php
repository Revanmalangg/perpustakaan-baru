<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
// Request dan Buku dihapus karena tidak dipanggil di dalam logic di bawah
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function index()
{
    $peminjaman = Peminjaman::with(['user', 'buku'])->latest()->get();
    return view('peminjaman.index', compact('peminjaman'));
}
    public function pinjam($id)
    {
        Peminjaman::create([
            'UserID' => Auth::user()->UserID,
            'BukuID' => $id,
            'TanggalPeminjaman' => now(),
            'TanggalPengembalian' => now()->addDays(7),
            'StatusPeminjaman' => 'Dipinjam',
        ]);

        return redirect()->route('peminjaman.koleksi')->with('success', 'Buku berhasil dipinjam!');
    }

    public function koleksi()
    {
        // Kita pakai Eager Loading 'buku' agar tidak berat
        $koleksi = Peminjaman::with('buku')
            ->where('UserID', Auth::user()->UserID)
            ->get();

        return view('peminjaman.koleksi', compact('koleksi'));
    }
    public function konfirmasi($id)
{
    $pinjam = Peminjaman::findOrFail($id);
    $pinjam->update([
        'StatusPeminjaman' => 'Dikembalikan',
        'TanggalPengembalian' => now(), // Tanggal asli dikembalikan
    ]);

    return redirect()->back()->with('success', 'Pengembalian buku berhasil dikonfirmasi.');
}
}