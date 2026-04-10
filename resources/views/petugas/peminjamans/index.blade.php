@extends('layouts.app')
@section('title', 'Peminjaman')
@section('page-title', 'Kelola Peminjaman')
@section('breadcrumb')
    <li class="breadcrumb-item active">Peminjaman</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header"><i class="bi bi-clipboard-check me-2 text-primary"></i>Daftar Peminjaman</div>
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
            <div class="col-auto"><button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search"></i> Filter</button></div>
            <div class="col-auto"><a href="{{ route('petugas.peminjamans.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a></div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>#</th><th>Peminjam</th><th>Alat</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($peminjamans as $p)
                <tr>
                    <td style="color:var(--text-muted);font-size:12px;">#{{ $p->id_peminjaman }}</td>
                    <td>
                        <div style="font-weight:600;font-size:13px;">{{ $p->user->nama }}</div>
                        <div style="font-size:11px;color:var(--text-muted);">{{ $p->user->no_hp ?? '-' }}</div>
                    </td>
                    <td>
                        @foreach($p->detailPeminjamans->take(2) as $d)
                            <span class="badge" style="background:#F3F4F6;color:#374151;font-size:11px;">{{ $d->alat->nama_alat }} ({{ $d->jumlah }})</span>
                        @endforeach
                    </td>
                    <td style="font-size:13px;color:var(--text-muted);">{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                    <td style="font-size:13px;">
                        {{ $p->tanggal_jatuh_tempo->format('d/m/Y') }}
                        @if($p->status === 'dipinjam' && $p->tanggal_jatuh_tempo->isPast())
                            <span class="badge bg-danger ms-1" style="font-size:10px;">Terlambat!</span>
                        @endif
                    </td>
                    <td>{!! $p->status_badge !!}</td>
                    <td>
                        <a href="{{ route('petugas.peminjamans.show', $p->id_peminjaman) }}" class="btn btn-sm btn-primary" style="font-size:11px;padding:4px 12px;">
                            Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-5" style="color:var(--text-muted);">Tidak ada data peminjaman</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-body pt-3">{{ $peminjamans->withQueryString()->links() }}</div>
</div>
@endsection
