@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat-card stat-blue">
            <div class="stat-icon-bg"><i class="bi bi-people-fill"></i></div>
            <div class="stat-label">Total User</div>
            <div class="stat-value">{{ $data['total_user'] }}</div>
            <div class="stat-badge"><i class="bi bi-person"></i> Terdaftar</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card stat-purple">
            <div class="stat-icon-bg"><i class="bi bi-tools"></i></div>
            <div class="stat-label">Total Alat</div>
            <div class="stat-value">{{ $data['total_alat'] }}</div>
            <div class="stat-badge"><i class="bi bi-box"></i> Inventaris</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card stat-orange">
            <div class="stat-icon-bg"><i class="bi bi-hourglass-split"></i></div>
            <div class="stat-label">Menunggu</div>
            <div class="stat-value">{{ $data['menunggu'] }}</div>
            <div class="stat-badge"><i class="bi bi-clock"></i> Perlu diproses</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card stat-green">
            <div class="stat-icon-bg"><i class="bi bi-check-circle-fill"></i></div>
            <div class="stat-label">Dikembalikan</div>
            <div class="stat-value">{{ $data['dikembalikan'] }}</div>
            <div class="stat-badge"><i class="bi bi-check2"></i> Selesai</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Peminjaman Terbaru -->
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clipboard-check me-2 text-primary"></i>Peminjaman Terbaru</span>
                <a href="{{ route('admin.peminjamans.index') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Peminjam</th>
                            <th>Alat</th>
                            <th>Tgl Pinjam</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data['peminjaman_terbaru'] as $p)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width:30px;height:30px;background:var(--blue-light);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:var(--blue);flex-shrink:0;">
                                        {{ strtoupper(substr($p->user->nama,0,1)) }}
                                    </div>
                                    <div>
                                        <div style="font-weight:600;">{{ $p->user->nama }}</div>
                                        <div style="font-size:11px;color:var(--text-muted);">{{ $p->user->username }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @foreach($p->detailPeminjamans->take(2) as $d)
                                    <span class="badge" style="background:#F3F4F6;color:#374151;font-weight:500;">{{ $d->alat->nama_alat }}</span>
                                @endforeach
                                @if($p->detailPeminjamans->count() > 2)
                                    <span class="badge bg-secondary">+{{ $p->detailPeminjamans->count()-2 }}</span>
                                @endif
                            </td>
                            <td style="color:var(--text-muted);">{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                            <td>{!! $p->status_badge !!}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center py-4" style="color:var(--text-muted);">Belum ada peminjaman</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Log Aktivitas -->
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-activity me-2 text-primary"></i>Log Aktivitas</span>
                <a href="{{ route('admin.logs.index') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
            </div>
            <div style="max-height:340px;overflow-y:auto;">
                @forelse($data['log_terbaru'] as $log)
                <div class="d-flex align-items-start gap-3 p-3 border-bottom" style="border-color:#F3F4F6!important;">
                    <div style="width:32px;height:32px;background:var(--blue-light);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-lightning-charge" style="color:var(--blue);font-size:14px;"></i>
                    </div>
                    <div style="flex:1;min-width:0;">
                        <div style="font-size:13px;font-weight:500;">{{ $log->aktivitas }}</div>
                        <div style="font-size:11px;color:var(--text-muted);">
                            {{ $log->user?->nama ?? 'System' }} · {{ $log->created_at->diffForHumans() }}
                        </div>
                    </div>
                    @if($log->modul)
                    <span class="badge" style="background:#EEF2FF;color:var(--blue);font-size:10px;">{{ $log->modul }}</span>
                    @endif
                </div>
                @empty
                <div class="text-center py-4" style="color:var(--text-muted);">Belum ada log</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
