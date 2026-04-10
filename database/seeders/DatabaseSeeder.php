<?php

namespace Database\Seeders;

use App\Models\Alat;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        User::create([
            'nama'     => 'Administrator',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
            'no_hp'    => '081234567890',
            'alamat'   => 'Jl. Sekolah No. 1',
        ]);

        User::create([
            'nama'     => 'Petugas Gudang',
            'username' => 'petugas',
            'password' => Hash::make('petugas123'),
            'role'     => 'petugas',
            'no_hp'    => '081234567891',
            'alamat'   => 'Jl. Sekolah No. 2',
        ]);

        User::create([
            'nama'     => 'Budi Santoso',
            'username' => 'peminjam',
            'password' => Hash::make('peminjam123'),
            'role'     => 'peminjam',
            'no_hp'    => '081234567892',
            'alamat'   => 'Jl. Merdeka No. 10',
        ]);

        User::create([
            'nama'     => 'Siti Rahayu',
            'username' => 'siti',
            'password' => Hash::make('siti123'),
            'role'     => 'peminjam',
            'no_hp'    => '081234567893',
            'alamat'   => 'Jl. Pahlawan No. 5',
        ]);

        // Kategori
        $elektronik = Kategori::create(['nama_kategori' => 'Elektronik', 'deskripsi' => 'Peralatan elektronik dan kelistrikan']);
        $mekanik    = Kategori::create(['nama_kategori' => 'Mekanik', 'deskripsi' => 'Peralatan mekanik dan permesinan']);
        $ukur       = Kategori::create(['nama_kategori' => 'Alat Ukur', 'deskripsi' => 'Peralatan pengukuran presisi']);
        $tangan     = Kategori::create(['nama_kategori' => 'Alat Tangan', 'deskripsi' => 'Peralatan tangan umum']);

        // Alat
        Alat::create(['id_kategori' => $elektronik->id_kategori, 'nama_alat' => 'Multimeter Digital', 'deskripsi' => 'Alat ukur tegangan, arus, dan resistansi', 'stok' => 10, 'lokasi' => 'Gudang A, Rak 1']);
        Alat::create(['id_kategori' => $elektronik->id_kategori, 'nama_alat' => 'Solder Listrik', 'deskripsi' => 'Solder untuk komponen elektronik', 'stok' => 15, 'lokasi' => 'Gudang A, Rak 2']);
        Alat::create(['id_kategori' => $elektronik->id_kategori, 'nama_alat' => 'Osiloskop', 'deskripsi' => 'Alat ukur sinyal elektronik', 'stok' => 5, 'lokasi' => 'Gudang A, Rak 3']);
        Alat::create(['id_kategori' => $mekanik->id_kategori, 'nama_alat' => 'Bor Listrik', 'deskripsi' => 'Bor untuk kayu dan besi', 'stok' => 8, 'lokasi' => 'Gudang B, Rak 1']);
        Alat::create(['id_kategori' => $mekanik->id_kategori, 'nama_alat' => 'Gerinda Tangan', 'deskripsi' => 'Gerinda untuk memotong dan menghaluskan', 'stok' => 6, 'lokasi' => 'Gudang B, Rak 2']);
        Alat::create(['id_kategori' => $ukur->id_kategori, 'nama_alat' => 'Jangka Sorong', 'deskripsi' => 'Alat ukur dimensi presisi', 'stok' => 12, 'lokasi' => 'Gudang C, Rak 1']);
        Alat::create(['id_kategori' => $ukur->id_kategori, 'nama_alat' => 'Micrometer', 'deskripsi' => 'Alat ukur ketebalan presisi tinggi', 'stok' => 8, 'lokasi' => 'Gudang C, Rak 2']);
        Alat::create(['id_kategori' => $tangan->id_kategori, 'nama_alat' => 'Obeng Set', 'deskripsi' => 'Set obeng plus dan minus berbagai ukuran', 'stok' => 20, 'lokasi' => 'Gudang D, Rak 1']);
        Alat::create(['id_kategori' => $tangan->id_kategori, 'nama_alat' => 'Kunci Pas Set', 'deskripsi' => 'Set kunci pas berbagai ukuran', 'stok' => 10, 'lokasi' => 'Gudang D, Rak 2']);
        Alat::create(['id_kategori' => $tangan->id_kategori, 'nama_alat' => 'Tang Kombinasi', 'deskripsi' => 'Tang serbaguna untuk berbagai keperluan', 'stok' => 15, 'lokasi' => 'Gudang D, Rak 3']);
    }
}
