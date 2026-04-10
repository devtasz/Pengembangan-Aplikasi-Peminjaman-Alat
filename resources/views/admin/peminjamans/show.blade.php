@extends('layouts.app')
@section('title', 'Detail Peminjaman')
@section('page-title', 'Detail Peminjaman')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.peminjamans.index') }}">Kelola Peminjaman</a></li>
    <li class="breadcrumb-item active">#{{ $peminjaman->id_peminjaman }}</li>
@endsection
@section('content')
<div class="row g-3">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header"><i class="bi bi-info-circle me-2 text-primary"></i>Info Peminjaman</div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3 pb-3" style="border-bottom:1px solid var(--border);">
                    <div style="width:44px;height:44px;background:var(--blue-light);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:18px;font-weight:700;color:var(--blue);">
                        {{ strtoupper(substr($peminjaman->user->nama,0,1)) }}
                    </div>
                    <div>
                        <div style="font-weight:600;">{{ $peminjaman->user->nama }}</div>
                        <div style="font-size:12px;color:var(--text-muted);">{{ $peminjaman->user->username }}</div>
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-12">
                        <div style="font-size:11px;color:var(--text-muted);">Status</div>
                        <div class="mt-1">{!! $peminjaman->status_badge !!}</div>
                    </div>
                    <div class="col-6">
                        <div style="font-size:11px;color:var(--text-muted);">Tgl Pinjam</div>
                        <div style="font-size:13px;font-weight:500;">{{ $peminjaman->tanggal_pinjam->format('d/m/Y') }}</div>
                    </div>
                    <div class="col-6">
                        <div style="font-size:11px;color:var(--text-muted);">Jatuh Tempo</div>
                        <div style="font-size:13px;font-weight:500;">{{ $peminjaman->tanggal_jatuh_tempo->format('d/m/Y') }}</div>
                    </div>
                    @if($peminjaman->keterangan)
                    <div class="col-12">
                        <div style="font-size:11px;color:var(--text-muted);">Keterangan</div>
                        <div style="font-size:13px;">{{ $peminjaman->keterangan }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @if($peminjaman->pengembalian)
        <div class="card mt-3">
            <div class="card-header"><i class="bi bi-arrow-return-left me-2 text-success"></i>Info Pengembalian</div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-6">
                        <div style="font-size:11px;color:var(--text-muted);">Tgl Kembali</div>
                        <div style="font-size:13px;font-weight:500;">{{ $peminjaman->pengembalian->tanggal_kembali->format('d/m/Y') }}</div>
                    </div>
                    <div class="col-6">
                        <div style="font-size:11px;color:var(--text-muted);">Terlambat</div>
                        <div style="font-size:13px;font-weight:500;">{{ $peminjaman->pengembalian->hari_terlambat }} hari</div>
                    </div>
                    <div class="col-12">
                        <div style="font-size:11px;color:var(--text-muted);">Denda</div>
                        <div style="font-size:18px;font-weight:700;" class="{{ $peminjaman->pengembalian->denda > 0 ? 'text-danger' : 'text-success' }}">
                            Rp {{ number_format($peminjaman->pengembalian->denda,0,',','.') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
        <div class="mt-3">
            <a href="{{ route('admin.peminjamans.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><i class="bi bi-list-ul me-2 text-primary"></i>Alat yang Dipinjam</div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Nama Alat</th><th>Kategori</th><th>Jumlah</th></tr></thead>
                    <tbody>
                        @foreach($peminjaman->detailPeminjamans as $d)
                        <tr>
                            <td style="font-weight:600;font-size:13px;">{{ $d->alat->nama_alat }}</td>
                            <td><span class="badge" style="background:#EEF2FF;color:var(--blue);">{{ $d->alat->kategori->nama_kategori }}</span></td>
                            <td><span class="badge bg-primary">{{ $d->jumlah }} unit</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
