@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4">
        <div class="stat-card stat-orange">
            <div class="stat-icon-bg"><i class="bi bi-hourglass-split"></i></div>
            <div class="stat-label">Menunggu Persetujuan</div>
            <div class="stat-value">{{ $data['menunggu'] }}</div>
            <div class="stat-badge"><i class="bi bi-clock"></i> Perlu diproses</div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="stat-card stat-blue">
            <div class="stat-icon-bg"><i class="bi bi-clipboard-check"></i></div>
            <div class="stat-label">Sedang Dipinjam</div>
            <div class="stat-value">{{ $data['dipinjam'] }}</div>
            <div class="stat-badge"><i class="bi bi-arrow-right"></i> Aktif</div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="stat-card stat-green">
            <div class="stat-icon-bg"><i class="bi bi-check-circle-fill"></i></div>
            <div class="stat-label">Dikembalikan</div>
            <div class="stat-value">{{ $data['dikembalikan'] }}</div>
            <div class="stat-badge"><i class="bi bi-check2"></i> Selesai</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-hourglass me-2 text-warning"></i>Menunggu Persetujuan</span>
                <a href="{{ route('petugas.peminjamans.index') }}?status=menunggu" class="btn btn-sm btn-primary">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Peminjam</th><th>Alat</th><th>Tgl Pinjam</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @forelse($data['peminjaman_pending'] as $p)
                        <tr>
                            <td style="font-weight:500;">{{ $p->user->nama }}</td>
                            <td><span style="font-size:12px;color:var(--text-muted);">{{ $p->detailPeminjamans->count() }} alat</span></td>
                            <td style="color:var(--text-muted);">{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                            <td>
                                <a href="{{ route('petugas.peminjamans.show', $p->id_peminjaman) }}" class="btn btn-sm btn-primary" style="font-size:11px;padding:4px 10px;">
                                    Review
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center py-3" style="color:var(--text-muted);">Tidak ada peminjaman pending</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-arrow-return-left me-2 text-success"></i>Pengembalian Terbaru</span>
                <a href="{{ route('petugas.pengembalians.index') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Peminjam</th><th>Tgl Kembali</th><th>Denda</th></tr></thead>
                    <tbody>
                        @forelse($data['pengembalian_terbaru'] as $pg)
                        <tr>
                            <td style="font-weight:500;">{{ $pg->peminjaman->user->nama }}</td>
                            <td style="color:var(--text-muted);">{{ $pg->tanggal_kembali->format('d/m/Y') }}</td>
                            <td>
                                @if($pg->denda > 0)
                                    <span style="color:#DC2626;font-weight:600;font-size:12px;">Rp {{ number_format($pg->denda,0,',','.') }}</span>
                                @else
                                    <span style="color:#16A34A;font-size:12px;">Tidak ada</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center py-3" style="color:var(--text-muted);">Belum ada pengembalian</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
