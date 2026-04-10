@extends('layouts.app')
@section('title', 'Detail Alat')
@section('page-title', 'Detail Alat')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.alats.index') }}">Kelola Alat</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection
@section('content')
<div class="row g-3">
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body py-4">
                <div style="width:80px;height:80px;background:var(--blue-light);border-radius:20px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:36px;">
                    🔧
                </div>
                <h5 class="fw-bold">{{ $alat->nama_alat }}</h5>
                <span class="badge" style="background:#EEF2FF;color:var(--blue);">{{ $alat->kategori->nama_kategori }}</span>
                <div class="mt-3">
                    @if($alat->stok == 0)
                        <span class="badge bg-danger" style="font-size:13px;">Stok Habis</span>
                    @else
                        <span class="badge bg-success" style="font-size:13px;">Stok: {{ $alat->stok }}</span>
                    @endif
                </div>
                @if($alat->lokasi)
                <div class="mt-2" style="font-size:13px;color:var(--text-muted);"><i class="bi bi-geo-alt me-1"></i>{{ $alat->lokasi }}</div>
                @endif
            </div>
        </div>
        <div class="card mt-3">
            <div class="card-header">Deskripsi</div>
            <div class="card-body" style="font-size:14px;color:var(--text-muted);">{{ $alat->deskripsi ?? 'Tidak ada deskripsi' }}</div>
        </div>
        <div class="mt-3 d-flex gap-2">
            <a href="{{ route('admin.alats.edit', $alat->id_alat) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
            <a href="{{ route('admin.alats.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Peminjaman</div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Peminjam</th><th>Jumlah</th><th>Tgl Pinjam</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($alat->detailPeminjamans->take(10) as $d)
                        <tr>
                            <td style="font-weight:500;font-size:13px;">{{ $d->peminjaman->user->nama }}</td>
                            <td><span class="badge bg-primary">{{ $d->jumlah }}</span></td>
                            <td style="font-size:13px;color:var(--text-muted);">{{ $d->peminjaman->tanggal_pinjam->format('d/m/Y') }}</td>
                            <td>{!! $d->peminjaman->status_badge !!}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center py-4" style="color:var(--text-muted);">Belum pernah dipinjam</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
