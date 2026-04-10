@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4">
        <div class="stat-card stat-blue">
            <div class="stat-icon-bg"><i class="bi bi-clipboard"></i></div>
            <div class="stat-label">Peminjaman Aktif</div>
            <div class="stat-value">{{ $data['peminjaman_aktif'] }}</div>
            <div class="stat-badge"><i class="bi bi-arrow-right"></i> Sedang berjalan</div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="stat-card stat-purple">
            <div class="stat-icon-bg"><i class="bi bi-clock-history"></i></div>
            <div class="stat-label">Total Peminjaman</div>
            <div class="stat-value">{{ $data['total_peminjaman'] }}</div>
            <div class="stat-badge"><i class="bi bi-list"></i> Semua waktu</div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="stat-card stat-green">
            <div class="stat-icon-bg"><i class="bi bi-tools"></i></div>
            <div class="stat-label">Alat Tersedia</div>
            <div class="stat-value">{{ $data['alat_tersedia'] }}</div>
            <div class="stat-badge"><i class="bi bi-check2"></i> Bisa dipinjam</div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <a href="{{ route('peminjam.peminjaman.create') }}" class="card text-decoration-none" style="border:2px dashed #BFDBFE;background:#EFF6FF;transition:all 0.2s;" onmouseover="this.style.borderColor='var(--blue)'" onmouseout="this.style.borderColor='#BFDBFE'">
            <div class="card-body d-flex align-items-center gap-3 py-3">
                <div style="width:44px;height:44px;background:var(--blue);border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="bi bi-plus-lg" style="color:white;font-size:20px;"></i>
                </div>
                <div>
                    <div style="font-weight:600;color:var(--text);">Ajukan Peminjaman Baru</div>
                    <div style="font-size:12px;color:var(--text-muted);">Pilih alat dan tentukan tanggal</div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-6">
        <a href="{{ route('peminjam.alat.index') }}" class="card text-decoration-none" style="border:2px dashed #D1FAE5;background:#F0FDF4;transition:all 0.2s;" onmouseover="this.style.borderColor='#10B981'" onmouseout="this.style.borderColor='#D1FAE5'">
            <div class="card-body d-flex align-items-center gap-3 py-3">
                <div style="width:44px;height:44px;background:#10B981;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="bi bi-tools" style="color:white;font-size:18px;"></i>
                </div>
                <div>
                    <div style="font-weight:600;color:var(--text);">Lihat Daftar Alat</div>
                    <div style="font-size:12px;color:var(--text-muted);">{{ $data['alat_tersedia'] }} alat tersedia</div>
                </div>
            </div>
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Peminjaman Terbaru</span>
        <a href="{{ route('peminjam.peminjaman.index') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr><th>#</th><th>Alat</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($data['riwayat'] as $p)
                <tr>
                    <td style="color:var(--text-muted);">#{{ $p->id_peminjaman }}</td>
                    <td>
                        @foreach($p->detailPeminjamans->take(2) as $d)
                            <span class="badge" style="background:#F3F4F6;color:#374151;">{{ $d->alat->nama_alat }} ({{ $d->jumlah }})</span>
                        @endforeach
                    </td>
                    <td style="color:var(--text-muted);">{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                    <td>
                        {{ $p->tanggal_jatuh_tempo->format('d/m/Y') }}
                        @if($p->status === 'dipinjam' && $p->tanggal_jatuh_tempo->isPast())
                            <span class="badge bg-danger ms-1">Terlambat</span>
                        @endif
                    </td>
                    <td>{!! $p->status_badge !!}</td>
                    <td>
                        <a href="{{ route('peminjam.peminjaman.show', $p->id_peminjaman) }}" class="btn btn-sm btn-outline-primary" style="font-size:11px;padding:3px 10px;">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4" style="color:var(--text-muted);">
                    Belum ada peminjaman. <a href="{{ route('peminjam.peminjaman.create') }}" style="color:var(--blue);">Ajukan sekarang</a>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
