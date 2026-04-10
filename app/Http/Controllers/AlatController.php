<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Kategori;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class AlatController extends Controller
{
    public function index(Request $request)
    {
        $query = Alat::with('kategori');
        if ($request->search) {
            $query->where('nama_alat', 'like', '%'.$request->search.'%');
        }
        if ($request->kategori) {
            $query->where('id_kategori', $request->kategori);
        }
        $alats = $query->latest()->paginate(10);
        $kategoris = Kategori::all();
        return view('admin.alats.index', compact('alats', 'kategoris'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('admin.alats.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kategori' => 'required|exists:kategoris,id_kategori',
            'nama_alat'   => 'required|string|max:100',
            'deskripsi'   => 'nullable|string',
            'stok'        => 'required|integer|min:0',
            'lokasi'      => 'nullable|string|max:100',
        ]);

        $alat = Alat::create($request->only('id_kategori', 'nama_alat', 'deskripsi', 'stok', 'lokasi'));
        LogAktivitas::catat('Tambah Alat', 'Alat', 'Menambahkan alat: '.$alat->nama_alat);
        return redirect()->route('admin.alats.index')->with('success', 'Alat berhasil ditambahkan.');
    }

    public function show(Alat $alat)
    {
        $alat->load('kategori', 'detailPeminjamans.peminjaman.user');
        return view('admin.alats.show', compact('alat'));
    }

    public function edit(Alat $alat)
    {
        $kategoris = Kategori::all();
        return view('admin.alats.edit', compact('alat', 'kategoris'));
    }

    public function update(Request $request, Alat $alat)
    {
        $request->validate([
            'id_kategori' => 'required|exists:kategoris,id_kategori',
            'nama_alat'   => 'required|string|max:100',
            'deskripsi'   => 'nullable|string',
            'stok'        => 'required|integer|min:0',
            'lokasi'      => 'nullable|string|max:100',
        ]);

        $alat->update($request->only('id_kategori', 'nama_alat', 'deskripsi', 'stok', 'lokasi'));
        LogAktivitas::catat('Edit Alat', 'Alat', 'Mengedit alat: '.$alat->nama_alat);
        return redirect()->route('admin.alats.index')->with('success', 'Alat berhasil diperbarui.');
    }

    public function destroy(Alat $alat)
    {
        $nama = $alat->nama_alat;
        $alat->delete();
        LogAktivitas::catat('Hapus Alat', 'Alat', 'Menghapus alat: '.$nama);
        return redirect()->route('admin.alats.index')->with('success', 'Alat berhasil dihapus.');
    }

    // For peminjam - view available tools
    public function daftarAlat(Request $request)
    {
        $query = Alat::with('kategori')->where('stok', '>', 0);
        if ($request->search) {
            $query->where('nama_alat', 'like', '%'.$request->search.'%');
        }
        if ($request->kategori) {
            $query->where('id_kategori', $request->kategori);
        }
        $alats = $query->paginate(12);
        $kategoris = Kategori::all();
        return view('peminjam.alat.index', compact('alats', 'kategoris'));
    }
}
