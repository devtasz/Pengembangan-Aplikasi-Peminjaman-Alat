<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjamans';
    protected $primaryKey = 'id_peminjaman';

    protected $fillable = [
        'id_user', 'tanggal_pinjam', 'tanggal_jatuh_tempo', 'status', 'keterangan',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_jatuh_tempo' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function detailPeminjamans()
    {
        return $this->hasMany(DetailPeminjaman::class, 'id_peminjaman', 'id_peminjaman');
    }

    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class, 'id_peminjaman', 'id_peminjaman');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'menunggu'    => '<span class="badge bg-warning text-dark">Menunggu</span>',
            'disetujui'   => '<span class="badge bg-info">Disetujui</span>',
            'ditolak'     => '<span class="badge bg-danger">Ditolak</span>',
            'dipinjam'    => '<span class="badge bg-primary">Dipinjam</span>',
            'dikembalikan'=> '<span class="badge bg-success">Dikembalikan</span>',
            default       => '<span class="badge bg-secondary">'.$this->status.'</span>',
        };
    }
}
