<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    // Admin: semua pengembalian
    public function index(Request $request)
    {
        $query = Pengembalian::with(['peminjaman.user', 'peminjaman.detailPeminjamans.alat']);
        if ($request->search) {
            $query->whereHas('peminjaman.user', fn($q) => $q->where('nama', 'like', '%'.$request->search.'%'));
        }
        $pengembalians = $query->latest()->paginate(10);
        return view('admin.pengembalians.index', compact('pengembalians'));
    }

    public function show(Pengembalian $pengembalian)
    {
        $pengembalian->load(['peminjaman.user', 'peminjaman.detailPeminjamans.alat']);
        return view('admin.pengembalians.show', compact('pengembalian'));
    }

    // Petugas: pantau pengembalian
    public function listPetugas(Request $request)
    {
        // Peminjaman yang sudah dipinjam (belum dikembalikan)
        $query = Peminjaman::with(['user', 'detailPeminjamans.alat', 'pengembalian'])
                    ->where('status', 'dipinjam');
        if ($request->search) {
            $query->whereHas('user', fn($q) => $q->where('nama', 'like', '%'.$request->search.'%'));
        }
        $peminjamans = $query->latest()->paginate(10);
        return view('petugas.pengembalians.index', compact('peminjamans'));
    }

    public function create(Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'dipinjam') {
            return back()->with('error', 'Peminjaman ini tidak dalam status dipinjam.');
        }
        $peminjaman->load(['user', 'detailPeminjamans.alat']);
        $today = Carbon::today()->format('Y-m-d');
        $jatuhTempo = $peminjaman->tanggal_jatuh_tempo->format('Y-m-d');
        $hitungDenda = Pengembalian::hitungDenda(
            $peminjaman->tanggal_jatuh_tempo,
            Carbon::today()
        );
        return view('petugas.pengembalians.create', compact('peminjaman', 'today', 'jatuhTempo', 'hitungDenda'));
    }

    public function store(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'tanggal_kembali' => 'required|date|after_or_equal:'.$peminjaman->tanggal_pinjam->format('Y-m-d'),
            'catatan'         => 'nullable|string',
        ]);

        if ($peminjaman->status !== 'dipinjam') {
            return back()->with('error', 'Peminjaman ini tidak dalam status dipinjam.');
        }

        DB::beginTransaction();
        try {
            $tanggalKembali = Carbon::parse($request->tanggal_kembali);
            $hitungDenda = Pengembalian::hitungDenda($peminjaman->tanggal_jatuh_tempo, $tanggalKembali);

            $pengembalian = Pengembalian::create([
                'id_peminjaman'  => $peminjaman->id_peminjaman,
                'tanggal_kembali'=> $request->tanggal_kembali,
                'denda'          => $hitungDenda['denda'],
                'hari_terlambat' => $hitungDenda['hari_terlambat'],
                'catatan'        => $request->catatan,
            ]);

            // Kembalikan stok alat
            foreach ($peminjaman->detailPeminjamans as $detail) {
                $detail->alat->increment('stok', $detail->jumlah);
            }

            $peminjaman->update(['status' => 'dikembalikan']);
            DB::commit();
            LogAktivitas::catat('Proses Pengembalian', 'Pengembalian', 'Memproses pengembalian peminjaman #'.$peminjaman->id_peminjaman);
            return redirect()->route('petugas.pengembalians.index')->with('success', 'Pengembalian berhasil diproses. Denda: Rp '.number_format($hitungDenda['denda'], 0, ',', '.'));
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: '.$e->getMessage());
        }
    }

    // Peminjam: kembalikan alat
    public function createPeminjam(Peminjaman $peminjaman)
    {
        if ($peminjaman->id_user !== auth()->id()) abort(403);
        if ($peminjaman->status !== 'dipinjam') {
            return back()->with('error', 'Peminjaman ini tidak dalam status dipinjam.');
        }
        $peminjaman->load(['detailPeminjamans.alat']);
        return view('peminjam.pengembalian.create', compact('peminjaman'));
    }

    public function storePeminjam(Request $request, Peminjaman $peminjaman)
    {
        if ($peminjaman->id_user !== auth()->id()) abort(403);
        // Peminjam hanya mengajukan, petugas yang memproses
        // Redirect ke petugas untuk konfirmasi
        return redirect()->route('peminjam.peminjaman.show', $peminjaman->id_peminjaman)
            ->with('info', 'Silakan hubungi petugas untuk memproses pengembalian alat Anda.');
    }

    // Hitung denda via AJAX
    public function hitungDendaAjax(Request $request)
    {
        $peminjaman = Peminjaman::findOrFail($request->id_peminjaman);
        $tanggalKembali = Carbon::parse($request->tanggal_kembali);
        $result = Pengembalian::hitungDenda($peminjaman->tanggal_jatuh_tempo, $tanggalKembali);
        return response()->json($result);
    }
}
