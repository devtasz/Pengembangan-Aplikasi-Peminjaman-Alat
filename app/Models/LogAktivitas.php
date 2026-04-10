<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogAktivitas extends Model
{
    use HasFactory;

    protected $table = 'log_aktivitas';

    protected $fillable = ['id_user', 'aktivitas', 'modul', 'detail', 'ip_address'];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public static function catat(string $aktivitas, string $modul = null, string $detail = null): void
    {
        self::create([
            'id_user'    => auth()->id(),
            'aktivitas'  => $aktivitas,
            'modul'      => $modul,
            'detail'     => $detail,
            'ip_address' => request()->ip(),
        ]);
    }
}
