<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    use HasFactory;

    protected $table = 'pengembalians';
    protected $primaryKey = 'id_pengembalian';

    protected $fillable = ['id_peminjaman', 'tanggal_kembali', 'denda', 'hari_terlambat', 'catatan'];

    protected $casts = ['tanggal_kembali' => 'date'];

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'id_peminjaman', 'id_peminjaman');
    }

    /**
     * Hitung denda: Rp 5.000 per hari keterlambatan
     */
    public static function hitungDenda(\Carbon\Carbon $jatuhTempo, \Carbon\Carbon $tanggalKembali): array
    {
        $hariTerlambat = max(0, $jatuhTempo->diffInDays($tanggalKembali, false) * -1);
        // diffInDays returns positive if tanggalKembali > jatuhTempo
        $selisih = $tanggalKembali->diffInDays($jatuhTempo, false);
        $terlambat = $selisih < 0 ? abs($selisih) : 0;
        $denda = $terlambat * 5000;
        return ['hari_terlambat' => $terlambat, 'denda' => $denda];
    }
}
