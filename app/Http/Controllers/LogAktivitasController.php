<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class LogAktivitasController extends Controller
{
    public function index(Request $request)
    {
        $query = LogAktivitas::with('user');
        if ($request->modul) $query->where('modul', $request->modul);
        if ($request->search) {
            $query->where('aktivitas', 'like', '%'.$request->search.'%')
                  ->orWhereHas('user', fn($q) => $q->where('nama', 'like', '%'.$request->search.'%'));
        }
        $logs = $query->latest()->paginate(20);
        $moduls = LogAktivitas::distinct()->pluck('modul')->filter();
        return view('admin.logs.index', compact('logs', 'moduls'));
    }
}
