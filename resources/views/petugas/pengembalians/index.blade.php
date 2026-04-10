@extends('layouts.app')
@section('title', 'Pantau Pengembalian')
@section('page-title', 'Pantau Pengembalian')
@section('breadcrumb')
    <li class="breadcrumb-item active">Pengembalian</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header"><i class="bi bi-arrow-return-left me-2 text-primary"></i>Alat Sedang Dipinjam</div>
    <div class="card-body pb-2">
        <form class="row g-2 mb-3" method="GET">
            <div class="col-md-5"><input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama peminjam..." value="{{ request('search') }}"></div>
            <div class="col-auto"><button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search"></i></button></div>
            <div class="col-auto"><a href="{{ route('petugas.pengembalians.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a></div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>#</th><th>Peminjam</th><th>Alat</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Keterlambatan</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($peminjamans as $p)
                @php
                    $terlambat = now()->gt($p->tanggal_jatuh_tempo);
                    $hariTerlambat = $terlambat ? now()->diffInDays($p->tanggal_jatuh_tempo) : 0;
                    $dendaEstimasi = $hariTerlambat * 5000;
                @endphp
                <tr>
                    <td style="color:var(--text-muted);font-size:12px;">#{{ $p->id_peminjaman }}</td>
                    <td>
                        <div style="font-weight:600;font-size:13px;">{{ $p->user->nama }}</div>
                        <div style="font-size:11px;color:var(--text-muted);">{{ $p->user->no_hp ?? '-' }}</div>
                    </td>
                    <td>
                        @foreach($p->detailPeminjamans->take(2) as $d)
                            <span class="badge" style="background:#F3F4F6;color:#374151;font-size:11px;">{{ $d->alat->nama_alat }}</span>
                        @endforeach
                    </td>
                    <td style="font-size:13px;color:var(--text-muted);">{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                    <td style="font-size:13px;">{{ $p->tanggal_jatuh_tempo->format('d/m/Y') }}</td>
                    <td>
                        @if($terlambat)
                            <span class="badge bg-danger">{{ $hariTerlambat }} hari</span>
                            <div style="font-size:11px;color:#DC2626;margin-top:2px;">Est. Rp {{ number_format($dendaEstimasi,0,',','.') }}</div>
                        @else
                            <span class="badge bg-success">Belum terlambat</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('petugas.pengembalians.create', $p->id_peminjaman) }}" class="btn btn-sm btn-primary" style="font-size:11px;padding:4px 12px;">
                            <i class="bi bi-arrow-return-left me-1"></i>Proses
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-5" style="color:var(--text-muted);">Tidak ada alat yang sedang dipinjam</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-body pt-3">{{ $peminjamans->withQueryString()->links() }}</div>
</div>
@endsection
