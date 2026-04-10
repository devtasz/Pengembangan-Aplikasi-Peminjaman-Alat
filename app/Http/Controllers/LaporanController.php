<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['user', 'detailPeminjamans.alat', 'pengembalian']);

        if ($request->status) $query->where('status', $request->status);
        if ($request->dari) $query->whereDate('tanggal_pinjam', '>=', $request->dari);
        if ($request->sampai) $query->whereDate('tanggal_pinjam', '<=', $request->sampai);

        $peminjamans = $query->latest()->paginate(15);

        $totalDenda = Pengembalian::sum('denda');
        $totalPeminjaman = Peminjaman::count();
        $totalDikembalikan = Peminjaman::where('status', 'dikembalikan')->count();

        LogAktivitas::catat('Lihat Laporan', 'Laporan', 'Melihat laporan peminjaman');

        return view('petugas.laporan.index', compact('peminjamans', 'totalDenda', 'totalPeminjaman', 'totalDikembalikan'));
    }

    public function cetak(Request $request)
    {
        $query = Peminjaman::with(['user', 'detailPeminjamans.alat', 'pengembalian']);
        if ($request->status) $query->where('status', $request->status);
        if ($request->dari) $query->whereDate('tanggal_pinjam', '>=', $request->dari);
        if ($request->sampai) $query->whereDate('tanggal_pinjam', '<=', $request->sampai);
        $peminjamans = $query->latest()->get();

        $totalDenda = $peminjamans->sum(fn($p) => $p->pengembalian?->denda ?? 0);
        LogAktivitas::catat('Cetak Laporan', 'Laporan', 'Mencetak laporan peminjaman');

        return view('petugas.laporan.cetak', compact('peminjamans', 'totalDenda'));
    }
}
