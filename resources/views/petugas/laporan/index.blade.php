@extends('layouts.app')
@section('title', 'Laporan')
@section('page-title', 'Laporan Peminjaman')
@section('breadcrumb')
    <li class="breadcrumb-item active">Laporan</li>
@endsection
@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card stat-blue">
            <div class="stat-icon-bg"><i class="bi bi-clipboard"></i></div>
            <div class="stat-label">Total Peminjaman</div>
            <div class="stat-value">{{ $totalPeminjaman }}</div>
            <div class="stat-badge"><i class="bi bi-list"></i> Semua waktu</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card stat-green">
            <div class="stat-icon-bg"><i class="bi bi-check-circle-fill"></i></div>
            <div class="stat-label">Sudah Dikembalikan</div>
            <div class="stat-value">{{ $totalDikembalikan }}</div>
            <div class="stat-badge"><i class="bi bi-check2"></i> Selesai</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card stat-red">
            <div class="stat-icon-bg"><i class="bi bi-cash-stack"></i></div>
            <div class="stat-label">Total Denda</div>
            <div class="stat-value" style="font-size:20px;">Rp {{ number_format($totalDenda,0,',','.') }}</div>
            <div class="stat-badge"><i class="bi bi-exclamation-triangle"></i> Terkumpul</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-bar-chart-line me-2 text-primary"></i>Laporan Peminjaman</span>
        <a href="{{ route('petugas.laporan.cetak', request()->query()) }}" target="_blank" class="btn btn-sm btn-primary">
            <i class="bi bi-printer me-1"></i>Cetak Laporan
        </a>
    </div>
    <div class="card-body pb-2">
        <form class="row g-2 mb-3" method="GET">
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="menunggu" {{ request('status')=='menunggu'?'selected':'' }}>Menunggu</option>
                    <option value="dipinjam" {{ request('status')=='dipinjam'?'selected':'' }}>Dipinjam</option>
                    <option value="dikembalikan" {{ request('status')=='dikembalikan'?'selected':'' }}>Dikembalikan</option>
                    <option value="ditolak" {{ request('status')=='ditolak'?'selected':'' }}>Ditolak</option>
                </select>
            </div>
            <div class="col-md-2"><input type="date" name="dari" class="form-control form-control-sm" value="{{ request('dari') }}"></div>
            <div class="col-md-2"><input type="date" name="sampai" class="form-control form-control-sm" value="{{ request('sampai') }}"></div>
            <div class="col-auto"><button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search"></i> Filter</button></div>
            <div class="col-auto"><a href="{{ route('petugas.laporan.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a></div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>#</th><th>Peminjam</th><th>Alat</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Denda</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($peminjamans as $p)
                <tr>
                    <td style="color:var(--text-muted);font-size:12px;">#{{ $p->id_peminjaman }}</td>
                    <td style="font-weight:500;font-size:13px;">{{ $p->user->nama }}</td>
                    <td>
                        @foreach($p->detailPeminjamans->take(2) as $d)
                            <span class="badge" style="background:#F3F4F6;color:#374151;font-size:11px;">{{ $d->alat->nama_alat }}</span>
                        @endforeach
                    </td>
                    <td style="font-size:13px;color:var(--text-muted);">{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                    <td style="font-size:13px;color:var(--text-muted);">{{ $p->pengembalian?->tanggal_kembali?->format('d/m/Y') ?? '-' }}</td>
                    <td style="font-size:13px;font-weight:600;" class="{{ ($p->pengembalian?->denda ?? 0) > 0 ? 'text-danger' : '' }}">
                        Rp {{ number_format($p->pengembalian?->denda ?? 0, 0, ',', '.') }}
                    </td>
                    <td>{!! $p->status_badge !!}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-5" style="color:var(--text-muted);">Tidak ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-body pt-3">{{ $peminjamans->withQueryString()->links() }}</div>
</div>
@endsection
