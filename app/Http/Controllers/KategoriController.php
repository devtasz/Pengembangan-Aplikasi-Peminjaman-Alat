<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $query = Kategori::withCount('alats');
        if ($request->search) {
            $query->where('nama_kategori', 'like', '%'.$request->search.'%');
        }
        $kategoris = $query->latest()->paginate(10);
        return view('admin.kategoris.index', compact('kategoris'));
    }

    public function create()
    {
        return view('admin.kategoris.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategoris,nama_kategori',
            'deskripsi'     => 'nullable|string',
        ]);

        $kategori = Kategori::create($request->only('nama_kategori', 'deskripsi'));
        LogAktivitas::catat('Tambah Kategori', 'Kategori', 'Menambahkan kategori: '.$kategori->nama_kategori);
        return redirect()->route('admin.kategoris.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Kategori $kategori)
    {
        return view('admin.kategoris.edit', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategoris,nama_kategori,'.$kategori->id_kategori.',id_kategori',
            'deskripsi'     => 'nullable|string',
        ]);

        $kategori->update($request->only('nama_kategori', 'deskripsi'));
        LogAktivitas::catat('Edit Kategori', 'Kategori', 'Mengedit kategori: '.$kategori->nama_kategori);
        return redirect()->route('admin.kategoris.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        if ($kategori->alats()->count() > 0) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih memiliki alat.');
        }
        $nama = $kategori->nama_kategori;
        $kategori->delete();
        LogAktivitas::catat('Hapus Kategori', 'Kategori', 'Menghapus kategori: '.$nama);
        return redirect()->route('admin.kategoris.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
