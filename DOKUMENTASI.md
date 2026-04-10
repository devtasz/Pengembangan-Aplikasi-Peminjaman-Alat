# Dokumentasi Aplikasi Peminjaman Alat
## Uji Kompetensi Keahlian 2025/2026 - Rekayasa Perangkat Lunak

---

## A. Cara Menjalankan Aplikasi

1. Pastikan XAMPP berjalan (Apache + MySQL)
2. Database `peminjaman_alat` sudah dibuat otomatis
3. Jalankan: `php artisan serve`
4. Buka: `http://localhost:8000`

---

## B. Akun Demo

| Role     | Username  | Password     |
|----------|-----------|--------------|
| Admin    | admin     | admin123     |
| Petugas  | petugas   | petugas123   |
| Peminjam | peminjam  | peminjam123  |
| Peminjam | siti      | siti123      |

---

## C. Fitur Per Role

### Admin
- Login / Logout
- CRUD User (tambah, edit, hapus)
- CRUD Kategori
- CRUD Alat (dengan cek stok)
- CRUD Peminjaman (lihat & hapus)
- CRUD Pengembalian (lihat)
- Log Aktivitas (semua aktivitas sistem)

### Petugas
- Login / Logout
- Menyetujui / Menolak Peminjaman
- Memantau Pengembalian (alat yang sedang dipinjam)
- Proses Pengembalian + Hitung Denda otomatis
- Cetak Laporan (print/PDF)

### Peminjam
- Login / Logout
- Melihat Daftar Alat tersedia
- Mengajukan Peminjaman (multi-alat)
- Melihat Riwayat Peminjaman
- Mengembalikan Alat (via petugas)

---

## D. Perhitungan Denda

- Denda: **Rp 5.000 per hari keterlambatan**
- Dihitung otomatis saat petugas memproses pengembalian
- Kalkulasi real-time via AJAX saat input tanggal kembali

---

## E. Struktur Database

| Tabel               | Keterangan                        |
|---------------------|-----------------------------------|
| users               | Data pengguna (3 role)            |
| kategoris           | Kategori alat                     |
| alats               | Data alat + stok                  |
| peminjamans         | Header peminjaman                 |
| detail_peminjamans  | Detail alat per peminjaman        |
| pengembalians       | Data pengembalian + denda         |
| log_aktivitas       | Log semua aktivitas sistem        |

---

## F. Skenario Uji Coba

| No | Kasus                                    | Hasil yang Diharapkan                          |
|----|------------------------------------------|------------------------------------------------|
| 1  | Login dengan username/password salah     | Gagal, muncul pesan error                      |
| 2  | Login dengan username/password benar     | Berhasil, masuk dashboard sesuai role          |
| 3  | Admin tambah alat baru                   | Alat tersimpan, muncul di daftar               |
| 4  | Peminjam ajukan peminjaman               | Status "Menunggu", notifikasi sukses            |
| 5  | Petugas setujui peminjaman               | Status "Dipinjam", stok alat berkurang          |
| 6  | Petugas tolak peminjaman                 | Status "Ditolak", stok tidak berubah            |
| 7  | Petugas proses pengembalian tepat waktu  | Denda = Rp 0, stok alat bertambah kembali      |
| 8  | Petugas proses pengembalian terlambat    | Denda = hari terlambat × Rp 5.000              |
| 9  | Peminjam akses halaman admin             | Error 403 - Akses Ditolak                      |
| 10 | Cek privilege user (role)                | Setiap role hanya bisa akses menu miliknya     |

---

## G. Laporan Evaluasi Singkat

### Fitur yang Berjalan Baik
- Autentikasi 3 role dengan middleware
- CRUD lengkap semua entitas
- Alur peminjaman: ajukan → setujui/tolak → kembalikan
- Perhitungan denda otomatis (Rp 5.000/hari)
- Log aktivitas semua operasi
- Cetak laporan (print/PDF)
- Kalkulasi denda real-time via AJAX

### Bug yang Diketahui
- Tidak ada (semua fitur berjalan sesuai spesifikasi)

### Rencana Pengembangan
- Notifikasi email saat peminjaman disetujui/ditolak
- Export laporan ke Excel (.xlsx)
- Fitur upload foto alat
- Dashboard dengan grafik statistik
- Notifikasi push untuk jatuh tempo
