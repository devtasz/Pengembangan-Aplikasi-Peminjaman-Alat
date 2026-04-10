<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\DetailPeminjaman;
use App\Models\LogAktivitas;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    // Admin: semua peminjaman
    public function index(Request $request)
    {
        $query = Peminjaman::with(['user', 'detailPeminjamans.alat']);
        if ($request->status) $query->where('status', $request->status);
        if ($request->search) {
            $query->whereHas('user', fn($q) => $q->where('nama', 'like', '%'.$request->search.'%'));
        }
        $peminjamans = $query->latest()->paginate(10);
        return view('admin.peminjamans.index', compact('peminjamans'));
    }

    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load(['user', 'detailPeminjamans.alat', 'pengembalian']);
        return view('admin.peminjamans.show', compact('peminjaman'));
    }

    public function destroy(Peminjaman $peminjaman)
    {
        if (!in_array($peminjaman->status, ['menunggu', 'ditolak'])) {
            return back()->with('error', 'Peminjaman yang sudah diproses tidak dapat dihapus.');
        }
        $peminjaman->delete();
        LogAktivitas::catat('Hapus Peminjaman', 'Peminjaman', 'Menghapus peminjaman #'.$peminjaman->id_peminjaman);
        return redirect()->route('admin.peminjamans.index')->with('success', 'Peminjaman berhasil dihapus.');
    }

    // Peminjam: ajukan peminjaman
    public function create()
    {
        $alats = Alat::with('kategori')->where('stok', '>', 0)->get();
        return view('peminjam.peminjaman.create', compact('alats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_pinjam'      => 'required|date|after_or_equal:today',
            'tanggal_jatuh_tempo' => 'required|date|after:tanggal_pinjam',
            'alat'                => 'required|array|min:1',
            'alat.*.id_alat'      => 'required|exists:alats,id_alat',
            'alat.*.jumlah'       => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            // Cek stok semua alat
            foreach ($request->alat as $item) {
                $alat = Alat::find($item['id_alat']);
                if (!$alat || $alat->stok < $item['jumlah']) {
                    DB::rollBack();
                    return back()->with('error', 'Stok alat "'.$alat->nama_alat.'" tidak mencukupi. Stok tersedia: '.$alat->stok);
                }
            }

            $peminjaman = Peminjaman::create([
                'id_user'             => auth()->id(),
                'tanggal_pinjam'      => $request->tanggal_pinjam,
                'tanggal_jatuh_tempo' => $request->tanggal_jatuh_tempo,
                'status'              => 'menunggu',
            ]);

            foreach ($request->alat as $item) {
                DetailPeminjaman::create([
                    'id_peminjaman' => $peminjaman->id_peminjaman,
                    'id_alat'       => $item['id_alat'],
                    'jumlah'        => $item['jumlah'],
                ]);
            }

            DB::commit();
            LogAktivitas::catat('Ajukan Peminjaman', 'Peminjaman', 'Mengajukan peminjaman #'.$peminjaman->id_peminjaman);
            return redirect()->route('peminjam.peminjaman.index')->with('success', 'Peminjaman berhasil diajukan. Menunggu persetujuan petugas.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: '.$e->getMessage());
        }
    }

    // Peminjam: riwayat peminjaman
    public function riwayat(Request $request)
    {
        $query = Peminjaman::with(['detailPeminjamans.alat', 'pengembalian'])
                    ->where('id_user', auth()->id());
        if ($request->status) $query->where('status', $request->status);
        $peminjamans = $query->latest()->paginate(10);
        return view('peminjam.peminjaman.index', compact('peminjamans'));
    }

    public function showPeminjam(Peminjaman $peminjaman)
    {
        if ($peminjaman->id_user !== auth()->id()) abort(403);
        $peminjaman->load(['detailPeminjamans.alat', 'pengembalian']);
        return view('peminjam.peminjaman.show', compact('peminjaman'));
    }

    // Petugas: setujui/tolak peminjaman
    public function listPetugas(Request $request)
    {
        $query = Peminjaman::with(['user', 'detailPeminjamans.alat']);
        if ($request->status) $query->where('status', $request->status);
        $peminjamans = $query->latest()->paginate(10);
        return view('petugas.peminjamans.index', compact('peminjamans'));
    }

    public function showPetugas(Peminjaman $peminjaman)
    {
        $peminjaman->load(['user', 'detailPeminjamans.alat', 'pengembalian']);
        return view('petugas.peminjamans.show', compact('peminjaman'));
    }

    public function setujui(Request $request, Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'menunggu') {
            return back()->with('error', 'Peminjaman ini sudah diproses.');
        }

        DB::beginTransaction();
        try {
            // Kurangi stok alat
            foreach ($peminjaman->detailPeminjamans as $detail) {
                $alat = $detail->alat;
                if ($alat->stok < $detail->jumlah) {
                    DB::rollBack();
                    return back()->with('error', 'Stok alat "'.$alat->nama_alat.'" tidak mencukupi.');
                }
                $alat->decrement('stok', $detail->jumlah);
            }

            $peminjaman->update(['status' => 'dipinjam']);
            DB::commit();
            LogAktivitas::catat('Setujui Peminjaman', 'Peminjaman', 'Menyetujui peminjaman #'.$peminjaman->id_peminjaman);
            return back()->with('success', 'Peminjaman berhasil disetujui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: '.$e->getMessage());
        }
    }

    public function tolak(Request $request, Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'menunggu') {
            return back()->with('error', 'Peminjaman ini sudah diproses.');
        }
        $peminjaman->update(['status' => 'ditolak', 'keterangan' => $request->keterangan]);
        LogAktivitas::catat('Tolak Peminjaman', 'Peminjaman', 'Menolak peminjaman #'.$peminjaman->id_peminjaman);
        return back()->with('success', 'Peminjaman berhasil ditolak.');
    }
}
