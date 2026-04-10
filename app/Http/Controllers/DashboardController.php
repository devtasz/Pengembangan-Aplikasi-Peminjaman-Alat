<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\User;
use App\Models\LogAktivitas;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $data = [
                'total_user'        => User::count(),
                'total_alat'        => Alat::count(),
                'total_peminjaman'  => Peminjaman::count(),
                'menunggu'          => Peminjaman::where('status', 'menunggu')->count(),
                'dipinjam'          => Peminjaman::where('status', 'dipinjam')->count(),
                'dikembalikan'      => Peminjaman::where('status', 'dikembalikan')->count(),
                'peminjaman_terbaru'=> Peminjaman::with(['user', 'detailPeminjamans.alat'])
                                        ->latest()->limit(5)->get(),
                'log_terbaru'       => LogAktivitas::with('user')->latest()->limit(10)->get(),
            ];
            return view('dashboard.admin', compact('data'));
        }

        if ($user->isPetugas()) {
            $data = [
                'menunggu'          => Peminjaman::where('status', 'menunggu')->count(),
                'dipinjam'          => Peminjaman::where('status', 'dipinjam')->count(),
                'dikembalikan'      => Peminjaman::where('status', 'dikembalikan')->count(),
                'peminjaman_pending'=> Peminjaman::with(['user', 'detailPeminjamans.alat'])
                                        ->where('status', 'menunggu')->latest()->limit(5)->get(),
                'pengembalian_terbaru' => Pengembalian::with('peminjaman.user')->latest()->limit(5)->get(),
            ];
            return view('dashboard.petugas', compact('data'));
        }

        // Peminjam
        $data = [
            'peminjaman_aktif'  => Peminjaman::where('id_user', $user->id_user)
                                    ->whereIn('status', ['menunggu', 'disetujui', 'dipinjam'])->count(),
            'total_peminjaman'  => Peminjaman::where('id_user', $user->id_user)->count(),
            'riwayat'           => Peminjaman::with(['detailPeminjamans.alat'])
                                    ->where('id_user', $user->id_user)->latest()->limit(5)->get(),
            'alat_tersedia'     => Alat::where('stok', '>', 0)->count(),
        ];
        return view('dashboard.peminjam', compact('data'));
    }
}
